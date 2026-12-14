<?php

namespace App\Controllers;

use App\Controllers\Traits\EcrmStaffTrait;
use App\Libraries\AutomationService;
use App\Models\ActivityLogModel;
use App\Models\MemberModel;
use App\Models\PesananModel;
use App\Models\UlasanPesananModel;

class CsController extends BaseController
{
    use EcrmStaffTrait;

    protected function staffPrefix(): string
    {
        return 'cs';
    }

    public function dashboard(): string
    {
        (new AutomationService())->runDailyAutomation(false);

        $db = db_connect();

        $totalPelanggan   = (int) (new MemberModel())->countAllResults();
        $openComplaints   = $db->tableExists('complaints')
            ? (int) $db->table('complaints')->whereIn('status', ['terbuka', 'diproses'])->countAllResults()
            : 0;
        $unreadInbox      = $db->tableExists('omnichannel_messages')
            ? (int) $db->table('omnichannel_messages')->where('status', 'baru')->countAllResults()
            : 0;
        $prospekCount     = (int) $db->table('members')->where('pipeline_stage', 'prospek')->countAllResults();
        $negosiasiCount   = (int) $db->table('members')->where('pipeline_stage', 'negosiasi')->countAllResults();
        $recentPelanggan  = (new MemberModel())->orderBy('id', 'DESC')->findAll(8);

        $recentComplaints = $db->tableExists('complaints')
            ? $db->table('complaints c')
                ->select('c.*, m.nama AS member_nama')
                ->join('members m', 'm.id = c.member_id', 'left')
                ->orderBy('c.updated_at', 'DESC')
                ->limit(6)
                ->get()
                ->getResultArray()
            : [];

        return view('cs/dashboard', [
            'title'            => 'Dashboard Customer Service & Sales',
            'pageTitle'        => 'Dashboard Customer Service & Sales',
            'baseRoute'        => 'cs',
            'totalPelanggan'   => $totalPelanggan,
            'openComplaints'   => $openComplaints,
            'unreadInbox'      => $unreadInbox,
            'prospekCount'     => $prospekCount,
            'negosiasiCount'   => $negosiasiCount,
            'recentPelanggan'  => $recentPelanggan,
            'recentComplaints' => $recentComplaints,
        ]);
    }

    public function detailTransaksi(int $id)
    {
        $pesanan = (new PesananModel())->getDetailLengkap($id);
        if (! $pesanan) {
            return redirect()->to(site_url('cs/dashboard'))->with('error', 'Pesanan tidak ditemukan.');
        }

        return view('shared/transaksi_detail', [
            'title'     => 'Detail Transaksi ' . ($pesanan['kode_invoice'] ?: ('#' . $id)),
            'pageTitle' => 'Detail Pesanan ' . ($pesanan['kode_invoice'] ?: ('#' . $id)),
            'baseRoute' => 'cs',
            'canManage' => false,
            'pesanan'   => $pesanan,
            'ulasan'    => (new UlasanPesananModel())->findByPesananId($id),
        ]);
    }

    public function logAktivitas(): string
    {
        $filters = [
            'module'     => trim((string) $this->request->getGet('module')),
            'actor_type' => trim((string) $this->request->getGet('actor_type')),
            'q'          => trim((string) $this->request->getGet('q')),
        ];

        return view('shared/activity_logs', array_merge([
            'title'     => 'Log Aktivitas Layanan CS',
            'pageTitle' => 'Log Aktivitas Layanan CS',
            'baseRoute' => 'cs',
        ], (new ActivityLogModel())->buildFilterViewData($filters, 120)));
    }
}

<?php

namespace App\Controllers\Traits;

use App\Libraries\ComplaintService;
use App\Libraries\CustomerCrmService;
use App\Libraries\OmnichannelService;
use App\Models\ComplaintModel;
use App\Models\ComplaintReplyModel;
use App\Models\InteractionModel;
use App\Models\MemberModel;
use App\Models\OmnichannelMessageModel;
use App\Models\PesananModel;
use App\Models\RfmAnalyticsModel;

trait EcrmStaffTrait
{
    abstract protected function staffPrefix(): string;

    // ===== Pelanggan CRUD, Kategori & Cari =====
    public function pelanggan(): string
    {
        $prefix  = $this->staffPrefix();
        $filters = [
            'q'        => trim((string) $this->request->getGet('q')),
            'kategori' => trim((string) $this->request->getGet('kategori')),
            'pipeline' => trim((string) $this->request->getGet('pipeline')),
        ];

        $data = (new CustomerCrmService())->getCustomerListData($filters);

        return view('shared/pelanggan_index', array_merge([
            'title'     => 'Data Pelanggan & Loyalitas Member',
            'pageTitle' => 'Data Pelanggan, Kategori & Loyalitas',
            'baseRoute' => $prefix,
            'canEdit'   => true,
        ], $data));
    }

    public function detailPelanggan(int $id)
    {
        $prefix = $this->staffPrefix();
        $member = (new MemberModel())->find($id);
        if (! $member) {
            return redirect()->to(site_url($prefix . '/pelanggan'))->with('error', 'Data member tidak ditemukan.');
        }

        return view('shared/pelanggan_detail', [
            'title'        => 'Detail Pelanggan - ' . $member['nama'],
            'pageTitle'    => 'Detail Pelanggan, Interaksi & Bukti Pembayaran',
            'baseRoute'    => $prefix,
            'member'       => $member,
            'rfm'          => (new RfmAnalyticsModel())->getRfmUntukMember($id),
            'orders'       => (new PesananModel())->getDaftarUntukMember($id),
            'interactions' => (new InteractionModel())->getForMember($id, 50),
        ]);
    }

    public function tambahPelanggan()
    {
        $prefix = $this->staffPrefix();
        $res    = (new CustomerCrmService())->saveCustomer($this->request, null);

        return redirect()->to(site_url($prefix . '/pelanggan'))
            ->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function updatePelanggan(int $id)
    {
        $prefix = $this->staffPrefix();
        $res    = (new CustomerCrmService())->saveCustomer($this->request, $id);

        return redirect()->to(site_url($prefix . '/pelanggan/' . $id))
            ->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function hapusPelanggan(int $id)
    {
        $prefix = $this->staffPrefix();
        $res    = (new CustomerCrmService())->deleteCustomer($id);

        return redirect()->to(site_url($prefix . '/pelanggan'))
            ->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    // ===== Manajemen Interaksi / Komunikasi =====
    public function interaksi(): string
    {
        $prefix  = $this->staffPrefix();
        $filters = [
            'channel'          => trim((string) $this->request->getGet('channel')),
            'interaction_type' => trim((string) $this->request->getGet('interaction_type')),
            'status'           => trim((string) $this->request->getGet('status')),
            'q'                => trim((string) $this->request->getGet('q')),
        ];

        $model = new InteractionModel();

        return view('shared/interaksi', [
            'title'        => 'Riwayat Interaksi & Komunikasi Pelanggan',
            'pageTitle'    => 'Riwayat Interaksi & Komunikasi Pelanggan',
            'baseRoute'    => $prefix,
            'interactions' => $model->getFilteredList($filters, 120),
            'members'      => (new MemberModel())->orderBy('nama', 'ASC')->findAll(),
            'filters'      => $filters,
            'channels'     => InteractionModel::CHANNELS,
            'types'        => InteractionModel::TYPES,
            'statuses'     => InteractionModel::FOLLOW_UP_STATUSES,
        ]);
    }

    public function simpanInteraksi()
    {
        $prefix  = $this->staffPrefix();
        $staffId = (int) session('id');
        $res     = (new CustomerCrmService())->addInteraction($this->request, $staffId);
        $backTo  = trim((string) $this->request->getPost('redirect_to'));

        $targetUrl = $backTo !== '' ? $backTo : site_url($prefix . '/interaksi');
        return redirect()->to($targetUrl)->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function updateInteraksi(int $id)
    {
        $prefix = $this->staffPrefix();
        $status = trim((string) $this->request->getPost('status_tindak_lanjut'));
        $res    = (new CustomerCrmService())->updateInteractionStatus($id, $status);

        return redirect()->to(site_url($prefix . '/interaksi'))
            ->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    // ===== Sales Pipeline =====
    public function pipeline(): string
    {
        $prefix = $this->staffPrefix();
        $q      = trim((string) $this->request->getGet('q'));
        $data   = (new CustomerCrmService())->getCustomerListData(['q' => $q]);
        $stages = [
            'prospek'   => [],
            'negosiasi' => [],
            'deal'      => [],
            'loyal'     => [],
        ];
        foreach ($data['customers'] as $c) {
            $st = (string) ($c['pipeline_stage'] ?? 'prospek');
            if (! isset($stages[$st])) {
                $st = 'prospek';
            }
            $stages[$st][] = $c;
        }

        return view('shared/pipeline', [
            'title'     => 'Sales Pipeline Pelanggan',
            'pageTitle' => 'Sales Pipeline Pelanggan',
            'baseRoute' => $prefix,
            'stages'    => $stages,
            'summary'   => $data['summary'],
            'q'         => $q,
        ]);
    }

    public function updatePipeline(int $memberId)
    {
        $prefix = $this->staffPrefix();
        $stage  = trim((string) $this->request->getPost('pipeline_stage'));
        $notes  = $this->request->getPost('pipeline_notes');
        $res    = (new CustomerCrmService())->updatePipelineStage($memberId, $stage, $notes !== null ? (string) $notes : null);
        $backTo = trim((string) $this->request->getPost('redirect_to'));

        $targetUrl = $backTo !== '' ? $backTo : site_url($prefix . '/pipeline');
        return redirect()->to($targetUrl)->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    // ===== Layanan & Tiket Komplain =====
    public function komplain(): string
    {
        $prefix  = $this->staffPrefix();
        $filters = [
            'status'  => trim((string) $this->request->getGet('status')),
            'channel' => trim((string) $this->request->getGet('channel')),
            'q'       => trim((string) $this->request->getGet('q')),
        ];

        $model   = new ComplaintModel();
        $tickets = $model->getFilteredList($filters, 120);
        $counts  = ['terbuka' => 0, 'diproses' => 0, 'selesai' => 0];
        foreach ($model->select('status')->findAll() as $row) {
            $st = (string) ($row['status'] ?? 'terbuka');
            if (isset($counts[$st])) {
                $counts[$st]++;
            }
        }

        return view('shared/komplain_manage', [
            'title'      => 'Layanan & Tiket Komplain',
            'pageTitle'  => 'Pusat Tiket Komplain Pelanggan',
            'baseRoute'  => $prefix,
            'tickets'    => $tickets,
            'counts'     => $counts,
            'filters'    => $filters,
            'members'    => (new MemberModel())->orderBy('nama', 'ASC')->findAll(),
            'channels'   => ComplaintModel::CHANNELS,
            'statuses'   => ComplaintModel::STATUSES,
            'priorities' => ComplaintModel::PRIORITIES,
        ]);
    }

    public function simpanKomplain()
    {
        $prefix  = $this->staffPrefix();
        $staffId = (int) session('id');

        $res = (new ComplaintService())->createTicket([
            'member_id'        => $this->request->getPost('member_id') ?: null,
            'channel'          => (string) ($this->request->getPost('channel') ?: 'whatsapp'),
            'pelapor_nama'     => (string) $this->request->getPost('pelapor_nama'),
            'pelapor_email'    => (string) $this->request->getPost('pelapor_email'),
            'pelapor_hp'       => (string) $this->request->getPost('pelapor_hp'),
            'pelapor_sosmed'   => (string) $this->request->getPost('pelapor_sosmed'),
            'kategori_masalah' => (string) $this->request->getPost('kategori_masalah'),
            'prioritas'        => (string) ($this->request->getPost('prioritas') ?: 'normal'),
            'judul'            => (string) $this->request->getPost('judul'),
            'deskripsi'        => (string) $this->request->getPost('deskripsi'),
        ], $staffId);

        $goTo = ! empty($res['complaint_id'])
            ? site_url($prefix . '/komplain/' . (int) $res['complaint_id'])
            : site_url($prefix . '/komplain');

        return redirect()->to($goTo)->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function detailKomplain(int $id)
    {
        $prefix = $this->staffPrefix();
        $model  = new ComplaintModel();
        $ticket = $model->getWithDetail($id);
        if (! $ticket) {
            return redirect()->to(site_url($prefix . '/komplain'))->with('error', 'Tiket komplain tidak ditemukan.');
        }

        $mergeCandidates = ! empty($ticket['member_id'])
            ? $model->where('member_id', (int) $ticket['member_id'])->where('id !=', $id)->where('merged_into_id IS NULL', null, false)->orderBy('id', 'DESC')->findAll()
            : $model->where('id !=', $id)->where('merged_into_id IS NULL', null, false)->orderBy('id', 'DESC')->findAll(20);

        return view('shared/komplain_detail', [
            'title'           => 'Tiket ' . $ticket['nomor_tiket'],
            'pageTitle'       => 'Penanganan Komplain ' . $ticket['nomor_tiket'],
            'baseRoute'       => $prefix,
            'ticket'          => $ticket,
            'replies'         => (new ComplaintReplyModel())->getForTicket($id),
            'statuses'        => ComplaintModel::STATUSES,
            'channels'        => ComplaintModel::CHANNELS,
            'mergeCandidates' => $mergeCandidates,
        ]);
    }

    public function balasKomplain(int $id)
    {
        $prefix = $this->staffPrefix();
        $res    = (new ComplaintService())->replyTicket(
            $id,
            'staff',
            (int) session('id'),
            (string) (session('nama') ?? 'Tim Toko'),
            (string) $this->request->getPost('pesan'),
            $this->request->getPost('status') ? (string) $this->request->getPost('status') : null
        );

        return redirect()->to(site_url($prefix . '/komplain/' . $id))->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function mergeKomplain(int $id)
    {
        $prefix   = $this->staffPrefix();
        $targetId = (int) $this->request->getPost('target_ticket_id');
        $res      = (new ComplaintService())->mergeTicket($id, $targetId, (int) session('id'), (string) (session('nama') ?? 'Tim Toko'));
        $goTo     = $res['ok'] ? site_url($prefix . '/komplain/' . $targetId) : site_url($prefix . '/komplain/' . $id);

        return redirect()->to($goTo)->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function inbox(): string
    {
        $prefix  = $this->staffPrefix();
        $filters = [
            'channel' => trim((string) $this->request->getGet('channel')),
            'status'  => trim((string) $this->request->getGet('status')),
            'q'       => trim((string) $this->request->getGet('q')),
        ];

        $model    = new OmnichannelMessageModel();
        $messages = $model->getFilteredList($filters, 120);
        $counts   = ['baru' => 0, 'dibaca' => 0, 'dibalas' => 0, 'tiket_komplain' => 0];
        foreach ($model->select('status')->findAll() as $row) {
            $st = (string) ($row['status'] ?? 'baru');
            if (isset($counts[$st])) {
                $counts[$st]++;
            }
        }

        return view('shared/omnichannel', [
            'title'     => 'Kotak Masuk Omnichannel',
            'pageTitle' => 'Kotak Masuk Omnichannel (Web, Live Chat, WA, IG, Email)',
            'baseRoute' => $prefix,
            'messages'  => $messages,
            'counts'    => $counts,
            'filters'   => $filters,
            'channels'  => OmnichannelMessageModel::CHANNELS,
            'statuses'  => OmnichannelMessageModel::STATUSES,
            'members'   => (new MemberModel())->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function simpanInbox()
    {
        $prefix  = $this->staffPrefix();
        $staffId = (int) session('id');

        $res = (new OmnichannelService())->captureIncoming([
            'member_id'     => $this->request->getPost('member_id') ?: null,
            'channel'       => (string) ($this->request->getPost('channel') ?: 'whatsapp'),
            'sender_name'   => (string) $this->request->getPost('sender_name'),
            'sender_email'  => (string) $this->request->getPost('sender_email'),
            'sender_phone'  => (string) $this->request->getPost('sender_phone'),
            'sender_handle' => (string) $this->request->getPost('sender_handle'),
            'subject'       => (string) $this->request->getPost('subject'),
            'message'       => (string) $this->request->getPost('message'),
        ], $staffId);

        return redirect()->to(site_url($prefix . '/inbox'))->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function balasInbox(int $id)
    {
        $prefix = $this->staffPrefix();
        $res    = (new OmnichannelService())->replyMessage(
            $id,
            (string) $this->request->getPost('reply_text'),
            (int) session('id'),
            (string) (session('nama') ?? 'Tim Layanan')
        );

        return redirect()->to(site_url($prefix . '/inbox'))->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }

    public function jadikanTiketInbox(int $id)
    {
        $prefix = $this->staffPrefix();
        $res    = (new OmnichannelService())->convertToComplaint(
            $id,
            (int) session('id'),
            (string) (session('nama') ?? 'Tim Layanan')
        );

        $goTo = ! empty($res['complaint_id'])
            ? site_url($prefix . '/komplain/' . (int) $res['complaint_id'])
            : site_url($prefix . '/inbox');

        return redirect()->to($goTo)->with($res['ok'] ? 'pesan' : 'error', $res['message']);
    }
}

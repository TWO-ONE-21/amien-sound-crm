<?php

namespace App\Libraries;

use App\Models\InteractionModel;
use App\Models\MemberModel;
use App\Models\NotifikasiModel;
use App\Models\RfmAnalyticsModel;
use CodeIgniter\HTTP\RequestInterface;

class CustomerCrmService
{
    public function getCustomerListData(array $filters = []): array
    {
        $matrix = (new RfmAnalyticsModel())->getDaftarMemberRfm();

        $summary = [
            'total'     => count($matrix),
            'baru'      => 0,
            'loyal'     => 0,
            'vip'       => 0,
            'prospek'   => 0,
            'negosiasi' => 0,
            'deal'      => 0,
            'p_loyal'   => 0,
        ];

        foreach ($matrix as $c) {
            $kat = $c['kategori_pelanggan'] ?? 'Baru';
            if ($kat === 'VIP') {
                $summary['vip']++;
            } elseif ($kat === 'Loyal') {
                $summary['loyal']++;
            } else {
                $summary['baru']++;
            }

            $stage = $c['pipeline_stage'] ?? 'prospek';
            if ($stage === 'loyal') {
                $summary['p_loyal']++;
            } elseif ($stage === 'deal') {
                $summary['deal']++;
            } elseif ($stage === 'negosiasi') {
                $summary['negosiasi']++;
            } else {
                $summary['prospek']++;
            }
        }

        $q        = mb_strtolower(trim((string) ($filters['q'] ?? '')));
        $kategori = trim((string) ($filters['kategori'] ?? ''));
        $pipeline = trim((string) ($filters['pipeline'] ?? ''));

        $filtered = array_values(array_filter($matrix, static function (array $c) use ($q, $kategori, $pipeline): bool {
            if ($kategori !== '' && strcasecmp((string) ($c['kategori_pelanggan'] ?? ''), $kategori) !== 0) {
                return false;
            }
            if ($pipeline !== '' && strtolower((string) ($c['pipeline_stage'] ?? '')) !== strtolower($pipeline)) {
                return false;
            }
            if ($q !== '') {
                $haystack = mb_strtolower(implode(' ', [
                    (string) ($c['nama'] ?? ''),
                    (string) ($c['username'] ?? ''),
                    (string) ($c['email'] ?? ''),
                    (string) ($c['no_hp'] ?? ''),
                    (string) ($c['alamat'] ?? ''),
                ]));
                if (! str_contains($haystack, $q)) {
                    return false;
                }
            }
            return true;
        }));

        return [
            'customers' => $filtered,
            'summary'   => $summary,
            'filters'   => [
                'q'        => (string) ($filters['q'] ?? ''),
                'kategori' => $kategori,
                'pipeline' => $pipeline,
            ],
        ];
    }

    /**
     * @return array{ok: bool, message: string, member_id?: int}
     */
    public function saveCustomer(RequestInterface $request, ?int $id = null): array
    {
        $model    = new MemberModel();
        $existing = $id ? $model->find($id) : null;
        if ($id && ! $existing) {
            return ['ok' => false, 'message' => 'Data pelanggan tidak ditemukan.'];
        }

        $nama          = trim((string) $request->getPost('nama'));
        $usernameInput = strtolower(trim((string) $request->getPost('username')));
        $email         = strtolower(trim((string) $request->getPost('email')));
        $noHp          = trim((string) $request->getPost('no_hp'));
        $alamat        = trim((string) $request->getPost('alamat'));
        $tglLahir      = trim((string) $request->getPost('tanggal_lahir'));
        $kategori      = trim((string) ($request->getPost('kategori_pelanggan') ?: ($existing['kategori_pelanggan'] ?? 'Baru')));
        $pipeline      = trim((string) ($request->getPost('pipeline_stage') ?: ($existing['pipeline_stage'] ?? 'prospek')));
        $pipelineNotes = trim((string) ($request->getPost('pipeline_notes') ?? ($existing['pipeline_notes'] ?? '')));
        $password      = (string) $request->getPost('password');

        if ($nama === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'message' => 'Nama lengkap dan format email valid wajib diisi.'];
        }

        if (! in_array($kategori, ['Baru', 'Loyal', 'VIP'], true)) {
            $kategori = 'Baru';
        }
        if (! in_array($pipeline, ['prospek', 'negosiasi', 'deal', 'loyal'], true)) {
            $pipeline = 'prospek';
        }
        if ($tglLahir !== '' && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglLahir)) {
            $tglLahir = '';
        }

        if ($existing) {
            if ($model->where('email', $email)->where('id !=', $id)->first()) {
                return ['ok' => false, 'message' => 'Email tersebut sudah digunakan pelanggan lain.'];
            }
            $data = [
                'nama'               => $nama,
                'email'              => $email,
                'no_hp'              => $noHp !== '' ? $noHp : '-',
                'alamat'             => $alamat !== '' ? $alamat : null,
                'tanggal_lahir'      => $tglLahir !== '' ? $tglLahir : null,
                'kategori_pelanggan' => $kategori,
                'pipeline_stage'     => $pipeline,
                'pipeline_notes'     => $pipelineNotes !== '' ? $pipelineNotes : null,
            ];
            if ($password !== '') {
                if (mb_strlen($password) < 6) {
                    return ['ok' => false, 'message' => 'Password baru minimal 6 karakter.'];
                }
                $data['password'] = password_hash($password, PASSWORD_DEFAULT);
            }

            $model->update($id, $data);

            ActivityLogger::record(
                'update_customer',
                'pelanggan',
                'Memperbarui data pelanggan ' . $nama . ' — Kategori: ' . $kategori . ', Pipeline: ' . strtoupper($pipeline),
                null,
                ['subject_type' => 'member', 'subject_id' => $id, 'after' => ['kategori' => $kategori, 'pipeline' => $pipeline]]
            );

            return ['ok' => true, 'message' => 'Data pelanggan ' . $nama . ' berhasil diperbarui.', 'member_id' => $id];
        }

        $username = $usernameInput !== ''
            ? preg_replace('/[^a-z0-9._-]/', '', $usernameInput)
            : preg_replace('/[^a-z0-9]/', '', strtolower($nama));
        if (strlen($username) < 3) {
            $username = 'member' . random_int(100, 999);
        }
        $baseUser = $username;
        $suffix   = 1;
        while ($model->where('username', $username)->first()) {
            $username = $baseUser . $suffix;
            $suffix++;
        }

        if ($model->where('email', $email)->first()) {
            return ['ok' => false, 'message' => 'Email sudah terdaftar untuk pelanggan lain.'];
        }

        $rawPassword = $password !== '' ? $password : 'member123';
        $mid         = (int) $model->insert([
            'nama'               => $nama,
            'username'           => $username,
            'email'              => $email,
            'no_hp'              => $noHp !== '' ? $noHp : '-',
            'alamat'             => $alamat !== '' ? $alamat : null,
            'tanggal_lahir'      => $tglLahir !== '' ? $tglLahir : null,
            'password'           => password_hash($rawPassword, PASSWORD_DEFAULT),
            'poin'               => 0,
            'kategori_pelanggan' => $kategori,
            'pipeline_stage'     => $pipeline,
            'pipeline_notes'     => $pipelineNotes !== '' ? $pipelineNotes : 'Didaftarkan oleh tim toko.',
        ], true);

        (new NotifikasiModel())->pushUntukStaff(
            'Pelanggan Baru Ditambahkan',
            $nama . ' (@' . $username . ') ditambahkan ke daftar member Amien Sound.',
            'admin/pelanggan/' . $mid,
            'owner/pelanggan/' . $mid,
            'info',
            'cs/pelanggan/' . $mid
        );

        ActivityLogger::record(
            'create_customer',
            'pelanggan',
            'Menambahkan pelanggan baru ' . $nama . ' (@' . $username . ')',
            null,
            ['subject_type' => 'member', 'subject_id' => $mid, 'after' => ['kategori' => $kategori, 'pipeline' => $pipeline]]
        );

        return ['ok' => true, 'message' => 'Pelanggan ' . $nama . ' berhasil ditambahkan (password awal: ' . ($password !== '' ? 'sesuai input' : 'member123') . ').', 'member_id' => $mid];
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function deleteCustomer(int $id): array
    {
        $model  = new MemberModel();
        $member = $model->find($id);
        if (! $member) {
            return ['ok' => false, 'message' => 'Data pelanggan tidak ditemukan.'];
        }

        $db = db_connect();
        $db->transStart();
        $db->table('keranjang_aktif')->where('member_id', $id)->delete();
        $db->table('customer_interactions')->where('member_id', $id)->delete();
        if ($db->tableExists('complaints')) {
            $cids = array_column($db->table('complaints')->select('id')->where('member_id', $id)->get()->getResultArray(), 'id');
            if (! empty($cids)) {
                $db->table('complaint_replies')->whereIn('complaint_id', $cids)->delete();
                $db->table('complaints')->whereIn('id', $cids)->delete();
            }
        }
        $db->table('pesanan')->where('member_id', $id)->update(['member_id' => null]);
        $db->table('ulasan_pesanan')->where('member_id', $id)->delete();
        if ($db->tableExists('omnichannel_messages')) {
            $db->table('omnichannel_messages')->where('member_id', $id)->update(['member_id' => null]);
        }
        $model->delete($id);
        $db->transComplete();

        ActivityLogger::record(
            'delete_customer',
            'pelanggan',
            'Menghapus data pelanggan: ' . $member['nama'] . ' (@' . ($member['username'] ?: '-') . ')',
            null,
            ['subject_type' => 'member', 'subject_id' => $id]
        );

        return ['ok' => true, 'message' => 'Data pelanggan ' . $member['nama'] . ' berhasil dihapus.'];
    }

    public function addInteraction(RequestInterface $request, int $staffId): array
    {
        $memberId = (int) $request->getPost('member_id');
        $member   = (new MemberModel())->find($memberId);
        if (! $member) {
            return ['ok' => false, 'message' => 'Pilih pelanggan yang valid untuk mencatat interaksi.'];
        }

        $channel = trim((string) ($request->getPost('channel') ?: 'whatsapp'));
        $type    = trim((string) ($request->getPost('interaction_type') ?: 'chat'));
        $summary = trim((string) $request->getPost('ringkasan'));
        $commit  = trim((string) $request->getPost('hasil_komitmen'));
        $fupDate = trim((string) $request->getPost('follow_up_at'));
        $status  = trim((string) ($request->getPost('status_tindak_lanjut') ?: 'perlu_tindak_lanjut'));

        if ($summary === '') {
            return ['ok' => false, 'message' => 'Ringkasan komunikasi atau catatan interaksi wajib diisi.'];
        }
        if (! array_key_exists($channel, InteractionModel::CHANNELS)) {
            $channel = 'whatsapp';
        }
        if (! array_key_exists($type, InteractionModel::TYPES)) {
            $type = 'chat';
        }
        if (! array_key_exists($status, InteractionModel::FOLLOW_UP_STATUSES)) {
            $status = 'perlu_tindak_lanjut';
        }

        $followUpAt = null;
        if ($fupDate !== '' && ($ts = strtotime($fupDate)) !== false) {
            $followUpAt = date('Y-m-d H:i:s', $ts);
        }

        $newId = (int) (new InteractionModel())->insert([
            'member_id'            => $memberId,
            'staff_id'             => $staffId > 0 ? $staffId : null,
            'channel'              => $channel,
            'interaction_type'     => $type,
            'ringkasan'            => $summary,
            'hasil_komitmen'       => $commit !== '' ? $commit : null,
            'follow_up_at'         => $followUpAt,
            'status_tindak_lanjut' => $status,
        ], true);

        ActivityLogger::record(
            'create_interaction',
            'interaksi',
            'Mencatat interaksi ' . strtoupper($channel) . ' (' . $type . ') untuk ' . $member['nama'],
            null,
            ['subject_type' => 'customer_interaction', 'subject_id' => $newId]
        );

        return ['ok' => true, 'message' => 'Jejak komunikasi pelanggan ' . $member['nama'] . ' berhasil disimpan.'];
    }

    public function updateInteractionStatus(int $id, string $status): array
    {
        $model = new InteractionModel();
        if (! $model->find($id) || ! array_key_exists($status, InteractionModel::FOLLOW_UP_STATUSES)) {
            return ['ok' => false, 'message' => 'Data interaksi atau status tidak valid.'];
        }
        $model->update($id, ['status_tindak_lanjut' => $status]);
        ActivityLogger::record('update_interaction', 'interaksi', 'Mengubah status tindak lanjut interaksi #' . $id . ' menjadi ' . $status, null, ['subject_type' => 'customer_interaction', 'subject_id' => $id]);

        return ['ok' => true, 'message' => 'Status tindak lanjut diperbarui.'];
    }

    public function updatePipelineStage(int $memberId, string $stage, ?string $notes = null): array
    {
        if (! in_array($stage, ['prospek', 'negosiasi', 'deal', 'loyal'], true)) {
            return ['ok' => false, 'message' => 'Tahap sales pipeline tidak valid.'];
        }

        $model  = new MemberModel();
        $member = $model->find($memberId);
        if (! $member) {
            return ['ok' => false, 'message' => 'Pelanggan tidak ditemukan.'];
        }

        $update = ['pipeline_stage' => $stage];
        if ($notes !== null) {
            $update['pipeline_notes'] = trim($notes) !== '' ? trim($notes) : null;
        }
        $model->update($memberId, $update);

        ActivityLogger::record('update_pipeline', 'pipeline', 'Memindahkan tahap penjualan ' . $member['nama'] . ' ke ' . strtoupper($stage), null, ['subject_type' => 'member', 'subject_id' => $memberId, 'after' => ['pipeline_stage' => $stage]]);

        return ['ok' => true, 'message' => 'Tahap pelanggan ' . $member['nama'] . ' dipindahkan ke ' . strtoupper($stage) . '.'];
    }

    public static function syncAfterOrderEvent(?int $memberId, bool $isCompleted): void
    {
        if (! $memberId || $memberId <= 0) {
            return;
        }

        $db          = db_connect();
        $memberModel = new MemberModel();
        $member      = $memberModel->find($memberId);
        if (! $member) {
            return;
        }

        $agg = $db->table('pesanan')
            ->select('COUNT(*) AS freq, COALESCE(SUM(total), 0) AS monetary')
            ->where('member_id', $memberId)
            ->where('status', 'Selesai')
            ->get()
            ->getRowArray();

        $freq     = (int) ($agg['freq'] ?? 0);
        $monetary = (int) ($agg['monetary'] ?? 0);

        $newKategori = (string) ($member['kategori_pelanggan'] ?? 'Baru');
        $derivedCat  = RfmAnalyticsModel::deriveCategory($freq, $monetary);
        $catRank     = ['Baru' => 1, 'Loyal' => 2, 'VIP' => 3];
        if (($catRank[$derivedCat] ?? 1) > ($catRank[$newKategori] ?? 1)) {
            $newKategori = $derivedCat;
        }

        $currentStage = (string) ($member['pipeline_stage'] ?? 'prospek');
        $stageRank    = ['prospek' => 1, 'negosiasi' => 2, 'deal' => 3, 'loyal' => 4];
        $targetStage  = $currentStage;

        if ($isCompleted) {
            $derivedStage = RfmAnalyticsModel::derivePipelineStage($freq, $monetary);
            if (($stageRank[$derivedStage] ?? 1) > ($stageRank[$targetStage] ?? 1)) {
                $targetStage = $derivedStage;
            }
        } elseif (($stageRank[$currentStage] ?? 1) < $stageRank['deal']) {
            $targetStage = 'deal';
        }

        $update = [];
        if ($newKategori !== ($member['kategori_pelanggan'] ?? 'Baru')) {
            $update['kategori_pelanggan'] = $newKategori;
        }
        if ($targetStage !== ($member['pipeline_stage'] ?? 'prospek')) {
            $update['pipeline_stage'] = $targetStage;
        }
        if (! empty($update)) {
            $memberModel->update($memberId, $update);
        }
    }
}

<?php

namespace App\Libraries;

use App\Models\ComplaintModel;
use App\Models\ComplaintReplyModel;
use App\Models\InteractionModel;
use App\Models\MemberModel;
use App\Models\NotifikasiModel;

class ComplaintService
{
    public function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if ($digits === '') {
            return '';
        }
        if (str_starts_with($digits, '62')) {
            $digits = '0' . substr($digits, 2);
        }
        return $digits;
    }

    public function resolveMemberId(?int $memberId, ?string $email, ?string $phone, ?string $socialHandle = null): ?int
    {
        $memberModel = new MemberModel();
        if ($memberId && $memberId > 0 && $memberModel->find($memberId)) {
            return $memberId;
        }

        $emailClean = strtolower(trim((string) $email));
        if ($emailClean !== '' && filter_var($emailClean, FILTER_VALIDATE_EMAIL)) {
            $byEmail = $memberModel->where('email', $emailClean)->first();
            if ($byEmail) {
                return (int) $byEmail['id'];
            }
        }

        $phoneNorm = $this->normalizePhone($phone);
        if ($phoneNorm !== '') {
            $suffix = substr($phoneNorm, -9);
            foreach ($memberModel->select('id, no_hp')->findAll() as $m) {
                $mNorm = $this->normalizePhone($m['no_hp'] ?? '');
                if ($mNorm !== '' && ($mNorm === $phoneNorm || ($suffix !== '' && str_ends_with($mNorm, $suffix)))) {
                    return (int) $m['id'];
                }
            }
        }

        $socialClean = strtolower(ltrim(trim((string) $socialHandle), '@'));
        if ($socialClean !== '') {
            $byUser = $memberModel->where('username', $socialClean)->first();
            if ($byUser) {
                return (int) $byUser['id'];
            }
        }

        return null;
    }

    /**
     * @return array{ok: bool, message: string, complaint_id?: int, nomor_tiket?: string}
     */
    public function createTicket(array $payload, ?int $staffId = null): array
    {
        $judul     = trim((string) ($payload['judul'] ?? ''));
        $deskripsi = trim((string) ($payload['deskripsi'] ?? ''));
        $channel   = trim((string) ($payload['channel'] ?? 'portal'));
        $prioritas = trim((string) ($payload['prioritas'] ?? 'normal'));
        $kategori  = trim((string) ($payload['kategori_masalah'] ?? 'Produk & Perlengkapan'));
        $pesananId = ! empty($payload['pesanan_id']) ? (int) $payload['pesanan_id'] : null;

        if ($judul === '' || $deskripsi === '') {
            return ['ok' => false, 'message' => 'Judul keluhan dan uraian masalah wajib diisi.'];
        }
        if (! array_key_exists($channel, ComplaintModel::CHANNELS)) {
            $channel = 'portal';
        }
        if (! array_key_exists($prioritas, ComplaintModel::PRIORITIES)) {
            $prioritas = 'normal';
        }

        $resolvedMemberId = $this->resolveMemberId(
            isset($payload['member_id']) ? (int) $payload['member_id'] : null,
            $payload['pelapor_email'] ?? null,
            $payload['pelapor_hp'] ?? null,
            $payload['pelapor_sosmed'] ?? null
        );
        $member = $resolvedMemberId ? (new MemberModel())->find($resolvedMemberId) : null;

        $pelaporNama   = trim((string) ($payload['pelapor_nama'] ?? ($member['nama'] ?? 'Pelanggan')));
        $pelaporEmail  = trim((string) ($payload['pelapor_email'] ?? ($member['email'] ?? '')));
        $pelaporHp     = trim((string) ($payload['pelapor_hp'] ?? ($member['no_hp'] ?? '')));
        $pelaporSosmed = trim((string) ($payload['pelapor_sosmed'] ?? ''));

        $model       = new ComplaintModel();
        $nomorTiket  = $model->generateTicketNumber();
        $complaintId = (int) $model->insert([
            'nomor_tiket'      => $nomorTiket,
            'member_id'        => $resolvedMemberId,
            'pesanan_id'       => $pesananId,
            'assigned_to'      => $staffId,
            'channel'          => $channel,
            'pelapor_nama'     => $pelaporNama !== '' ? $pelaporNama : 'Pelanggan',
            'pelapor_email'    => $pelaporEmail !== '' ? $pelaporEmail : null,
            'pelapor_hp'       => $pelaporHp !== '' ? $pelaporHp : null,
            'pelapor_sosmed'   => $pelaporSosmed !== '' ? $pelaporSosmed : null,
            'kategori_masalah' => $kategori !== '' ? $kategori : 'Umum',
            'judul'            => $judul,
            'deskripsi'        => $deskripsi,
            'prioritas'        => $prioritas,
            'status'           => 'terbuka',
        ], true);

        (new ComplaintReplyModel())->insert([
            'complaint_id' => $complaintId,
            'sender_type'  => $resolvedMemberId && ! $staffId ? 'member' : 'staff',
            'sender_id'    => $staffId ?: $resolvedMemberId,
            'sender_name'  => $staffId ? (string) (session('nama') ?? 'Tim Toko') : $pelaporNama,
            'pesan'        => $deskripsi,
            'created_at'   => date('Y-m-d H:i:s'),
        ]);

        if ($resolvedMemberId) {
            (new InteractionModel())->insert([
                'member_id'            => $resolvedMemberId,
                'staff_id'             => $staffId,
                'channel'              => $channel === 'portal' || $channel === 'live_chat' ? 'web' : $channel,
                'interaction_type'     => 'komplain',
                'ringkasan'            => '[' . $nomorTiket . '] ' . $judul . ' — ' . mb_substr($deskripsi, 0, 140),
                'status_tindak_lanjut' => 'perlu_tindak_lanjut',
            ]);
        }

        $notif = new NotifikasiModel();
        $notif->pushUntukStaff(
            'Komplain Baru ' . $nomorTiket,
            $pelaporNama . ' (' . (ComplaintModel::CHANNELS[$channel] ?? $channel) . '): ' . $judul,
            'admin/komplain/' . $complaintId,
            'owner/komplain/' . $complaintId,
            'warning',
            'cs/komplain/' . $complaintId
        );

        if ($resolvedMemberId) {
            $notif->pushUntukMember(
                $resolvedMemberId,
                'Tiket Komplain ' . $nomorTiket . ' Diterima',
                'Laporan "' . $judul . '" sudah diterima tim Amien Sound dan segera ditindaklanjuti.',
                'komplain/' . $complaintId,
                'info'
            );
        }

        $profil  = toko_profil();
        $alertTo = ! empty($profil['contact_email']) ? (string) $profil['contact_email'] : 'cs@amiensound.id';
        (new EmailDispatcher())->dispatch(
            $alertTo,
            'Tim Layanan Amien Sound',
            '[Tiket Komplain Baru] ' . $nomorTiket . ' — ' . $judul,
            'Tiket Komplain Baru Diterima',
            '<p>Terdapat laporan komplain baru melalui <strong>' . htmlspecialchars(ComplaintModel::CHANNELS[$channel] ?? $channel, ENT_QUOTES, 'UTF-8') . '</strong>:</p>'
            . '<ul><li><strong>Nomor Tiket:</strong> ' . htmlspecialchars($nomorTiket, ENT_QUOTES, 'UTF-8') . '</li>'
            . '<li><strong>Pelapor:</strong> ' . htmlspecialchars($pelaporNama, ENT_QUOTES, 'UTF-8') . '</li>'
            . '<li><strong>Judul:</strong> ' . htmlspecialchars($judul, ENT_QUOTES, 'UTF-8') . '</li></ul>'
            . '<p>' . nl2br(htmlspecialchars($deskripsi, ENT_QUOTES, 'UTF-8')) . '</p>',
            'complaint_alert',
            $resolvedMemberId,
            $staffId,
            site_url('cs/komplain/' . $complaintId),
            'Buka Tiket Komplain'
        );

        ActivityLogger::record(
            'create_complaint',
            'komplain',
            'Membuat tiket komplain ' . $nomorTiket . ' (' . $channel . '): ' . $judul,
            null,
            ['subject_type' => 'complaint', 'subject_id' => $complaintId, 'after' => ['member_id' => $resolvedMemberId, 'status' => 'terbuka']]
        );

        return [
            'ok'           => true,
            'message'      => 'Tiket komplain ' . $nomorTiket . ' berhasil dibuat' . ($resolvedMemberId ? ' dan terhubung ke akun pelanggan.' : '.'),
            'complaint_id' => $complaintId,
            'nomor_tiket'  => $nomorTiket,
        ];
    }

    public function replyTicket(int $ticketId, string $senderType, int $senderId, string $senderName, string $pesan, ?string $newStatus = null): array
    {
        $model  = new ComplaintModel();
        $ticket = $model->find($ticketId);
        if (! $ticket) {
            return ['ok' => false, 'message' => 'Tiket komplain tidak ditemukan.'];
        }

        $pesan = trim($pesan);
        if ($pesan === '' && $newStatus === null) {
            return ['ok' => false, 'message' => 'Isi balasan tidak boleh kosong.'];
        }

        if ($pesan !== '') {
            (new ComplaintReplyModel())->insert([
                'complaint_id' => $ticketId,
                'sender_type'  => $senderType === 'member' ? 'member' : 'staff',
                'sender_id'    => $senderId,
                'sender_name'  => $senderName,
                'pesan'        => $pesan,
                'created_at'   => date('Y-m-d H:i:s'),
            ]);
        }

        $update = [];
        if ($newStatus !== null && array_key_exists($newStatus, ComplaintModel::STATUSES)) {
            $update['status'] = $newStatus;
            if ($newStatus === 'selesai') {
                $update['resolved_at'] = date('Y-m-d H:i:s');
            }
        } elseif ($senderType === 'staff' && $ticket['status'] === 'terbuka') {
            $update['status'] = 'diproses';
        }
        if ($senderType === 'staff') {
            $update['assigned_to'] = $senderId;
        }
        if (! empty($update)) {
            $model->update($ticketId, $update);
        }

        $notif = new NotifikasiModel();
        if ($senderType === 'staff' && ! empty($ticket['member_id'])) {
            $notif->pushUntukMember(
                (int) $ticket['member_id'],
                'Balasan Komplain ' . $ticket['nomor_tiket'],
                $pesan !== '' ? mb_substr($pesan, 0, 120) : 'Status tiket diperbarui menjadi ' . strtoupper((string) ($update['status'] ?? $ticket['status'])),
                'komplain/' . $ticketId,
                'info'
            );
        } elseif ($senderType === 'member') {
            $notif->pushUntukStaff(
                'Balasan Member pada ' . $ticket['nomor_tiket'],
                $senderName . ' membalas komplain: ' . mb_substr($pesan, 0, 100),
                'admin/komplain/' . $ticketId,
                'owner/komplain/' . $ticketId,
                'warning',
                'cs/komplain/' . $ticketId
            );
        }

        ActivityLogger::record(
            'reply_complaint',
            'komplain',
            ($senderType === 'staff' ? 'Staff' : 'Member') . ' merespons tiket ' . $ticket['nomor_tiket'],
            null,
            ['subject_type' => 'complaint', 'subject_id' => $ticketId, 'after' => ['status' => $update['status'] ?? $ticket['status']]]
        );

        return ['ok' => true, 'message' => 'Tanggapan & status komplain ' . $ticket['nomor_tiket'] . ' berhasil diperbarui.'];
    }

    public function mergeTicket(int $sourceId, int $targetId, int $staffId, string $staffName): array
    {
        if ($sourceId <= 0 || $targetId <= 0 || $sourceId === $targetId) {
            return ['ok' => false, 'message' => 'Pilih tiket tujuan yang berbeda untuk digabungkan.'];
        }

        $model  = new ComplaintModel();
        $source = $model->find($sourceId);
        $target = $model->find($targetId);
        if (! $source || ! $target) {
            return ['ok' => false, 'message' => 'Tiket asal atau tujuan tidak ditemukan.'];
        }

        $replyModel = new ComplaintReplyModel();
        foreach ($replyModel->getForTicket($sourceId) as $sr) {
            $replyModel->insert([
                'complaint_id' => $targetId,
                'sender_type'  => $sr['sender_type'],
                'sender_id'    => $sr['sender_id'],
                'sender_name'  => $sr['sender_name'] . ' [Dari ' . $source['nomor_tiket'] . ' - ' . strtoupper((string) $source['channel']) . ']',
                'pesan'        => $sr['pesan'],
                'created_at'   => $sr['created_at'] ?: date('Y-m-d H:i:s'),
            ]);
        }

        $model->update($sourceId, [
            'merged_into_id' => $targetId,
            'status'         => 'selesai',
            'resolved_at'    => date('Y-m-d H:i:s'),
        ]);

        $replyModel->insert([
            'complaint_id' => $sourceId,
            'sender_type'  => 'staff',
            'sender_id'    => $staffId,
            'sender_name'  => $staffName,
            'pesan'        => 'Tiket ini digabungkan ke tiket utama ' . $target['nomor_tiket'] . ' agar seluruh riwayat lintas saluran terpusat.',
            'created_at'   => date('Y-m-d H:i:s'),
        ]);

        ActivityLogger::record(
            'merge_complaint',
            'komplain',
            'Menggabungkan tiket ' . $source['nomor_tiket'] . ' ke tiket utama ' . $target['nomor_tiket'],
            null,
            ['subject_type' => 'complaint', 'subject_id' => $targetId, 'after' => ['merged_source' => $source['nomor_tiket']]]
        );

        return ['ok' => true, 'message' => 'Tiket ' . $source['nomor_tiket'] . ' berhasil digabungkan ke ' . $target['nomor_tiket'] . '.'];
    }
}

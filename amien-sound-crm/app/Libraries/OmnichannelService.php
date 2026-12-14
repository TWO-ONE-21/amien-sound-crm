<?php

namespace App\Libraries;

use App\Models\ComplaintModel;
use App\Models\InteractionModel;
use App\Models\MemberModel;
use App\Models\NotifikasiModel;
use App\Models\OmnichannelMessageModel;

class OmnichannelService
{
    public function captureIncoming(array $payload, ?int $staffId = null): array
    {
        $channel = trim((string) ($payload['channel'] ?? 'contact_form'));
        if (! array_key_exists($channel, OmnichannelMessageModel::CHANNELS)) {
            $channel = 'contact_form';
        }

        $senderName = trim((string) ($payload['sender_name'] ?? ''));
        $message    = trim((string) ($payload['message'] ?? ''));
        if ($senderName === '' || $message === '') {
            return ['ok' => false, 'message' => 'Nama pengirim dan isi pesan wajib diisi.'];
        }

        $email  = strtolower(trim((string) ($payload['sender_email'] ?? '')));
        $phone  = trim((string) ($payload['sender_phone'] ?? ''));
        $handle = trim((string) ($payload['sender_handle'] ?? ''));

        $complaintService = new ComplaintService();
        $resolvedMemberId = $complaintService->resolveMemberId(
            ! empty($payload['member_id']) ? (int) $payload['member_id'] : null,
            $email,
            $phone,
            $handle
        );

        if ($resolvedMemberId) {
            $m = (new MemberModel())->find($resolvedMemberId);
            if ($m) {
                $email = $email !== '' ? $email : (string) ($m['email'] ?? '');
                $phone = $phone !== '' ? $phone : (string) ($m['no_hp'] ?? '');
            }
        }

        $now   = date('Y-m-d H:i:s');
        $model = new OmnichannelMessageModel();
        $msgId = (int) $model->insert([
            'member_id'     => $resolvedMemberId,
            'session_key'   => ! empty($payload['session_key']) ? (string) $payload['session_key'] : null,
            'channel'       => $channel,
            'sender_name'   => mb_substr($senderName, 0, 120),
            'sender_email'  => $email !== '' ? mb_substr($email, 0, 150) : null,
            'sender_phone'  => $phone !== '' ? mb_substr($phone, 0, 40) : null,
            'sender_handle' => $handle !== '' ? mb_substr($handle, 0, 100) : null,
            'subject'       => ! empty($payload['subject']) ? mb_substr(trim((string) $payload['subject']), 0, 160) : 'Pesan ' . (OmnichannelMessageModel::CHANNELS[$channel]['label'] ?? $channel),
            'message'       => $message,
            'status'        => 'baru',
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);

        if ($resolvedMemberId) {
            $intChannel = in_array($channel, ['live_chat', 'contact_form'], true) ? 'web' : $channel;
            (new InteractionModel())->insert([
                'member_id'            => $resolvedMemberId,
                'staff_id'             => $staffId,
                'channel'              => $intChannel,
                'interaction_type'     => 'chat',
                'ringkasan'            => '[' . (OmnichannelMessageModel::CHANNELS[$channel]['label'] ?? $channel) . '] ' . mb_substr($message, 0, 220),
                'hasil_komitmen'       => 'Menunggu respon tim toko',
                'status_tindak_lanjut' => 'perlu_tindak_lanjut',
                'created_at'           => $now,
                'updated_at'           => $now,
            ]);
        }

        $chLabel = OmnichannelMessageModel::CHANNELS[$channel]['label'] ?? $channel;
        (new NotifikasiModel())->pushUntukStaff(
            'Pesan Masuk (' . $chLabel . ')',
            $senderName . ': ' . mb_substr($message, 0, 90),
            'admin/inbox',
            'owner/inbox',
            'info',
            'cs/inbox'
        );

        ActivityLogger::record(
            'create',
            'inbox',
            'Pesan omnichannel masuk dari ' . $senderName . ' via ' . $chLabel,
            'omnichannel_messages',
            $msgId,
            ['channel' => $channel, 'member_id' => $resolvedMemberId]
        );

        return [
            'ok'         => true,
            'message'    => 'Pesan Anda telah diterima tim layanan Amien Sound. Terima kasih!',
            'message_id' => $msgId,
            'member_id'  => $resolvedMemberId,
        ];
    }

    public function replyMessage(int $id, string $replyText, int $staffId, string $staffName): array
    {
        $model = new OmnichannelMessageModel();
        $row   = $model->find($id);
        if (! $row) {
            return ['ok' => false, 'message' => 'Pesan omnichannel tidak ditemukan.'];
        }

        $replyText = trim($replyText);
        if ($replyText === '') {
            return ['ok' => false, 'message' => 'Isi balasan tidak boleh kosong.'];
        }

        $now = date('Y-m-d H:i:s');
        $model->update($id, [
            'reply_text' => $replyText,
            'replied_by' => $staffId,
            'replied_at' => $now,
            'status'     => $row['status'] === 'tiket_komplain' ? 'tiket_komplain' : 'dibalas',
            'updated_at' => $now,
        ]);

        if (! empty($row['member_id'])) {
            $intChannel = in_array((string) $row['channel'], ['live_chat', 'contact_form'], true) ? 'web' : (string) $row['channel'];
            (new InteractionModel())->insert([
                'member_id'            => (int) $row['member_id'],
                'staff_id'             => $staffId,
                'channel'              => $intChannel,
                'interaction_type'     => 'follow_up',
                'ringkasan'            => 'Balasan pesan (' . $row['sender_name'] . '): ' . mb_substr($replyText, 0, 200),
                'hasil_komitmen'       => 'Sudah ditanggapi oleh ' . $staffName,
                'status_tindak_lanjut' => 'selesai',
                'created_at'           => $now,
                'updated_at'           => $now,
            ]);

            (new NotifikasiModel())->pushUntukMember(
                (int) $row['member_id'],
                'Balasan Pesan dari ' . $staffName,
                mb_substr($replyText, 0, 110),
                'kontak',
                'info'
            );
        }

        $emailNote = '';
        if (! empty($row['sender_email']) && filter_var($row['sender_email'], FILTER_VALIDATE_EMAIL)) {
            $dispatch = (new EmailDispatcher())->dispatch(
                (string) $row['sender_email'],
                (string) $row['sender_name'],
                'Re: ' . ($row['subject'] ?: 'Pesan Anda di Toko Pancing Amien Sound'),
                'Balasan Tim Layanan Pelanggan',
                '<p>' . nl2br(esc($replyText)) . '</p>',
                'inbox_reply',
                ! empty($row['member_id']) ? (int) $row['member_id'] : null,
                $staffId,
                site_url('kontak'),
                'Buka Halaman Kontak'
            );
            $emailNote = $dispatch['ok'] ? ' & email dikirim (' . $dispatch['delivery_mode'] . ')' : '';
        }

        ActivityLogger::record('reply', 'inbox', 'Membalas pesan omnichannel #' . $id, 'omnichannel_messages', $id);

        return ['ok' => true, 'message' => 'Balasan berhasil disimpan' . $emailNote . '.'];
    }

    public function convertToComplaint(int $id, int $staffId, string $staffName): array
    {
        $model = new OmnichannelMessageModel();
        $row   = $model->find($id);
        if (! $row) {
            return ['ok' => false, 'message' => 'Pesan omnichannel tidak ditemukan.'];
        }
        if (! empty($row['converted_complaint_id'])) {
            return ['ok' => true, 'message' => 'Pesan ini sudah dikonversi ke tiket komplain.', 'complaint_id' => (int) $row['converted_complaint_id']];
        }

        $chMap = [
            'contact_form' => 'portal',
            'live_chat'    => 'live_chat',
            'whatsapp'     => 'whatsapp',
            'instagram'    => 'instagram',
            'email'        => 'email',
        ];
        $ticketChannel = $chMap[(string) $row['channel']] ?? 'portal';

        $res = (new ComplaintService())->createTicket([
            'member_id'        => $row['member_id'],
            'channel'          => $ticketChannel,
            'pelapor_nama'     => $row['sender_name'],
            'pelapor_email'    => $row['sender_email'],
            'pelapor_hp'       => $row['sender_phone'],
            'pelapor_sosmed'   => $row['sender_handle'],
            'kategori_masalah' => 'Komplain Omnichannel',
            'prioritas'        => 'normal',
            'judul'            => $row['subject'] ?: ('Keluhan ' . $row['sender_name']),
            'deskripsi'        => $row['message'],
        ], $staffId);

        if (! $res['ok']) {
            return $res;
        }

        $model->update($id, [
            'status'                 => 'tiket_komplain',
            'converted_complaint_id' => (int) $res['complaint_id'],
            'updated_at'             => date('Y-m-d H:i:s'),
        ]);

        ActivityLogger::record(
            'convert_ticket',
            'inbox',
            'Mengonversi pesan #' . $id . ' menjadi tiket komplain ' . $res['nomor_tiket'] . ' oleh ' . $staffName,
            'omnichannel_messages',
            $id,
            ['complaint_id' => (int) $res['complaint_id']]
        );

        return [
            'ok'           => true,
            'message'      => 'Pesan berhasil dijadikan Tiket Komplain ' . $res['nomor_tiket'] . '.',
            'complaint_id' => (int) $res['complaint_id'],
        ];
    }
}

<?php

namespace App\Libraries;

use App\Models\EmailLogModel;
use App\Models\KuponModel;
use App\Models\MemberModel;
use App\Models\NotifikasiModel;
use App\Models\ProfilTokoModel;

class AutomationService
{
    public function runDailyAutomation(bool $force = false, ?int $triggeredBy = null): array
    {
        $profilModel = new ProfilTokoModel();
        $profil      = $profilModel->getProfil();
        $cfg         = $profilModel->getAutomationConfig();
        $today       = date('Y-m-d');

        if (! $force) {
            if (empty($cfg['enabled'])) {
                return ['ok' => true, 'skipped' => true, 'reason' => 'Otomatisasi sedang nonaktif.'];
            }
            if (($cfg['last_daily_run'] ?? '') === $today) {
                return ['ok' => true, 'skipped' => true, 'reason' => 'Otomatisasi hari ini sudah berjalan.'];
            }
        }

        $db         = db_connect();
        $dispatcher = new EmailDispatcher();
        $notif      = new NotifikasiModel();
        $kuponModel = new KuponModel();
        $emailLogs  = new EmailLogModel();

        $summary = [
            'ok'               => true,
            'skipped'          => false,
            'birthday_sent'    => 0,
            'winback_sent'     => 0,
            'payment_reminder' => 0,
            'errors'           => 0,
        ];

        if (! empty($cfg['birthday_enabled'])) {
            $md = date('m-d');
            $birthdayMembers = $db->table('members')
                ->where('DATE_FORMAT(tanggal_lahir, "%m-%d") = ' . $db->escape($md), null, false)
                ->get()
                ->getResultArray();

            $bdayKode   = trim((string) ($cfg['birthday_voucher_code'] ?? 'STRIKE10'));
            $bdayCoupon = $bdayKode !== '' ? $kuponModel->where('kode', $bdayKode)->where('aktif', 'Y')->first() : null;

            foreach ($birthdayMembers as $m) {
                $already = $emailLogs->where('automation_type', 'birthday')
                    ->where('member_id', (int) $m['id'])
                    ->where('DATE(created_at) = ' . $db->escape($today), null, false)
                    ->countAllResults();
                if ($already > 0) {
                    continue;
                }

                $notif->pushUntukMember(
                    (int) $m['id'],
                    'Selamat Ulang Tahun, ' . $m['nama'] . '!',
                    'Semoga makin sering strike! Gunakan kode promo ' . ($bdayCoupon['kode'] ?? $bdayKode) . ' di halaman Promo.',
                    'promo',
                    'success'
                );

                if (! empty($m['email']) && filter_var($m['email'], FILTER_VALIDATE_EMAIL)) {
                    $voucherHtml = $bdayCoupon
                        ? '<p>Sebagai hadiah spesial hari ini, gunakan kode promo <strong>' . esc($bdayCoupon['kode']) . '</strong> (' . esc($bdayCoupon['judul'] ?? 'Diskon Spesial') . ') saat checkout!</p>'
                        : '<p>Dapatkan penawaran spesial perlengkapan pancing di halaman Promo kami.</p>';

                    $res = $dispatcher->dispatch(
                        (string) $m['email'],
                        (string) $m['nama'],
                        'Selamat Ulang Tahun dari ' . ($profil['nama_toko'] ?? 'Amien Sound') . '!',
                        'Selamat Ulang Tahun, ' . $m['nama'] . '!',
                        '<p>Segenap tim <strong>' . esc($profil['nama_toko'] ?? 'Toko Pancing Amien Sound') . '</strong> mengucapkan selamat ulang tahun. Semoga sehat selalu dan selalu beruntung di setiap trip mancing!</p>' . $voucherHtml,
                        'birthday',
                        (int) $m['id'],
                        $triggeredBy,
                        site_url('promo'),
                        'Lihat Promo Ulang Tahun'
                    );
                    if ($res['ok']) {
                        $summary['birthday_sent']++;
                    } else {
                        $summary['errors']++;
                    }
                }
            }
        }

        if (! empty($cfg['winback_enabled'])) {
            $days        = max(7, (int) ($cfg['inactive_days'] ?? 30));
            $cutoff      = date('Y-m-d H:i:s', strtotime('-' . $days . ' days'));
            $winKode     = trim((string) ($cfg['winback_voucher_code'] ?? 'WINBACK15K'));
            $winCoupon   = $winKode !== '' ? $kuponModel->where('kode', $winKode)->where('aktif', 'Y')->first() : null;

            $members = $db->table('members m')
                ->select('m.*, MAX(p.created_at) AS last_order_at')
                ->join('pesanan p', "p.member_id = m.id AND p.status != 'Dibatalkan'", 'left')
                ->groupBy('m.id')
                ->get()
                ->getResultArray();

            foreach ($members as $m) {
                $refDate = $m['last_order_at'] ?: ($m['created_at'] ?? null);
                if (! $refDate || $refDate > $cutoff) {
                    continue;
                }

                $alreadyRecent = $emailLogs->where('automation_type', 'winback')
                    ->where('member_id', (int) $m['id'])
                    ->where('created_at >=', $cutoff)
                    ->countAllResults();
                if ($alreadyRecent > 0) {
                    continue;
                }

                $notif->pushUntukMember(
                    (int) $m['id'],
                    'Kami Kangen! Ada Voucher ' . ($winCoupon['kode'] ?? $winKode),
                    'Sudah ' . $days . '+ hari tidak belanja alat pancing. Klaim voucher ' . ($winCoupon['kode'] ?? $winKode) . ' sekarang!',
                    'promo',
                    'warning'
                );

                if (! empty($m['email']) && filter_var($m['email'], FILTER_VALIDATE_EMAIL)) {
                    $voucherHtml = $winCoupon
                        ? '<p>Gunakan kode voucher <strong>' . esc($winCoupon['kode']) . '</strong> (' . esc($winCoupon['judul'] ?? 'Voucher Kangen') . ') untuk belanja berikutnya.</p>'
                        : '<p>Cek katalog terbaru Joran, Reel, dan Umpan spesial di website kami.</p>';

                    $res = $dispatcher->dispatch(
                        (string) $m['email'],
                        (string) $m['nama'],
                        'Voucher Spesial Kangen Member — ' . ($winCoupon['kode'] ?? $winKode),
                        'Waktunya Siapkan Gear Mancing Baru!',
                        '<p>Halo <strong>' . esc($m['nama']) . '</strong>, sudah lebih dari ' . $days . ' hari sejak kunjungan terakhir Anda. Kami menyiapkan penawaran spesial khusus untuk member setia.</p>' . $voucherHtml,
                        'winback',
                        (int) $m['id'],
                        $triggeredBy,
                        site_url('promo'),
                        'Klaim Voucher Sekarang'
                    );
                    if ($res['ok']) {
                        $summary['winback_sent']++;
                    } else {
                        $summary['errors']++;
                    }
                }
            }
        }

        if (! empty($cfg['payment_reminder_enabled'])) {
            $unpaidOrders = $db->table('pesanan p')
                ->select('p.*, m.nama AS member_nama, m.email AS member_email')
                ->join('members m', 'm.id = p.member_id', 'inner')
                ->whereIn('p.status', ['Menunggu Pembayaran', 'Menunggu Konfirmasi'])
                ->where('p.status_bayar !=', 'paid')
                ->whereIn('p.pembayaran', ['transfer', 'qris'])
                ->orderBy('p.id', 'DESC')
                ->limit(40)
                ->get()
                ->getResultArray();

            foreach ($unpaidOrders as $ord) {
                $memberId = (int) $ord['member_id'];
                $already = $emailLogs->where('automation_type', 'payment_reminder')
                    ->where('member_id', $memberId)
                    ->where('DATE(created_at) = ' . $db->escape($today), null, false)
                    ->like('subject', (string) ($ord['kode_invoice'] ?: ('#' . $ord['id'])))
                    ->countAllResults();
                if ($already > 0) {
                    continue;
                }

                $inv = $ord['kode_invoice'] ?: ('#' . $ord['id']);
                $notif->pushUntukMember(
                    $memberId,
                    'Pengingat Pembayaran ' . $inv,
                    'Pesanan senilai ' . rupiah((int) $ord['total']) . ' menunggu konfirmasi/bukti transfer agar segera kami proses.',
                    'pesanan/' . (int) $ord['id'],
                    'warning'
                );

                if (! empty($ord['member_email']) && filter_var($ord['member_email'], FILTER_VALIDATE_EMAIL)) {
                    $res = $dispatcher->dispatch(
                        (string) $ord['member_email'],
                        (string) ($ord['member_nama'] ?: 'Pelanggan'),
                        'Pengingat Pembayaran Pesanan ' . $inv,
                        'Selesaikan Pembayaran Pesanan ' . $inv,
                        '<p>Halo <strong>' . esc($ord['member_nama']) . '</strong>, pesanan Anda dengan kode faktur <strong>' . esc($inv) . '</strong> senilai <strong>' . rupiah((int) $ord['total']) . '</strong> berstatus <em>' . esc($ord['status']) . '</em>.</p><p>Silakan unggah bukti pembayaran agar tim kami segera menyiapkan perlengkapan Anda.</p>',
                        'payment_reminder',
                        $memberId,
                        $triggeredBy,
                        site_url('pesanan/' . (int) $ord['id']),
                        'Cek & Upload Bukti Bayar'
                    );
                    if ($res['ok']) {
                        $summary['payment_reminder']++;
                    } else {
                        $summary['errors']++;
                    }
                }
            }
        }

        $cfg['last_daily_run'] = $today;
        if (! empty($profil['id'])) {
            $profilModel->update((int) $profil['id'], [
                'automation_config_json' => json_encode($cfg, JSON_UNESCAPED_UNICODE),
                'updated_at'             => date('Y-m-d H:i:s'),
            ]);
        }

        ActivityLogger::record(
            'automation_run',
            'otomatisasi',
            'Menjalankan otomatisasi CRM (Birthday: ' . $summary['birthday_sent'] . ', Winback: ' . $summary['winback_sent'] . ', Reminder: ' . $summary['payment_reminder'] . ')',
            'email_logs',
            null,
            $summary
        );

        return $summary;
    }

    public function sendManual(int $memberId, string $subject, string $message, int $triggeredBy, string $type = 'manual_broadcast'): array
    {
        $member = (new MemberModel())->find($memberId);
        if (! $member) {
            return ['ok' => false, 'message' => 'Data pelanggan tidak ditemukan.'];
        }

        $subject = trim($subject);
        $message = trim($message);
        if ($subject === '' || $message === '') {
            return ['ok' => false, 'message' => 'Subjek dan isi pesan wajib diisi.'];
        }

        (new NotifikasiModel())->pushUntukMember(
            $memberId,
            $subject,
            mb_substr(strip_tags($message), 0, 120),
            'promo',
            'info'
        );

        return $this->dispatchAndBuildResult(
            (string) ($member['email'] ?? ''),
            (string) $member['nama'],
            $subject,
            $message,
            $type,
            $memberId,
            $triggeredBy,
            'Mengirim email manual ke ' . $member['nama'] . ' (' . $subject . ')'
        );
    }

    public function sendCustomEmail(string $toEmail, string $toName, string $subject, string $message, int $triggeredBy): array
    {
        $toEmail = trim($toEmail);
        $toName  = trim($toName) !== '' ? trim($toName) : 'Pelanggan';
        $subject = trim($subject);
        $message = trim($message);

        if ($subject === '' || $message === '') {
            return ['ok' => false, 'message' => 'Subjek dan isi pesan wajib diisi.'];
        }

        return $this->dispatchAndBuildResult(
            $toEmail,
            $toName,
            $subject,
            $message,
            'custom_email',
            null,
            $triggeredBy,
            'Mengirim email kustom ke ' . $toEmail . ' (' . $subject . ')'
        );
    }

    private function dispatchAndBuildResult(
        string $toEmail,
        string $toName,
        string $subject,
        string $message,
        string $type,
        ?int $memberId,
        int $triggeredBy,
        string $auditLabel
    ): array {
        if ($toEmail === '' || ! filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'message' => 'Alamat email tujuan tidak valid atau belum diisi.'];
        }

        $res = (new EmailDispatcher())->dispatch(
            $toEmail,
            $toName,
            $subject,
            $subject,
            '<p>' . nl2br(esc($message)) . '</p>',
            $type,
            $memberId,
            $triggeredBy,
            site_url('promo'),
            'Kunjungi Amien Sound'
        );

        if ($res['ok']) {
            ActivityLogger::record('send_email', 'otomatisasi', $auditLabel, 'email_logs', $memberId);
        }

        if (($res['delivery_mode'] ?? '') === 'smtp' && ($res['status'] ?? '') !== 'sent') {
            return [
                'ok'      => false,
                'message' => 'SMTP gagal mengirim ke ' . $toEmail . ' (tersimpan di Outbox): ' . ($res['error'] ?? 'Periksa konfigurasi SMTP.'),
            ];
        }

        return [
            'ok'      => $res['ok'],
            'message' => $res['ok']
                ? 'Email dikirim ke ' . $toEmail . ' (mode: ' . $res['delivery_mode'] . ', status: ' . $res['status'] . ').'
                : ('Gagal mengirim email: ' . ($res['error'] ?? 'Kesalahan tidak diketahui')),
        ];
    }
}

<?php

namespace App\Libraries;

use App\Models\EmailLogModel;
use App\Models\ProfilTokoModel;
use Config\Email as EmailConfig;
use Config\Services;

class EmailDispatcher
{
    public function dispatch(
        string $toEmail,
        string $toName,
        string $subject,
        string $headline,
        string $messageHtml,
        string $type = 'manual_broadcast',
        ?int $memberId = null,
        ?int $triggeredBy = null,
        ?string $ctaUrl = null,
        ?string $ctaLabel = null
    ): array {
        $toEmail = trim($toEmail);
        if (! filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            return ['ok' => false, 'status' => 'failed', 'delivery_mode' => 'outbox_only', 'error' => 'Alamat email tidak valid.'];
        }

        $profil    = toko_profil();
        $namaToko  = (string) ($profil['nama_toko'] ?? 'Toko Pancing Amien Sound');
        $bodyHtml  = $this->renderTemplate($namaToko, $toName, $headline, $messageHtml, $ctaUrl, $ctaLabel);
        $plainText = trim(preg_replace('/\s+/', ' ', strip_tags($headline . ' — ' . $messageHtml)));
        $bodyPrev  = mb_substr($plainText, 0, 240);

        $emailCfg    = new EmailConfig();
        $autoCfg     = (new ProfilTokoModel())->getAutomationConfig();
        $smtpFromUi  = ! empty($autoCfg['smtp_enabled']) && trim((string) ($autoCfg['smtp_host'] ?? '')) !== '' && trim((string) ($autoCfg['smtp_user'] ?? '')) !== '' && trim((string) ($autoCfg['smtp_pass'] ?? '')) !== '';
        $smtpFromEnv = ($emailCfg->protocol === 'smtp') && trim((string) $emailCfg->SMTPHost) !== '' && trim((string) $emailCfg->SMTPUser) !== '';
        $smtpEnabled = $smtpFromUi || $smtpFromEnv;

        $status       = 'logged';
        $deliveryMode = 'outbox_preview';
        $errorMsg     = null;
        $sentAt       = date('Y-m-d H:i:s');

        if ($smtpEnabled) {
            $deliveryMode = 'smtp';
            try {
                $mailer = Services::email();
                $mailer->clear(true);
                if ($smtpFromUi) {
                    $mailer->initialize([
                        'protocol'    => 'smtp',
                        'SMTPHost'    => (string) $autoCfg['smtp_host'],
                        'SMTPPort'    => (int) ($autoCfg['smtp_port'] ?? 587),
                        'SMTPCrypto'  => (string) ($autoCfg['smtp_crypto'] ?? 'tls'),
                        'SMTPUser'    => trim((string) $autoCfg['smtp_user']),
                        'SMTPPass'    => preg_replace('/\s+/', '', (string) $autoCfg['smtp_pass']),
                        'SMTPTimeout' => 15,
                        'mailType'    => 'html',
                        'charset'     => 'utf-8',
                        'newline'     => "\r\n",
                        'CRLF'        => "\r\n",
                    ]);
                }
                $fromEmail = $smtpFromUi ? (string) ($autoCfg['from_email'] ?: $autoCfg['smtp_user']) : ($emailCfg->fromEmail ?: 'no-reply@amiensound.id');
                $fromName  = $smtpFromUi ? (string) ($autoCfg['from_name'] ?: $namaToko) : $namaToko;
                $mailer->setFrom($fromEmail, $fromName);
                $mailer->setTo($toEmail, $toName);
                $mailer->setSubject($subject);
                $mailer->setMessage($bodyHtml);
                if ($mailer->send(false)) {
                    $status = 'sent';
                } else {
                    $status   = 'logged';
                    $debugTxt = trim(preg_replace('/\s+/', ' ', strip_tags((string) $mailer->printDebugger(['headers']))));
                    $errorMsg = $debugTxt !== '' ? mb_substr($debugTxt, 0, 500) : 'SMTP gagal merespons; tersimpan di Outbox Toko.';
                }
            } catch (\Throwable $e) {
                $status   = 'logged';
                $errorMsg = $e->getMessage();
            }
        }

        (new EmailLogModel())->insert([
            'member_id'       => $memberId,
            'automation_type' => $type,
            'recipient_email' => $toEmail,
            'recipient_name'  => $toName,
            'subject'         => $subject,
            'body_preview'    => $bodyPrev,
            'body_html'       => $bodyHtml,
            'delivery_mode'   => $deliveryMode,
            'status'          => $status,
            'error_message'   => $errorMsg,
            'triggered_by'    => $triggeredBy,
            'sent_at'         => $sentAt,
            'created_at'      => $sentAt,
        ]);

        return ['ok' => true, 'status' => $status, 'delivery_mode' => $deliveryMode, 'error' => $errorMsg];
    }

    private function renderTemplate(
        string $namaToko,
        string $recipientName,
        string $headline,
        string $messageHtml,
        ?string $ctaUrl,
        ?string $ctaLabel
    ): string {
        $ctaBlock = '';
        if ($ctaUrl && $ctaLabel) {
            $ctaBlock = '<p style="margin:24px 0 8px;"><a href="' . htmlspecialchars($ctaUrl, ENT_QUOTES, 'UTF-8') . '" '
                . 'style="display:inline-block;background:#cc3a70;color:#ffffff;text-decoration:none;font-weight:800;padding:12px 22px;border-radius:999px;">'
                . htmlspecialchars($ctaLabel, ENT_QUOTES, 'UTF-8') . '</a></p>';
        }

        return '<div style="font-family:Nunito,Arial,sans-serif;background:#fff7fa;padding:24px;">'
            . '<div style="max-width:560px;margin:0 auto;background:#ffffff;border-radius:20px;overflow:hidden;border:1px solid #ffcfdf;">'
            . '<div style="background:#cc3a70;color:#ffffff;padding:22px 24px;">'
            . '<div style="font-size:12px;color:#ffe6ee;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;">' . htmlspecialchars($namaToko, ENT_QUOTES, 'UTF-8') . '</div>'
            . '<h2 style="margin:6px 0 0;font-size:20px;color:#ffffff;">' . htmlspecialchars($headline, ENT_QUOTES, 'UTF-8') . '</h2>'
            . '</div>'
            . '<div style="padding:24px;color:#503c55;font-size:14px;line-height:1.65;">'
            . '<p style="margin-top:0;">Halo <strong>' . htmlspecialchars($recipientName, ENT_QUOTES, 'UTF-8') . '</strong>,</p>'
            . $messageHtml
            . $ctaBlock
            . '<hr style="border:none;border-top:1px solid #ffe6ee;margin:24px 0 14px;">'
            . '<p style="margin:0;font-size:12px;color:#86698c;">Pesan otomatis resmi dari ' . htmlspecialchars($namaToko, ENT_QUOTES, 'UTF-8') . '.</p>'
            . '</div></div></div>';
    }
}

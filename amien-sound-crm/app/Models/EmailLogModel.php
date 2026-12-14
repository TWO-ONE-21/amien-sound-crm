<?php

namespace App\Models;

use CodeIgniter\Model;

class EmailLogModel extends Model
{
    public const TYPES = [
        'birthday'         => 'Ucapan Ulang Tahun',
        'winback_30d'      => 'Promo Kangen (>=30 Hari)',
        'payment_reminder' => 'Pengingat Pembayaran Pesanan',
        'complaint_alert'  => 'Notifikasi Tiket Komplain',
        'manual_broadcast' => 'Pesan / Promo Manual',
    ];

    protected $table          = 'email_logs';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = false;
    protected $allowedFields  = [
        'member_id',
        'automation_type',
        'recipient_email',
        'recipient_name',
        'subject',
        'body_preview',
        'body_html',
        'delivery_mode',
        'status',
        'error_message',
        'triggered_by',
        'sent_at',
        'created_at',
    ];

    public function getRecent(int $limit = 80, ?string $type = null): array
    {
        $builder = $this->db->table($this->table . ' e')
            ->select('e.*, m.nama AS member_nama, u.nama AS staff_nama')
            ->join('members m', 'm.id = e.member_id', 'left')
            ->join('users u', 'u.id = e.triggered_by', 'left');

        if ($type !== null && $type !== '') {
            $builder->where('e.automation_type', $type);
        }

        return $builder->orderBy('e.id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }
}

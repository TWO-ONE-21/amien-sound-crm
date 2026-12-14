<?php

namespace App\Models;

use CodeIgniter\Model;

class OmnichannelMessageModel extends Model
{
    protected $table         = 'omnichannel_messages';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'member_id', 'session_key', 'channel', 'sender_name', 'sender_email',
        'sender_phone', 'sender_handle', 'subject', 'message', 'status',
        'reply_text', 'replied_by', 'replied_at', 'converted_complaint_id',
        'created_at', 'updated_at',
    ];

    public const CHANNELS = [
        'live_chat'    => ['label' => 'Live Chat Web', 'icon' => 'bi-chat-dots-fill', 'badge' => 'bg-momo-100 text-momo-700'],
        'contact_form' => ['label' => 'Form Kontak Web', 'icon' => 'bi-envelope-paper-fill', 'badge' => 'bg-sky-100 text-sky-700'],
        'whatsapp'     => ['label' => 'WhatsApp', 'icon' => 'bi-whatsapp', 'badge' => 'bg-emerald-100 text-emerald-700'],
        'instagram'    => ['label' => 'Instagram DM', 'icon' => 'bi-instagram', 'badge' => 'bg-pink-100 text-pink-700'],
        'email'        => ['label' => 'Email Masuk', 'icon' => 'bi-envelope-fill', 'badge' => 'bg-amber-100 text-amber-800'],
    ];

    public const STATUSES = [
        'baru'           => ['label' => 'Pesan Baru', 'badge' => 'bg-rose-100 text-rose-700'],
        'dibaca'         => ['label' => 'Sudah Dibaca', 'badge' => 'bg-sky-100 text-sky-700'],
        'dibalas'        => ['label' => 'Sudah Dibalas', 'badge' => 'bg-emerald-100 text-emerald-700'],
        'tiket_komplain' => ['label' => 'Jadi Tiket Komplain', 'badge' => 'bg-amber-100 text-amber-800'],
    ];

    public function getFilteredList(array $filters = [], int $limit = 120): array
    {
        $builder = $this->db->table('omnichannel_messages o')
            ->select('o.*, m.nama AS member_nama, m.email AS member_email, m.kategori_pelanggan, u.nama AS replier_name, c.nomor_tiket')
            ->join('members m', 'm.id = o.member_id', 'left')
            ->join('users u', 'u.id = o.replied_by', 'left')
            ->join('complaints c', 'c.id = o.converted_complaint_id', 'left');

        if (! empty($filters['channel'])) {
            $builder->where('o.channel', (string) $filters['channel']);
        }
        if (! empty($filters['status'])) {
            $builder->where('o.status', (string) $filters['status']);
        }
        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $builder->groupStart()
                ->like('o.sender_name', $q)
                ->orLike('o.sender_email', $q)
                ->orLike('o.sender_phone', $q)
                ->orLike('o.sender_handle', $q)
                ->orLike('o.subject', $q)
                ->orLike('o.message', $q)
                ->groupEnd();
        }

        return $builder->orderBy('o.id', 'DESC')->limit($limit)->get()->getResultArray();
    }

    public function getLiveChatThread(?int $memberId, string $sessionKey, int $limit = 30): array
    {
        $builder = $this->where('channel', 'live_chat');
        if ($memberId) {
            $builder->groupStart()
                ->where('member_id', $memberId)
                ->orWhere('session_key', $sessionKey)
                ->groupEnd();
        } else {
            $builder->where('session_key', $sessionKey);
        }

        return $builder->orderBy('id', 'ASC')->findAll($limit);
    }
}

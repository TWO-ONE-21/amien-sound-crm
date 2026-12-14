<?php

namespace App\Models;

use CodeIgniter\Model;

class InteractionModel extends Model
{
    public const CHANNELS = [
        'whatsapp'  => 'WhatsApp',
        'instagram' => 'Instagram',
        'email'     => 'Email',
        'web'       => 'Website / Live Chat',
        'telepon'   => 'Telepon',
        'toko'      => 'Langsung di Toko',
    ];

    public const TYPES = [
        'chat'       => 'Chat / Konsultasi Alat Pancing',
        'komplain'   => 'Komplain / Keluhan',
        'janji'      => 'Janji / Pesan Khusus',
        'follow_up'  => 'Follow-Up Penjualan',
        'penawaran'  => 'Penawaran Paket / Essen',
        'pembayaran' => 'Konfirmasi Pembayaran',
    ];

    public const FOLLOW_UP_STATUSES = [
        'perlu_tindak_lanjut' => 'Perlu Tindak Lanjut',
        'dalam_proses'        => 'Dalam Proses',
        'selesai'             => 'Selesai',
    ];

    protected $table          = 'customer_interactions';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $allowedFields  = [
        'member_id',
        'staff_id',
        'channel',
        'interaction_type',
        'ringkasan',
        'hasil_komitmen',
        'follow_up_at',
        'status_tindak_lanjut',
    ];

    public function getForMember(int $memberId, int $limit = 60): array
    {
        return $this->db->table($this->table . ' ci')
            ->select('ci.*, u.nama AS staff_nama, u.role AS staff_role')
            ->join('users u', 'u.id = ci.staff_id', 'left')
            ->where('ci.member_id', $memberId)
            ->orderBy('ci.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function getFilteredList(array $filters = [], int $limit = 120): array
    {
        $builder = $this->db->table($this->table . ' ci')
            ->select('ci.*, m.nama AS member_nama, m.username AS member_username, m.no_hp AS member_hp, m.kategori_pelanggan, m.pipeline_stage, u.nama AS staff_nama')
            ->join('members m', 'm.id = ci.member_id', 'inner')
            ->join('users u', 'u.id = ci.staff_id', 'left');

        if (! empty($filters['channel'])) {
            $builder->where('ci.channel', $filters['channel']);
        }
        if (! empty($filters['interaction_type'])) {
            $builder->where('ci.interaction_type', $filters['interaction_type']);
        }
        if (! empty($filters['status'])) {
            $builder->where('ci.status_tindak_lanjut', $filters['status']);
        }
        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $builder->groupStart()
                ->like('m.nama', $q)
                ->orLike('m.no_hp', $q)
                ->orLike('ci.ringkasan', $q)
                ->orLike('ci.hasil_komitmen', $q)
                ->groupEnd();
        }

        return $builder->orderBy('ci.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }
}

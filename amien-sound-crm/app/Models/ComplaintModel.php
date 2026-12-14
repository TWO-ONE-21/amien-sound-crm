<?php

namespace App\Models;

use CodeIgniter\Model;

class ComplaintModel extends Model
{
    public const STATUSES = [
        'terbuka'  => 'Terbuka',
        'diproses' => 'Diproses',
        'selesai'  => 'Selesai',
    ];

    public const PRIORITIES = [
        'normal'   => 'Normal',
        'tinggi'   => 'Tinggi',
        'mendesak' => 'Mendesak',
    ];

    public const CHANNELS = [
        'portal'    => 'Portal Member',
        'whatsapp'  => 'WhatsApp',
        'instagram' => 'Instagram',
        'email'     => 'Email',
        'live_chat' => 'Live Chat',
        'toko'      => 'Langsung di Toko',
    ];

    protected $table          = 'complaints';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $allowedFields  = [
        'nomor_tiket',
        'member_id',
        'pesanan_id',
        'assigned_to',
        'merged_into_id',
        'channel',
        'pelapor_nama',
        'pelapor_email',
        'pelapor_hp',
        'pelapor_sosmed',
        'kategori_masalah',
        'judul',
        'deskripsi',
        'prioritas',
        'status',
        'resolved_at',
    ];

    public function generateTicketNumber(): string
    {
        $prefix = 'KMP-' . date('Ymd') . '-';
        $count  = (int) $this->like('nomor_tiket', $prefix, 'after')->countAllResults() + 1;

        return $prefix . str_pad((string) $count, 3, '0', STR_PAD_LEFT);
    }

    public function getFilteredList(array $filters = [], int $limit = 120): array
    {
        $builder = $this->db->table($this->table . ' c')
            ->select('c.*, m.nama AS member_nama, m.username AS member_username, m.kategori_pelanggan, m.no_hp AS member_hp, p.kode_invoice, u.nama AS staff_nama')
            ->join('members m', 'm.id = c.member_id', 'left')
            ->join('pesanan p', 'p.id = c.pesanan_id', 'left')
            ->join('users u', 'u.id = c.assigned_to', 'left');

        if (! empty($filters['status'])) {
            $builder->where('c.status', $filters['status']);
        }
        if (! empty($filters['channel'])) {
            $builder->where('c.channel', $filters['channel']);
        }
        if (! empty($filters['q'])) {
            $q = trim((string) $filters['q']);
            $builder->groupStart()
                ->like('c.nomor_tiket', $q)
                ->orLike('c.judul', $q)
                ->orLike('c.pelapor_nama', $q)
                ->orLike('c.pelapor_hp', $q)
                ->orLike('m.nama', $q)
                ->orLike('p.kode_invoice', $q)
                ->groupEnd();
        }

        return $builder->orderBy('c.updated_at', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function getForMember(int $memberId, int $limit = 50): array
    {
        return $this->db->table($this->table . ' c')
            ->select('c.*, p.kode_invoice, u.nama AS staff_nama')
            ->join('pesanan p', 'p.id = c.pesanan_id', 'left')
            ->join('users u', 'u.id = c.assigned_to', 'left')
            ->where('c.member_id', $memberId)
            ->orderBy('c.updated_at', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function getWithDetail(int $id): ?array
    {
        $row = $this->db->table($this->table . ' c')
            ->select('c.*, m.nama AS member_nama, m.username AS member_username, m.email AS member_email, m.no_hp AS member_hp, m.kategori_pelanggan, p.kode_invoice, p.total AS order_total, p.status AS order_status, u.nama AS staff_nama')
            ->join('members m', 'm.id = c.member_id', 'left')
            ->join('pesanan p', 'p.id = c.pesanan_id', 'left')
            ->join('users u', 'u.id = c.assigned_to', 'left')
            ->where('c.id', $id)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }
}

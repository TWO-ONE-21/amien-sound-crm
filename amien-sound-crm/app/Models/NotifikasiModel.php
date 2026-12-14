<?php

namespace App\Models;

use CodeIgniter\Model;

class NotifikasiModel extends Model
{
    protected $table         = 'notifikasi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'recipient_role', 'recipient_id', 'judul', 'pesan',
        'link_url', 'tipe', 'is_read', 'created_at',
    ];

    public function pushUntukRole(string $role, string $judul, string $pesan, string $linkUrl = '', string $tipe = 'info'): int
    {
        $this->insert([
            'recipient_role' => $role,
            'recipient_id'   => null,
            'judul'          => mb_substr($judul, 0, 140),
            'pesan'          => mb_substr($pesan, 0, 255),
            'link_url'       => mb_substr($linkUrl, 0, 255),
            'tipe'           => $tipe,
            'is_read'        => 0,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);

        return (int) $this->getInsertID();
    }

    public function pushUntukStaff(
        string $judul,
        string $pesan,
        string $adminLink = '',
        string $ownerLink = '',
        string $tipe = 'info',
        ?string $csLink = null
    ): void {
        $this->pushUntukRole('admin', $judul, $pesan, $adminLink, $tipe);
        $this->pushUntukRole('owner', $judul, $pesan, $ownerLink, $tipe);
        if ($csLink !== null) {
            $this->pushUntukRole('cs', $judul, $pesan, $csLink, $tipe);
        }
    }

    public function pushUntukMember(int $memberId, string $judul, string $pesan, string $linkUrl = '', string $tipe = 'info'): int
    {
        $this->insert([
            'recipient_role' => 'member',
            'recipient_id'   => $memberId,
            'judul'          => mb_substr($judul, 0, 140),
            'pesan'          => mb_substr($pesan, 0, 255),
            'link_url'       => mb_substr($linkUrl, 0, 255),
            'tipe'           => $tipe,
            'is_read'        => 0,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);

        return (int) $this->getInsertID();
    }

    public function pushStokMenipis(array $produk): void
    {
        $stok    = (int) ($produk['stok'] ?? 0);
        $minStok = (int) ($produk['min_stok'] ?? 5);
        if ($stok > $minStok) {
            return;
        }

        $judul = 'Stok Menipis: ' . ($produk['nmproduk'] ?? 'Produk');
        $pesan = ($produk['nmproduk'] ?? 'Produk') . ' tersisa ' . $stok . ' pcs (batas minimum ' . $minStok . '). Segera lakukan restock.';

        $this->pushUntukRole('admin', $judul, $pesan, 'admin/produk', 'warning');
        $this->pushUntukRole('owner', $judul, $pesan, 'owner/produk', 'warning');
    }

    private function applyFilter($builder, string $role, ?int $recipientId)
    {
        if ($role === 'member') {
            return $builder->where('recipient_role', 'member')->where('recipient_id', (int) $recipientId);
        }

        return $builder->where('recipient_role', $role)
            ->groupStart()
                ->where('recipient_id IS NULL', null, false)
                ->orWhere('recipient_id', (int) $recipientId)
            ->groupEnd();
    }

    public function getUntukPenerima(string $role, ?int $recipientId, int $limit = 15): array
    {
        $builder = $this->db->table($this->table);
        $this->applyFilter($builder, $role, $recipientId);

        return $builder->orderBy('id', 'DESC')->limit($limit)->get()->getResultArray();
    }

    public function countBelumDibaca(string $role, ?int $recipientId): int
    {
        $builder = $this->db->table($this->table);
        $this->applyFilter($builder, $role, $recipientId);

        return (int) $builder->where('is_read', 0)->countAllResults();
    }

    public function tandaiDibaca(int $id, string $role, ?int $recipientId): bool
    {
        $builder = $this->db->table($this->table)->where('id', $id);
        $this->applyFilter($builder, $role, $recipientId);

        return (bool) $builder->update(['is_read' => 1]);
    }

    public function tandaiSemuaDibaca(string $role, ?int $recipientId): bool
    {
        $builder = $this->db->table($this->table)->where('is_read', 0);
        $this->applyFilter($builder, $role, $recipientId);

        return (bool) $builder->update(['is_read' => 1]);
    }
}

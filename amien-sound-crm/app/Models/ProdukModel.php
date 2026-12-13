<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table         = 'produk';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'kdproduk', 'nmproduk', 'kategori', 'spesifikasi', 'rekomendasi_label',
        'ukuran', 'warna', 'harga', 'stok', 'min_stok', 'deskripsi', 'gambar', 'aktif',
    ];

    public function getKatalog(?string $kategori = null, ?string $rekomendasi = null, ?string $keyword = null, bool $hanyaAktif = true): array
    {
        $builder = $this->builder();
        if ($hanyaAktif) {
            $builder->where('aktif', 'Y');
        }
        if ($kategori && $kategori !== 'all') {
            $builder->where('kategori', $kategori);
        }
        if ($rekomendasi && $rekomendasi !== 'all') {
            $builder->where('rekomendasi_label', $rekomendasi);
        }
        if ($keyword && trim($keyword) !== '') {
            $q = trim($keyword);
            $builder->groupStart()
                ->like('nmproduk', $q)
                ->orLike('kdproduk', $q)
                ->orLike('spesifikasi', $q)
                ->orLike('rekomendasi_label', $q)
                ->orLike('deskripsi', $q)
                ->groupEnd();
        }

        return $builder->orderBy('id', 'DESC')->get()->getResultArray();
    }

    public function getStokMenipis(int $limit = 10): array
    {
        return $this->builder()
            ->where('aktif', 'Y')
            ->where('stok <= min_stok', null, false)
            ->orderBy('stok', 'ASC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function countStokMenipis(): int
    {
        return (int) $this->builder()
            ->where('aktif', 'Y')
            ->where('stok <= min_stok', null, false)
            ->countAllResults();
    }

    public function adjustStok(int $produkId, int $delta): ?array
    {
        if ($delta >= 0) {
            $this->db->table('produk')
                ->set('stok', 'stok + ' . $delta, false)
                ->where('id', $produkId)
                ->update();
        } else {
            $abs = abs($delta);
            $this->db->table('produk')
                ->set('stok', 'GREATEST(0, stok - ' . $abs . ')', false)
                ->where('id', $produkId)
                ->update();
        }

        return $this->find($produkId) ?: null;
    }

    public function getTerbaru(int $limit = 8): array
    {
        return $this->where('aktif', 'Y')->orderBy($this->primaryKey, 'DESC')->findAll($limit);
    }
}

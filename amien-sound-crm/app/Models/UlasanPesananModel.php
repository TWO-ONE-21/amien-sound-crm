<?php

namespace App\Models;

use CodeIgniter\Model;

class UlasanPesananModel extends Model
{
    protected $table         = 'ulasan_pesanan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'pesanan_id', 'member_id', 'rating', 'ulasan',
        'balasan_admin', 'dibalas_oleh', 'role_pembalas', 'replied_at', 'created_at',
    ];

    public function findByPesananId(int $pesananId): ?array
    {
        return $this->db->table('ulasan_pesanan u')
            ->select('u.*, s.nama AS nama_pembalas')
            ->join('users s', 's.id = u.dibalas_oleh', 'left')
            ->where('u.pesanan_id', $pesananId)
            ->get()
            ->getRowArray() ?: null;
    }

    /**
     * @return array{avg_rating: float, total_ulasan: int, breakdown: array<int, int>}
     */
    public function getRingkasanToko(): array
    {
        $row = $this->db->table($this->table)
            ->select('COUNT(*) AS total_ulasan, COALESCE(AVG(rating), 0) AS avg_rating')
            ->get()
            ->getRowArray();

        $breakdown = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        $stars     = $this->db->table($this->table)
            ->select('rating, COUNT(*) AS cnt')
            ->groupBy('rating')
            ->get()
            ->getResultArray();
        foreach ($stars as $s) {
            $k = (int) $s['rating'];
            if (isset($breakdown[$k])) {
                $breakdown[$k] = (int) $s['cnt'];
            }
        }

        return [
            'avg_rating'   => round((float) ($row['avg_rating'] ?? 0), 1),
            'total_ulasan' => (int) ($row['total_ulasan'] ?? 0),
            'breakdown'    => $breakdown,
        ];
    }

    /**
     * @return array<int, array{avg_rating: float, review_count: int}>
     */
    public function getRatingPerProduk(): array
    {
        $rows = $this->db->table('ulasan_pesanan u')
            ->select('pi.produk_id, AVG(u.rating) AS avg_rating, COUNT(DISTINCT u.pesanan_id) AS review_count')
            ->join('pesanan_item pi', 'pi.pesanan_id = u.pesanan_id', 'inner')
            ->groupBy('pi.produk_id')
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $r) {
            $map[(int) $r['produk_id']] = [
                'avg_rating'   => round((float) $r['avg_rating'], 1),
                'review_count' => (int) $r['review_count'],
            ];
        }
        return $map;
    }

    public function getUlasanUntukProduk(int $produkId, int $limit = 15): array
    {
        return $this->db->table('ulasan_pesanan u')
            ->select('u.*, m.nama AS nama_member, p.kode_invoice, s.nama AS nama_pembalas')
            ->join('pesanan_item pi', 'pi.pesanan_id = u.pesanan_id', 'inner')
            ->join('pesanan p', 'p.id = u.pesanan_id', 'left')
            ->join('members m', 'm.id = u.member_id', 'left')
            ->join('users s', 's.id = u.dibalas_oleh', 'left')
            ->where('pi.produk_id', $produkId)
            ->groupBy('u.id')
            ->orderBy('u.created_at', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function getDaftarUlasan(?int $bintang = null, bool $belumDibalas = false, int $limit = 100): array
    {
        $builder = $this->db->table('ulasan_pesanan u')
            ->select('u.*, p.kode_invoice, p.total, m.nama AS nama_member, m.username, s.nama AS nama_pembalas')
            ->join('pesanan p', 'p.id = u.pesanan_id', 'left')
            ->join('members m', 'm.id = u.member_id', 'left')
            ->join('users s', 's.id = u.dibalas_oleh', 'left');

        if ($bintang !== null && $bintang >= 1 && $bintang <= 5) {
            $builder->where('u.rating', $bintang);
        }
        if ($belumDibalas) {
            $builder->groupStart()
                ->where('u.balasan_admin IS NULL', null, false)
                ->orWhere('u.balasan_admin', '')
                ->groupEnd();
        }

        $reviews = $builder->orderBy('u.created_at', 'DESC')->limit($limit)->get()->getResultArray();
        if (empty($reviews)) {
            return [];
        }

        $pesananIds = array_unique(array_filter(array_map(static fn ($r) => (int) ($r['pesanan_id'] ?? 0), $reviews)));
        $itemsMap   = [];
        if (! empty($pesananIds)) {
            $items = $this->db->table('pesanan_item')
                ->whereIn('pesanan_id', $pesananIds)
                ->get()
                ->getResultArray();
            foreach ($items as $it) {
                $pid              = (int) $it['pesanan_id'];
                $itemsMap[$pid][] = (int) $it['qty'] . 'x ' . ($it['nmproduk'] ?? 'Produk');
            }
        }

        foreach ($reviews as &$rev) {
            $pid                  = (int) ($rev['pesanan_id'] ?? 0);
            $rev['ringkas_item'] = implode(', ', $itemsMap[$pid] ?? []);
        }
        unset($rev);

        return $reviews;
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function simpanBalasanDanNotif(int $ulasanId, int $staffId, string $staffRole, string $teks): array
    {
        $clean = trim($teks);
        if ($clean === '') {
            return ['ok' => false, 'message' => 'Teks balasan ulasan tidak boleh kosong.'];
        }

        $row = $this->find($ulasanId);
        if (! $row) {
            return ['ok' => false, 'message' => 'Data ulasan tidak ditemukan.'];
        }

        $this->update($ulasanId, [
            'balasan_admin' => $clean,
            'dibalas_oleh'  => $staffId,
            'role_pembalas' => $staffRole,
            'replied_at'    => date('Y-m-d H:i:s'),
        ]);

        $pesanan = $this->db->table('pesanan')->where('id', (int) $row['pesanan_id'])->get()->getRowArray();
        $inv     = $pesanan['kode_invoice'] ?? ('#' . $row['pesanan_id']);
        if (! empty($row['member_id'])) {
            (new NotifikasiModel())->pushUntukMember(
                (int) $row['member_id'],
                'Balasan Ulasan ' . $inv,
                ucfirst($staffRole) . ' membalas ulasan Anda: "' . mb_strimwidth($clean, 0, 80, '...') . '"',
                'pesanan/' . $row['pesanan_id'] . '#ulasan',
                'info'
            );
        }

        return ['ok' => true, 'message' => 'Balasan ulasan berhasil dikirim ke pelanggan.'];
    }
}

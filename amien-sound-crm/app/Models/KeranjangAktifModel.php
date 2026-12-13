<?php

namespace App\Models;

use CodeIgniter\Model;

class KeranjangAktifModel extends Model
{
    protected $table         = 'keranjang_aktif';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['member_id', 'cart_json', 'jumlah_item', 'subtotal', 'updated_at'];

    public function sinkronMember(int $memberId, array $items): void
    {
        if ($memberId <= 0) {
            return;
        }
        if (empty($items)) {
            $this->kosongkanMember($memberId);
            return;
        }

        $jumlahItem = 0;
        $subtotal   = 0;
        $ringkas    = [];
        foreach ($items as $item) {
            $qty = max(0, (int) ($item['qty'] ?? 0));
            if ($qty < 1) {
                continue;
            }
            $harga       = (int) ($item['harga'] ?? 0);
            $jumlah      = $qty * $harga;
            $jumlahItem += $qty;
            $subtotal   += $jumlah;
            $ringkas[]   = [
                'id'       => (int) ($item['id'] ?? 0),
                'nmproduk' => (string) ($item['nmproduk'] ?? ''),
                'harga'    => $harga,
                'qty'      => $qty,
                'jumlah'   => $jumlah,
                'gambar'   => (string) ($item['gambar'] ?? 'noimage.jpg'),
            ];
        }

        if ($jumlahItem <= 0) {
            $this->kosongkanMember($memberId);
            return;
        }

        $payload = [
            'member_id'   => $memberId,
            'cart_json'   => json_encode($ringkas, JSON_UNESCAPED_UNICODE),
            'jumlah_item' => $jumlahItem,
            'subtotal'    => $subtotal,
            'updated_at'  => date('Y-m-d H:i:s'),
        ];

        $existing = $this->where('member_id', $memberId)->first();
        if ($existing) {
            $this->update((int) $existing['id'], $payload);
        } else {
            $this->insert($payload);
        }
    }

    public function kosongkanMember(int $memberId): void
    {
        if ($memberId > 0) {
            $this->where('member_id', $memberId)->delete();
        }
    }

    /**
     * Kembalikan format session keranjang [produk_id => qty] dari DB untuk dipulihkan saat login.
     *
     * @return array<int, int>
     */
    public function ambilSessionMap(int $memberId): array
    {
        $row = $this->where('member_id', $memberId)->first();
        if (! $row || empty($row['cart_json'])) {
            return [];
        }
        $decoded = json_decode((string) $row['cart_json'], true);
        if (! is_array($decoded)) {
            return [];
        }
        $map = [];
        foreach ($decoded as $it) {
            $pid = (int) ($it['id'] ?? 0);
            $qty = (int) ($it['qty'] ?? 0);
            if ($pid > 0 && $qty > 0) {
                $map[$pid] = $qty;
            }
        }
        return $map;
    }

    public function countAktif(): int
    {
        return (int) $this->where('jumlah_item >', 0)->countAllResults();
    }

    public function getDaftarDenganMember(): array
    {
        $rows = $this->db->table('keranjang_aktif ka')
            ->select('ka.*, m.nama AS nama_member, m.username, m.email, m.no_hp, m.alamat')
            ->join('members m', 'm.id = ka.member_id', 'left')
            ->where('ka.jumlah_item >', 0)
            ->orderBy('ka.updated_at', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($rows as &$r) {
            $decoded    = json_decode((string) ($r['cart_json'] ?? '[]'), true);
            $r['items'] = is_array($decoded) ? $decoded : [];
        }
        unset($r);

        return $rows;
    }
}

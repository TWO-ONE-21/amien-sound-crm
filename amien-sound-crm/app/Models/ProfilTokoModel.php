<?php

namespace App\Models;

use CodeIgniter\Model;

class ProfilTokoModel extends Model
{
    protected $table         = 'profil_toko';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'nama_toko', 'nama_pemilik', 'alamat', 'maps_url', 'jam_buka',
        'no_wa', 'no_wa_2', 'rekening_json', 'qris_image',
        'foto_outlet', 'foto_owner', 'foto_suasana', 'rfm_config_json', 'updated_at',
    ];

    public static function defaultRfmConfig(): array
    {
        return [
            'recency'   => ['s5' => 7, 's4' => 14, 's3' => 30, 's2' => 60],
            'frequency' => ['s5' => 8, 's4' => 5, 's3' => 3, 's2' => 2],
            'monetary'  => ['s5' => 1500000, 's4' => 750000, 's3' => 300000, 's2' => 100000],
        ];
    }

    public static function defaultRekening(): array
    {
        return [
            ['kode' => 'bca', 'bank' => 'Bank BCA', 'nomor' => 'xyz', 'atas_nama' => 'xyz'],
            ['kode' => 'bri', 'bank' => 'Bank BRI', 'nomor' => 'xyz', 'atas_nama' => 'xyz'],
            ['kode' => 'mandiri', 'bank' => 'Bank Mandiri', 'nomor' => 'xyz', 'atas_nama' => 'xyz'],
        ];
    }

    public function getProfil(): array
    {
        $row = $this->first();
        if (! $row) {
            return [
                'id'              => 1,
                'nama_toko'       => 'Toko Pancing Amien Sound',
                'nama_pemilik'    => 'xyz',
                'alamat'          => 'xyz',
                'maps_url'        => 'xyz',
                'jam_buka'        => 'xyz',
                'no_wa'           => 'xyz',
                'no_wa_2'         => 'xyz',
                'rekening_json'   => json_encode(self::defaultRekening(), JSON_UNESCAPED_UNICODE),
                'qris_image'      => 'uploads/toko/qris-statis.svg',
                'foto_outlet'     => 'uploads/toko/doc-outlet.svg',
                'foto_owner'      => 'uploads/toko/doc-owner.svg',
                'foto_suasana'    => 'uploads/toko/doc-suasana.svg',
                'rfm_config_json' => json_encode(self::defaultRfmConfig()),
            ];
        }

        return $row;
    }

    public function getRfmConfig(): array
    {
        $profil  = $this->getProfil();
        $decoded = json_decode((string) ($profil['rfm_config_json'] ?? ''), true);
        if (! is_array($decoded) || empty($decoded['recency']) || empty($decoded['frequency']) || empty($decoded['monetary'])) {
            return self::defaultRfmConfig();
        }
        return $decoded;
    }
}

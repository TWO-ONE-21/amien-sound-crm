<?php

namespace App\Models;

use CodeIgniter\Model;

class ProfilTokoModel extends Model
{
    protected $table         = 'profil_toko';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'nama_toko', 'nama_pemilik', 'nmid', 'alamat', 'maps_url', 'jam_buka',
        'no_wa', 'contact_email', 'contact_instagram', 'rekening_json', 'qris_image',
        'foto_outlet', 'foto_owner', 'foto_suasana', 'rfm_config_json', 'automation_config_json', 'updated_at',
    ];

    public static function defaultAutomationConfig(): array
    {
        return [
            'enabled'                  => true,
            'inactive_days'            => 30,
            'birthday_enabled'         => true,
            'birthday_voucher_code'    => 'STRIKE10',
            'winback_enabled'          => true,
            'winback_voucher_code'     => 'WINBACK15K',
            'payment_reminder_enabled' => true,
            'smtp_enabled'             => false,
            'smtp_host'                => 'smtp.gmail.com',
            'smtp_port'                => 587,
            'smtp_crypto'              => 'tls',
            'smtp_user'                => '',
            'smtp_pass'                => '',
            'from_name'                => 'Toko Pancing Amien Sound',
            'from_email'               => 'halo@amiensound.id',
            'last_daily_run'           => '',
        ];
    }

    public function getAutomationConfig(): array
    {
        $profil  = $this->getProfil();
        $decoded = json_decode((string) ($profil['automation_config_json'] ?? ''), true);
        return array_merge(self::defaultAutomationConfig(), is_array($decoded) ? $decoded : []);
    }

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
            ['kode' => 'bca', 'bank' => 'Bank BCA', 'nomor' => '1840562910', 'atas_nama' => 'Toko Pancing Amien Sound'],
            ['kode' => 'bri', 'bank' => 'Bank BRI', 'nomor' => '012401008452538', 'atas_nama' => 'Toko Pancing Amien Sound'],
            ['kode' => 'mandiri', 'bank' => 'Bank Mandiri', 'nomor' => '1060014829315', 'atas_nama' => 'Toko Pancing Amien Sound'],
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
                'nmid'            => 'xyz',
                'alamat'          => 'Jl. Lintas Sumatera, Bunut, Kec. Kota Kisaran Barat, Kabupaten Asahan, Sumatera Utara 21211',
                'maps_url'        => 'https://maps.app.goo.gl/ctZETzXSsHTGE6kBA?g_st=ac',
                'jam_buka'          => 'Setiap Hari, 07.00 - 22.00 WIB',
                'no_wa'             => '+62 812-6435-474',
                'contact_email'     => 'halo@amiensound.id',
                'contact_instagram' => '@amiensound.pancing',
                'rekening_json'     => json_encode(self::defaultRekening(), JSON_UNESCAPED_UNICODE),
                'qris_image'      => 'uploads/toko/qris.svg',
                'foto_outlet'     => 'uploads/toko/doc-outlet.svg',
                'foto_owner'      => 'uploads/toko/doc-owner.svg',
                'foto_suasana'    => 'uploads/toko/doc-suasana.svg',
                'rfm_config_json' => json_encode(self::defaultRfmConfig()),
            ];
        }

        if (($row['qris_image'] ?? '') === 'uploads/toko/qris-statis.svg') {
            $row['qris_image'] = 'uploads/toko/qris.svg';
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

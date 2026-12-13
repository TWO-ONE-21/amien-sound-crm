<?php

namespace App\Commands;

use App\Database\Seeds\AmienSoundSeeder;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;
use Config\Database;

/**
 * Menjalankan AmienSoundSeeder hanya saat database masih kosong.
 * Aman dijalankan berulang kali di skrip deploy/CI tanpa menimpa data live.
 */
class SeedIfEmpty extends BaseCommand
{
    protected $group       = 'Database';
    protected $name        = 'app:seed-awal';
    protected $description = 'Mengisi data awal AmienSoundSeeder hanya jika database masih kosong.';
    protected $usage       = 'app:seed-awal';

    public function run(array $params)
    {
        $db = Database::connect();

        foreach (['users', 'profil_toko', 'produk', 'members', 'pesanan'] as $tbl) {
            if ($db->tableExists($tbl) && $db->table($tbl)->countAllResults() > 0) {
                CLI::write("Database sudah berisi data (tabel '{$tbl}' tidak kosong). Seeder awal dilewati.", 'yellow');
                return;
            }
        }

        $seeder = new Seeder(new Database());
        $seeder->call(AmienSoundSeeder::class);
        CLI::write('Seeder awal AmienSoundSeeder berhasil dijalankan.', 'green');
    }
}

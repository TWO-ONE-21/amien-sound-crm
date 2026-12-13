<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateQrisImagePath extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('profil_toko') && $this->db->fieldExists('qris_image', 'profil_toko')) {
            $this->db->table('profil_toko')
                ->where('qris_image', 'uploads/toko/qris-statis.svg')
                ->update(['qris_image' => 'uploads/toko/qris.svg']);
        }
    }

    public function down()
    {
        // Tidak perlu mengembalikan ke nama file lama.
    }
}

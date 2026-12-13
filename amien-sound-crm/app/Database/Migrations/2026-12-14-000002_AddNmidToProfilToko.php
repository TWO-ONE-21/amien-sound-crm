<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNmidToProfilToko extends Migration
{
    public function up()
    {
        $this->db->resetDataCache();

        if ($this->db->tableExists('profil_toko') && ! $this->db->fieldExists('nmid', 'profil_toko')) {
            $this->forge->addColumn('profil_toko', [
                'nmid' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 40,
                    'default'    => 'xyz',
                    'after'      => 'nama_pemilik',
                ],
            ]);
        }
    }

    public function down()
    {
        $this->db->resetDataCache();

        if ($this->db->tableExists('profil_toko') && $this->db->fieldExists('nmid', 'profil_toko')) {
            $this->forge->dropColumn('profil_toko', 'nmid');
        }
    }
}

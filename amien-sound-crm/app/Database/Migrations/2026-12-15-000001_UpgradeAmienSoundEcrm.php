<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpgradeAmienSoundEcrm extends Migration
{
    public function up()
    {
        $this->db->resetDataCache();

        // 1. Perluas users (tambah role cs & last_login_at)
        $this->forge->modifyColumn('users', [
            'role' => [
                'type'       => 'ENUM',
                'constraint' => ['owner', 'admin', 'cs'],
                'default'    => 'admin',
            ],
        ]);
        $this->forge->addColumn('users', [
            'last_login_at' => [
                'type'  => 'DATETIME',
                'null'  => true,
                'after' => 'aktif',
            ],
        ]);

        // 2. Perluas members (tanggal lahir, kategori Baru/Loyal/VIP, Sales Pipeline)
        $this->forge->addColumn('members', [
            'tanggal_lahir' => [
                'type'  => 'DATE',
                'null'  => true,
                'after' => 'alamat',
            ],
            'kategori_pelanggan' => [
                'type'       => 'ENUM',
                'constraint' => ['Baru', 'Loyal', 'VIP'],
                'default'    => 'Baru',
                'after'      => 'poin',
            ],
            'pipeline_stage' => [
                'type'       => 'ENUM',
                'constraint' => ['prospek', 'negosiasi', 'deal', 'loyal'],
                'default'    => 'prospek',
                'after'      => 'kategori_pelanggan',
            ],
            'pipeline_notes' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'pipeline_stage',
            ],
        ]);

        // 3. Perluas profil_toko (kontak email/IG & konfigurasi otomatisasi)
        $this->forge->addColumn('profil_toko', [
            'contact_email' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
                'after'      => 'no_wa',
            ],
            'contact_instagram' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'contact_email',
            ],
            'automation_config_json' => [
                'type'  => 'LONGTEXT',
                'null'  => true,
                'after' => 'rfm_config_json',
            ],
        ]);

        // 4. Tabel customer_interactions
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'member_id'            => ['type' => 'INT', 'unsigned' => true],
            'staff_id'             => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'channel'              => ['type' => 'ENUM', 'constraint' => ['web', 'whatsapp', 'instagram', 'email', 'telepon', 'toko'], 'default' => 'toko'],
            'interaction_type'     => ['type' => 'ENUM', 'constraint' => ['chat', 'komplain', 'janji', 'follow_up', 'penawaran', 'pembayaran'], 'default' => 'chat'],
            'ringkasan'            => ['type' => 'TEXT'],
            'hasil_komitmen'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'follow_up_at'         => ['type' => 'DATETIME', 'null' => true],
            'status_tindak_lanjut' => ['type' => 'ENUM', 'constraint' => ['perlu_tindak_lanjut', 'dalam_proses', 'selesai'], 'default' => 'perlu_tindak_lanjut'],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
            'updated_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['member_id', 'created_at']);
        $this->forge->addForeignKey('member_id', 'members', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('staff_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('customer_interactions', true);

        // 5. Tabel complaints
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nomor_tiket'      => ['type' => 'VARCHAR', 'constraint' => 40, 'unique' => true],
            'member_id'        => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'pesanan_id'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'assigned_to'      => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'merged_into_id'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'channel'          => ['type' => 'ENUM', 'constraint' => ['portal', 'whatsapp', 'instagram', 'email', 'live_chat', 'toko'], 'default' => 'portal'],
            'pelapor_nama'     => ['type' => 'VARCHAR', 'constraint' => 120, 'default' => 'Pelanggan'],
            'pelapor_email'    => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'pelapor_hp'       => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'pelapor_sosmed'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'kategori_masalah' => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'Produk & Perlengkapan'],
            'judul'            => ['type' => 'VARCHAR', 'constraint' => 180],
            'deskripsi'        => ['type' => 'TEXT'],
            'prioritas'        => ['type' => 'ENUM', 'constraint' => ['normal', 'tinggi', 'mendesak'], 'default' => 'normal'],
            'status'           => ['type' => 'ENUM', 'constraint' => ['terbuka', 'diproses', 'selesai'], 'default' => 'terbuka'],
            'resolved_at'      => ['type' => 'DATETIME', 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['member_id', 'status']);
        $this->forge->addForeignKey('member_id', 'members', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('pesanan_id', 'pesanan', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('assigned_to', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('complaints', true);

        // 6. Tabel complaint_replies
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'complaint_id' => ['type' => 'INT', 'unsigned' => true],
            'sender_type'  => ['type' => 'ENUM', 'constraint' => ['member', 'staff'], 'default' => 'member'],
            'sender_id'    => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'sender_name'  => ['type' => 'VARCHAR', 'constraint' => 120, 'default' => 'Pelanggan'],
            'pesan'        => ['type' => 'TEXT'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('complaint_id');
        $this->forge->addForeignKey('complaint_id', 'complaints', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('complaint_replies', true);

        // 7. Tabel omnichannel_messages
        $this->forge->addField([
            'id'                     => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'member_id'              => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'session_key'            => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'channel'                => ['type' => 'ENUM', 'constraint' => ['live_chat', 'contact_form', 'whatsapp', 'instagram', 'email'], 'default' => 'contact_form'],
            'sender_name'            => ['type' => 'VARCHAR', 'constraint' => 120],
            'sender_email'           => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'sender_phone'           => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'sender_handle'          => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'subject'                => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            'message'                => ['type' => 'TEXT'],
            'status'                 => ['type' => 'ENUM', 'constraint' => ['baru', 'dibaca', 'dibalas', 'tiket_komplain'], 'default' => 'baru'],
            'reply_text'             => ['type' => 'TEXT', 'null' => true],
            'replied_by'             => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'replied_at'             => ['type' => 'DATETIME', 'null' => true],
            'converted_complaint_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at'             => ['type' => 'DATETIME', 'null' => true],
            'updated_at'             => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['channel', 'status']);
        $this->forge->addKey('session_key');
        $this->forge->addForeignKey('member_id', 'members', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('replied_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('converted_complaint_id', 'complaints', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('omnichannel_messages', true);

        // 8. Tabel email_logs
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'member_id'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'automation_type' => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'manual_broadcast'],
            'recipient_email' => ['type' => 'VARCHAR', 'constraint' => 150],
            'recipient_name'  => ['type' => 'VARCHAR', 'constraint' => 120, 'default' => 'Pelanggan'],
            'subject'         => ['type' => 'VARCHAR', 'constraint' => 180],
            'body_preview'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'body_html'       => ['type' => 'LONGTEXT'],
            'delivery_mode'   => ['type' => 'ENUM', 'constraint' => ['smtp', 'outbox_preview', 'outbox_only'], 'default' => 'outbox_preview'],
            'status'          => ['type' => 'ENUM', 'constraint' => ['sent', 'logged', 'failed'], 'default' => 'logged'],
            'error_message'   => ['type' => 'TEXT', 'null' => true],
            'triggered_by'    => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'sent_at'         => ['type' => 'DATETIME', 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['automation_type', 'created_at']);
        $this->forge->addForeignKey('member_id', 'members', 'id', 'SET NULL', 'CASCADE');
        $this->forge->addForeignKey('triggered_by', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('email_logs', true);

        // 9. Tabel activity_logs
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'actor_type'   => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'system'],
            'actor_id'     => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'actor_name'   => ['type' => 'VARCHAR', 'constraint' => 120, 'default' => 'System'],
            'actor_role'   => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'system'],
            'module'       => ['type' => 'VARCHAR', 'constraint' => 50],
            'action'       => ['type' => 'VARCHAR', 'constraint' => 50],
            'target_table' => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'target_id'    => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'description'  => ['type' => 'VARCHAR', 'constraint' => 255],
            'changes_json' => ['type' => 'TEXT', 'null' => true],
            'ip_address'   => ['type' => 'VARCHAR', 'constraint' => 45, 'default' => '127.0.0.1'],
            'user_agent'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['module', 'created_at']);
        $this->forge->createTable('activity_logs', true);
    }

    public function down()
    {
        $this->db->resetDataCache();

        $this->forge->dropTable('activity_logs', true);
        $this->forge->dropTable('email_logs', true);
        $this->forge->dropTable('omnichannel_messages', true);
        $this->forge->dropTable('complaint_replies', true);
        $this->forge->dropTable('complaints', true);
        $this->forge->dropTable('customer_interactions', true);

        $this->forge->dropColumn('profil_toko', ['contact_email', 'contact_instagram', 'automation_config_json']);
        $this->forge->dropColumn('members', ['tanggal_lahir', 'kategori_pelanggan', 'pipeline_stage', 'pipeline_notes']);
        $this->forge->dropColumn('users', ['last_login_at']);
        $this->forge->modifyColumn('users', [
            'role' => [
                'type'       => 'ENUM',
                'constraint' => ['owner', 'admin'],
                'default'    => 'admin',
            ],
        ]);
    }
}

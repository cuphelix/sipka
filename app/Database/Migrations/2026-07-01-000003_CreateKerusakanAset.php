<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKerusakanAset extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_kerusakan'      => ['type' => 'INT', 'auto_increment' => true],
            'id_aset'           => ['type' => 'INT'],
            'id_user'           => ['type' => 'INT'],
            'jenis_kerusakan'   => ['type' => 'VARCHAR', 'constraint' => 50],
            'deskripsi'         => ['type' => 'TEXT'],
            'tanggal_kerusakan' => ['type' => 'DATE'],
            'created_at'        => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at'        => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id_kerusakan');
        $this->forge->addKey('id_aset');
        // Aset yang sudah punya riwayat kerusakan tidak boleh dihapus (RESTRICT)
        $this->forge->addForeignKey('id_aset', 'aset', 'id_aset', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('id_user', 'users', 'id_user', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('kerusakan_aset');
    }

    public function down()
    {
        $this->forge->dropTable('kerusakan_aset');
    }
}

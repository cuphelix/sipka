<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFotoKerusakan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_foto'      => ['type' => 'INT', 'auto_increment' => true],
            'id_kerusakan' => ['type' => 'INT'],
            'nama_file'    => ['type' => 'VARCHAR', 'constraint' => 255],
            'created_at'   => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id_foto');
        $this->forge->addKey('id_kerusakan');
        $this->forge->addForeignKey('id_kerusakan', 'kerusakan_aset', 'id_kerusakan', 'CASCADE', 'CASCADE');
        $this->forge->createTable('foto_kerusakan');
    }

    public function down()
    {
        $this->forge->dropTable('foto_kerusakan');
    }
}

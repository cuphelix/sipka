<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAset extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_aset'    => ['type' => 'INT', 'auto_increment' => true],
            'kode_aset'  => ['type' => 'VARCHAR', 'constraint' => 30],
            'nama_aset'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'kategori'   => ['type' => 'VARCHAR', 'constraint' => 50],
            'lokasi'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'kondisi'    => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Baik'],
            'created_at' => ['type' => 'TIMESTAMP', 'null' => true],
            'updated_at' => ['type' => 'TIMESTAMP', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id_aset');
        $this->forge->addUniqueKey('kode_aset');
        $this->forge->createTable('aset');
    }

    public function down()
    {
        $this->forge->dropTable('aset');
    }
}

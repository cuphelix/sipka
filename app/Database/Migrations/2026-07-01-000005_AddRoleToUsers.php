<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Menambah peran pengguna (admin atau superadmin) dan membuat akun Super Admin awal.
 * Super Admin adalah aktor yang membuat dan mengelola akun admin.
 */
class AddRoleToUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'role' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'admin', 'null' => false, 'after' => 'password'],
        ]);

        if ($this->db->table('users')->where('role', 'superadmin')->countAllResults() === 0) {
            $now = date('Y-m-d H:i:s');
            $this->db->table('users')->insert([
                'nama'       => 'Super Admin',
                'username'   => 'superadmin',
                'password'   => password_hash('superadmin123', PASSWORD_DEFAULT),
                'role'       => 'superadmin',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down()
    {
        $this->db->table('users')->where('role', 'superadmin')->delete();
        $this->forge->dropColumn('users', 'role');
    }
}

<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Data awal SIPKA: satu akun admin, daftar aset, dan contoh catatan kerusakan.
 * Akun Super Admin dibuat oleh migrasi AddRoleToUsers.
 * Jalankan setelah php spark migrate: php spark db:seed SipkaSeeder
 */
class SipkaSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('users')->insert([
            'nama'       => 'Administrator',
            'username'   => 'admin',
            'password'   => password_hash('admin123', PASSWORD_DEFAULT),
            'role'       => 'admin',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $idUser = $this->db->insertID();

        $aset = [
            ['Laptop Lenovo ThinkPad E14', 'Elektronik', 'Ruang Backend', 'Rusak Ringan'],
            ['Laptop ASUS VivoBook 14', 'Elektronik', 'Ruang Backend', 'Baik'],
            ['PC Rakitan Core i5', 'Elektronik', 'Ruang Frontend', 'Baik'],
            ['Monitor LG 24 inci', 'Elektronik', 'Ruang Frontend', 'Rusak Ringan'],
            ['Printer Epson L3210', 'Elektronik', 'Ruang Administrasi', 'Rusak Berat'],
            ['Router TP-Link Archer C6', 'Jaringan', 'Ruang Server', 'Baik'],
            ['AC Panasonic 1 PK', 'Elektronik', 'Ruang Rapat', 'Dalam Perbaikan'],
            ['Kursi Kerja Ergonomis', 'Furnitur', 'Ruang Backend', 'Rusak Ringan'],
            ['Meja Kerja Kayu', 'Furnitur', 'Ruang Frontend', 'Baik'],
            ['Proyektor Epson EB-X51', 'Elektronik', 'Ruang Rapat', 'Baik'],
        ];
        // Aset tambahan supaya daftar terasa seperti data kantor sebenarnya
        $tambahan = [
            ['Laptop Lenovo IdeaPad Slim 3', 'Elektronik', 'Ruang Backend'],
            ['Laptop Acer Aspire 5', 'Elektronik', 'Ruang Frontend'],
            ['Laptop HP 14s', 'Elektronik', 'Ruang Frontend'],
            ['Monitor Samsung 22 inci', 'Elektronik', 'Ruang Backend'],
            ['Monitor Samsung 22 inci', 'Elektronik', 'Ruang Backend'],
            ['Monitor LG 24 inci', 'Elektronik', 'Ruang Backend'],
            ['Keyboard Logitech K120', 'Peralatan Kantor', 'Ruang Backend'],
            ['Mouse Logitech M90', 'Peralatan Kantor', 'Ruang Backend'],
            ['Keyboard Logitech K120', 'Peralatan Kantor', 'Ruang Frontend'],
            ['Mouse Logitech M90', 'Peralatan Kantor', 'Ruang Frontend'],
            ['Switch TP-Link 8 Port', 'Jaringan', 'Ruang Server'],
            ['Access Point Ubiquiti UniFi', 'Jaringan', 'Ruang Rapat'],
            ['Access Point Ubiquiti UniFi', 'Jaringan', 'Ruang Backend'],
            ['UPS APC 1200VA', 'Elektronik', 'Ruang Server'],
            ['UPS APC 650VA', 'Elektronik', 'Ruang Administrasi'],
            ['Printer Canon PIXMA G2020', 'Elektronik', 'Ruang Administrasi'],
            ['Scanner Epson DS-410', 'Elektronik', 'Ruang Administrasi'],
            ['Dispenser Air Miyako', 'Elektronik', 'Pantri'],
            ['Kulkas Sharp 1 Pintu', 'Elektronik', 'Pantri'],
            ['AC Daikin 1 PK', 'Elektronik', 'Ruang Backend'],
            ['AC Daikin 1 PK', 'Elektronik', 'Ruang Frontend'],
            ['Kursi Kerja Ergonomis', 'Furnitur', 'Ruang Frontend'],
            ['Kursi Kerja Ergonomis', 'Furnitur', 'Ruang Frontend'],
            ['Kursi Rapat', 'Furnitur', 'Ruang Rapat'],
            ['Kursi Rapat', 'Furnitur', 'Ruang Rapat'],
            ['Meja Rapat Panjang', 'Furnitur', 'Ruang Rapat'],
            ['Meja Kerja Kayu', 'Furnitur', 'Ruang Backend'],
            ['Meja Kerja Kayu', 'Furnitur', 'Ruang Administrasi'],
            ['Lemari Arsip Besi', 'Furnitur', 'Ruang Administrasi'],
            ['Papan Tulis Kaca', 'Peralatan Kantor', 'Ruang Rapat'],
            ['Layar Proyektor 70 inci', 'Peralatan Kantor', 'Ruang Rapat'],
            ['Kamera Web Logitech C270', 'Elektronik', 'Ruang Rapat'],
            ['Speaker Rapat Jabra', 'Elektronik', 'Ruang Rapat'],
            ['Server Rakitan Xeon', 'Elektronik', 'Ruang Server'],
            ['Rak Server 12U', 'Jaringan', 'Ruang Server'],
            ['Modem ISP', 'Jaringan', 'Ruang Server'],
            ['Stopkontak Tower', 'Peralatan Kantor', 'Ruang Backend'],
            ['Dispenser Sabun Otomatis', 'Peralatan Kantor', 'Toilet'],
        ];
        foreach ($tambahan as $t) {
            $aset[] = [$t[0], $t[1], $t[2], 'Baik'];
        }

        $ids = [];
        foreach ($aset as $i => $a) {
            $this->db->table('aset')->insert([
                'kode_aset'  => sprintf('AST-%03d', $i + 1),
                'nama_aset'  => $a[0],
                'kategori'   => $a[1],
                'lokasi'     => $a[2],
                'kondisi'    => $a[3],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $ids[sprintf('AST-%03d', $i + 1)] = $this->db->insertID();
        }

        $kerusakan = [
            ['AST-005', 'Perangkat Keras', 'Tinta tidak keluar pada warna hitam', '2026-07-08'],
            ['AST-006', 'Jaringan', 'Koneksi internet sering terputus', '2026-07-15'],
            ['AST-001', 'Perangkat Lunak', 'Sistem operasi gagal memuat setelah pembaruan', '2026-07-22'],
            ['AST-004', 'Perangkat Keras', 'Layar berkedip saat dinyalakan', '2026-07-30'],
            ['AST-008', 'Fisik', 'Roda kursi patah satu buah', '2026-08-07'],
            ['AST-001', 'Perangkat Keras', 'Beberapa tombol keyboard tidak berfungsi', '2026-08-14'],
            ['AST-007', 'Kelistrikan', 'AC tidak dingin dan mengeluarkan bunyi berisik', '2026-08-21'],
            ['AST-005', 'Perangkat Keras', 'Kertas sering macet dan hasil cetak bergaris', '2026-08-28'],
        ];
        foreach ($kerusakan as $k) {
            $this->db->table('kerusakan_aset')->insert([
                'id_aset'           => $ids[$k[0]],
                'id_user'           => $idUser,
                'jenis_kerusakan'   => $k[1],
                'deskripsi'         => $k[2],
                'tanggal_kerusakan' => $k[3],
                'created_at'        => $k[3] . ' 10:00:00',
                'updated_at'        => $k[3] . ' 10:00:00',
            ]);
        }
    }
}

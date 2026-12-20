<?php

/**
 * Fungsi bantu SIPKA: format tanggal Indonesia, badge kondisi, dan daftar pilihan.
 */

if (! function_exists('tgl_indo')) {
    /** Contoh: 2026-08-14 menjadi "14 Agu 2026" (atau "14 Agustus 2026" jika $panjang). */
    function tgl_indo(?string $tanggal, bool $panjang = false): string
    {
        if (empty($tanggal)) {
            return '-';
        }
        $pendek = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $lengkap = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $t = strtotime($tanggal);
        $bulan = (int) date('n', $t) - 1;

        return date('d', $t) . ' ' . ($panjang ? $lengkap[$bulan] : $pendek[$bulan]) . ' ' . date('Y', $t);
    }
}

if (! function_exists('bulan_indo')) {
    function bulan_indo(int $bulan): string
    {
        return ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'][$bulan - 1];
    }
}

if (! function_exists('badge_kondisi')) {
    function badge_kondisi(string $kondisi): string
    {
        $warna = [
            'Baik'            => 'bg-success',
            'Rusak Ringan'    => 'bg-warning text-dark',
            'Rusak Berat'     => 'bg-danger',
            'Dalam Perbaikan' => 'bg-info text-dark',
        ];

        return '<span class="badge ' . ($warna[$kondisi] ?? 'bg-secondary') . '">' . esc($kondisi) . '</span>';
    }
}

if (! function_exists('daftar_kategori')) {
    function daftar_kategori(): array
    {
        return ['Elektronik', 'Jaringan', 'Furnitur', 'Peralatan Kantor', 'Kendaraan', 'Lainnya'];
    }
}

if (! function_exists('daftar_kondisi')) {
    function daftar_kondisi(): array
    {
        return ['Baik', 'Rusak Ringan', 'Rusak Berat', 'Dalam Perbaikan'];
    }
}

if (! function_exists('daftar_jenis_kerusakan')) {
    function daftar_jenis_kerusakan(): array
    {
        return ['Perangkat Keras', 'Perangkat Lunak', 'Jaringan', 'Kelistrikan', 'Fisik', 'Lainnya'];
    }
}

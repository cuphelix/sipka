<?php

namespace App\Controllers;

use App\Models\AsetModel;
use App\Models\KerusakanModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $aset      = new AsetModel();
        $kerusakan = new KerusakanModel();
        $db        = db_connect();

        $data = [
            'menu'            => 'dashboard',
            'title'           => 'Dashboard',
            'crumb'           => 'Beranda / Dashboard',
            'totalAset'       => $aset->countAllResults(),
            'totalKerusakan'  => $kerusakan->countAllResults(),
            'kerusakanBulan'  => $kerusakan->where('tanggal_kerusakan >=', date('Y-m-01'))->where('tanggal_kerusakan <=', date('Y-m-t'))->countAllResults(),
            'asetRusak'       => $aset->where('kondisi !=', 'Baik')->countAllResults(),
            'terbaru'         => $kerusakan->lengkap()->orderBy('tanggal_kerusakan', 'DESC')->orderBy('id_kerusakan', 'DESC')->findAll(5),
            'perKategori'     => $db->query(
                'SELECT a.kategori, COUNT(*) AS jumlah FROM kerusakan_aset k
                 JOIN aset a ON a.id_aset = k.id_aset GROUP BY a.kategori ORDER BY jumlah DESC'
            )->getResultArray(),
        ];

        return view('dashboard/index', $data);
    }
}

<?php

namespace App\Controllers;

use App\Models\AsetModel;
use App\Models\FotoKerusakanModel;
use App\Models\KerusakanModel;

class Riwayat extends BaseController
{
    public function index()
    {
        $asetModel = new AsetModel();
        $idAset    = (int) $this->request->getGet('aset');
        $aset      = $idAset ? $asetModel->find($idAset) : null;
        $riwayat   = [];
        $foto      = [];

        if ($aset) {
            $riwayat = (new KerusakanModel())->lengkap()->where('kerusakan_aset.id_aset', $idAset)
                ->orderBy('tanggal_kerusakan', 'DESC')->orderBy('id_kerusakan', 'DESC')->findAll();
            $foto = (new FotoKerusakanModel())->perKerusakan(array_column($riwayat, 'id_kerusakan'));
        }

        return view('riwayat/index', [
            'menu'       => 'riwayat',
            'title'      => 'Riwayat Kerusakan Aset',
            'crumb'      => 'Kerusakan Aset / Riwayat Kerusakan',
            'daftarAset' => $asetModel->denganJumlahKerusakan(),
            'aset'       => $aset,
            'riwayat'    => $riwayat,
            'foto'       => $foto,
        ]);
    }
}

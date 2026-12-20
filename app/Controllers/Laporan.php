<?php

namespace App\Controllers;

use App\Libraries\XlsxSederhana;
use App\Models\KerusakanModel;

class Laporan extends BaseController
{
    public function index()
    {
        $f = $this->filter();

        return view('laporan/index', [
            'menu'  => 'laporan',
            'title' => 'Laporan Kerusakan Aset',
            'crumb' => 'Laporan / Laporan Kerusakan Aset',
            'f'     => $f,
        ] + $this->ambilData($f));
    }

    public function cetak()
    {
        $f = $this->filter();

        return view('laporan/cetak', ['f' => $f] + $this->ambilData($f));
    }

    public function ekspor()
    {
        $f    = $this->filter();
        $data = $this->ambilData($f)['data'];
        $nama = 'laporan-kerusakan-aset-' . $f['dari'] . '-sampai-' . $f['sampai'];

        $baris = [['No', 'Tanggal', 'Kode Aset', 'Nama Aset', 'Kategori', 'Lokasi', 'Jenis Kerusakan', 'Deskripsi Kerusakan', 'Dicatat Oleh']];
        foreach ($data as $i => $r) {
            $baris[] = [$i + 1, tgl_indo($r['tanggal_kerusakan']), $r['kode_aset'], $r['nama_aset'], $r['kategori'], $r['lokasi'], $r['jenis_kerusakan'], $r['deskripsi'], $r['nama_user']];
        }
        $judul = [
            ['LAPORAN KERUSAKAN ASET'],
            ['PT APACARI INTEGRASI INDONESIA'],
            ['Periode ' . tgl_indo($f['dari'], true) . ' sampai ' . tgl_indo($f['sampai'], true) . ($f['kategori'] ? ', kategori ' . $f['kategori'] : '')],
            [],
        ];

        // Tanpa ekstensi zip PHP, laporan diekspor sebagai CSV yang tetap bisa dibuka di Excel
        if (! class_exists(\ZipArchive::class)) {
            $out = fopen('php://temp', 'r+');
            fwrite($out, "\xEF\xBB\xBF");
            foreach (array_merge($judul, $baris) as $r) {
                fputcsv($out, $r, ';');
            }
            rewind($out);

            return $this->response->setHeader('Content-Type', 'text/csv; charset=utf-8')
                ->setHeader('Content-Disposition', 'attachment; filename="' . $nama . '.csv"')
                ->setBody(stream_get_contents($out));
        }

        $xlsx = (new XlsxSederhana())->buat(array_merge($judul, $baris), count($judul), [6, 14, 12, 30, 16, 20, 18, 48, 16]);

        return $this->response->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $nama . '.xlsx"')
            ->setBody($xlsx);
    }

    private function filter(): array
    {
        $dari   = (string) $this->request->getGet('dari');
        $sampai = (string) $this->request->getGet('sampai');
        $valid  = static fn ($t) => (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $t) && strtotime($t) !== false;

        $f = [
            'dari'     => $valid($dari) ? $dari : date('Y-01-01'),
            'sampai'   => $valid($sampai) ? $sampai : date('Y-m-d'),
            'kategori' => in_array($this->request->getGet('kategori'), daftar_kategori(), true) ? $this->request->getGet('kategori') : '',
        ];
        if ($f['dari'] > $f['sampai']) {
            [$f['dari'], $f['sampai']] = [$f['sampai'], $f['dari']];
        }

        return $f;
    }

    private function ambilData(array $f): array
    {
        $data = (new KerusakanModel())->lengkap()->filter($f)
            ->orderBy('tanggal_kerusakan', 'DESC')->orderBy('id_kerusakan', 'DESC')->findAll();

        return [
            'data'       => $data,
            'jumlahAset' => count(array_unique(array_column($data, 'id_aset'))),
        ];
    }
}

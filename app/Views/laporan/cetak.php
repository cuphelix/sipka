<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Kerusakan Aset <?= esc($f['dari']) ?> sampai <?= esc($f['sampai']) ?></title>
    <style>
        @page { size: A4 landscape; margin: 15mm; }
        body { font-family: "Times New Roman", serif; font-size: 12px; color: #000; margin: 0; }
        .kop { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 14px; }
        .kop h2 { margin: 0; font-size: 18px; } .kop div { font-size: 12px; }
        h3 { text-align: center; margin: 0 0 4px; font-size: 15px; }
        .periode { text-align: center; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px 6px; vertical-align: top; }
        th { background: #e7ebf0; }
        .ttd { width: 260px; margin-left: auto; margin-top: 30px; text-align: center; }
        .aksi { text-align: center; margin: 14px; font-family: sans-serif; }
        @media print { .aksi { display: none; } }
    </style>
</head>
<body>
<div class="aksi"><button onclick="window.print()">Cetak / Simpan sebagai PDF</button></div>
<div class="kop">
    <h2>PT APACARI INTEGRASI INDONESIA</h2>
    <div>Kota Medan, Sumatera Utara</div>
</div>
<h3>LAPORAN KERUSAKAN ASET</h3>
<div class="periode">Periode <?= tgl_indo($f['dari'], true) ?> sampai <?= tgl_indo($f['sampai'], true) ?><?= $f['kategori'] ? ', kategori ' . esc($f['kategori']) : '' ?></div>
<table>
    <thead><tr><th style="width:30px">No</th><th style="width:85px">Tanggal</th><th style="width:70px">Kode Aset</th><th>Nama Aset</th><th>Lokasi</th><th>Jenis</th><th>Deskripsi Kerusakan</th><th>Dicatat Oleh</th></tr></thead>
    <tbody>
    <?php foreach ($data as $i => $r): ?>
        <tr><td style="text-align:center"><?= $i + 1 ?></td><td><?= tgl_indo($r['tanggal_kerusakan']) ?></td><td><?= esc($r['kode_aset']) ?></td><td><?= esc($r['nama_aset']) ?></td>
            <td><?= esc($r['lokasi']) ?></td><td><?= esc($r['jenis_kerusakan']) ?></td><td><?= esc($r['deskripsi']) ?></td><td><?= esc($r['nama_user']) ?></td></tr>
    <?php endforeach ?>
    <?php if (! $data): ?><tr><td colspan="8" style="text-align:center">Tidak ada kerusakan pada periode ini.</td></tr><?php endif ?>
    </tbody>
</table>
<p>Total: <?= count($data) ?> data kerusakan pada <?= $jumlahAset ?> aset.</p>
<div class="ttd">
    Medan, <?= tgl_indo(date('Y-m-d'), true) ?><br>Admin,<br><br><br><br>
    <b><?= esc(session('nama')) ?></b>
</div>
<script>window.addEventListener('load', () => window.print());</script>
</body>
</html>

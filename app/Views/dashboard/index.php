<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php
$stat = [
    ['box-seam', '#e7f0ff', '#0d6efd', $totalAset, 'Total Aset'],
    ['tools', '#fff1e6', '#fd7e14', $totalKerusakan, 'Total Kerusakan Tercatat'],
    ['calendar-event', '#e8f7ee', '#198754', $kerusakanBulan, 'Kerusakan Bulan Ini'],
    ['exclamation-triangle', '#fdecec', '#dc3545', $asetRusak, 'Aset Kondisi Rusak'],
];
$maks = max(array_merge([1], array_column($perKategori, 'jumlah')));
?>
<div class="alert alert-primary py-2 mb-3" style="font-size:13px">
    <i class="bi bi-info-circle me-1"></i> Selamat datang, <b><?= esc(session('nama')) ?></b>. Hari ini <?= tgl_indo(date('Y-m-d'), true) ?>.
</div>

<div class="row g-3 mb-3">
    <?php foreach ($stat as [$ikon, $bg, $fg, $nilai, $label]): ?>
        <div class="col-md-3">
            <div class="card h-100"><div class="stat">
                <div class="ic" style="background:<?= $bg ?>;color:<?= $fg ?>"><i class="bi bi-<?= $ikon ?>"></i></div>
                <div><div class="v"><?= (int) $nilai ?></div><div class="l"><?= $label ?></div></div>
            </div></div>
        </div>
    <?php endforeach ?>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span>Kerusakan Terbaru</span>
                <a href="<?= site_url('kerusakan') ?>" class="text-decoration-none" style="font-size:13px;font-weight:400">Lihat semua</a>
            </div>
            <table class="table">
                <thead><tr><th>Tanggal</th><th>Nama Aset</th><th>Jenis Kerusakan</th></tr></thead>
                <tbody>
                <?php foreach ($terbaru as $r): ?>
                    <tr><td><?= tgl_indo($r['tanggal_kerusakan']) ?></td><td><?= esc($r['nama_aset']) ?></td><td><?= esc($r['jenis_kerusakan']) ?></td></tr>
                <?php endforeach ?>
                <?php if (! $terbaru): ?><tr><td colspan="3" class="empty">Belum ada kerusakan yang dicatat.</td></tr><?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Kerusakan per Kategori Aset</div>
            <div class="card-body">
                <?php foreach ($perKategori as $k): ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between" style="font-size:13px"><span><?= esc($k['kategori']) ?></span><b><?= (int) $k['jumlah'] ?></b></div>
                        <div class="progress" style="height:9px"><div class="progress-bar" style="width:<?= round($k['jumlah'] / $maks * 100) ?>%"></div></div>
                    </div>
                <?php endforeach ?>
                <?php if (! $perKategori): ?><div class="empty">Belum ada data.</div><?php endif ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

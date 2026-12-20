<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $qs = http_build_query($f); ?>
<div class="card mb-3"><div class="card-body">
    <form class="row g-2 align-items-end" method="get">
        <div class="col-md-3"><label class="form-label" for="dari">Dari Tanggal</label><input type="date" class="form-control form-control-sm" id="dari" name="dari" value="<?= esc($f['dari']) ?>"></div>
        <div class="col-md-3"><label class="form-label" for="sampai">Sampai Tanggal</label><input type="date" class="form-control form-control-sm" id="sampai" name="sampai" value="<?= esc($f['sampai']) ?>"></div>
        <div class="col-md-2"><label class="form-label" for="kategori">Kategori</label><select class="form-select form-select-sm" id="kategori" name="kategori">
            <option value="">Semua</option>
            <?php foreach (daftar_kategori() as $k): ?><option <?= $f['kategori'] === $k ? 'selected' : '' ?>><?= $k ?></option><?php endforeach ?></select></div>
        <div class="col-md-4 d-flex gap-2">
            <button class="btn btn-primary btn-sm"><i class="bi bi-funnel"></i> Tampilkan</button>
            <a href="<?= site_url('laporan/cetak?' . $qs) ?>" target="_blank" class="btn btn-danger btn-sm"><i class="bi bi-printer"></i> Cetak PDF</a>
            <a href="<?= site_url('laporan/ekspor?' . $qs) ?>" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Ekspor Excel</a>
        </div>
    </form>
</div></div>

<div class="card">
    <div class="card-header">Rekap Kerusakan Aset Periode <?= tgl_indo($f['dari']) ?> sampai <?= tgl_indo($f['sampai']) ?><?= $f['kategori'] ? ', kategori ' . esc($f['kategori']) : '' ?></div>
    <table class="table">
        <thead><tr><th>No</th><th>Tanggal</th><th>Kode Aset</th><th>Nama Aset</th><th>Jenis</th><th>Deskripsi Kerusakan</th></tr></thead>
        <tbody>
        <?php foreach ($data as $i => $r): ?>
            <tr><td><?= $i + 1 ?></td><td class="text-nowrap"><?= tgl_indo($r['tanggal_kerusakan']) ?></td><td><?= esc($r['kode_aset']) ?></td>
                <td><?= esc($r['nama_aset']) ?></td><td><?= esc($r['jenis_kerusakan']) ?></td><td><?= esc($r['deskripsi']) ?></td></tr>
        <?php endforeach ?>
        <?php if (! $data): ?><tr><td colspan="6" class="empty">Tidak ada kerusakan pada periode ini.</td></tr><?php endif ?>
        </tbody>
    </table>
    <div class="card-body py-2" style="font-size:12.5px;color:#6b7a8f">Total: <?= count($data) ?> data kerusakan pada <?= $jumlahAset ?> aset</div>
</div>
<?= $this->endSection() ?>

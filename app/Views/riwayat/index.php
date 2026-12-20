<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<form class="row g-2 mb-3" method="get">
    <div class="col-md-6"><select class="form-select form-select-sm" name="aset" aria-label="Pilih aset">
        <option value="">Pilih aset</option>
        <?php foreach ($daftarAset as $a): ?>
            <option value="<?= $a['id_aset'] ?>" <?= $aset && $aset['id_aset'] == $a['id_aset'] ? 'selected' : '' ?>>
                <?= esc($a['kode_aset'] . ' - ' . $a['nama_aset']) ?><?= $a['jumlah_kerusakan'] ? ' (' . $a['jumlah_kerusakan'] . ' kerusakan)' : '' ?>
            </option>
        <?php endforeach ?>
    </select></div>
    <div class="col-md-2"><button class="btn btn-primary btn-sm w-100"><i class="bi bi-search"></i> Tampilkan</button></div>
</form>

<?php if (! $aset): ?>
    <div class="card"><div class="empty py-5"><i class="bi bi-clock-history d-block mb-2" style="font-size:28px"></i>Pilih aset lalu tekan Tampilkan untuk melihat riwayat kerusakannya.</div></div>
<?php else: ?>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Identitas Aset</div>
            <div class="card-body" style="font-size:13px">
                <table class="table table-borderless table-sm m-0">
                    <tr><td class="text-muted ps-0">Kode Aset</td><td><?= esc($aset['kode_aset']) ?></td></tr>
                    <tr><td class="text-muted ps-0">Nama Aset</td><td><?= esc($aset['nama_aset']) ?></td></tr>
                    <tr><td class="text-muted ps-0">Kategori</td><td><?= esc($aset['kategori']) ?></td></tr>
                    <tr><td class="text-muted ps-0">Lokasi</td><td><?= esc($aset['lokasi']) ?></td></tr>
                    <tr><td class="text-muted ps-0">Kondisi</td><td><?= badge_kondisi($aset['kondisi']) ?></td></tr>
                </table>
                <hr>
                <div class="d-flex justify-content-between"><span class="text-muted">Total kerusakan</span><b><?= count($riwayat) ?> kali</b></div>
                <div class="d-flex justify-content-between mt-1"><span class="text-muted">Kerusakan terakhir</span><b><?= $riwayat ? tgl_indo($riwayat[0]['tanggal_kerusakan']) : '-' ?></b></div>
                <a href="<?= site_url('kerusakan/tambah?aset=' . $aset['id_aset']) ?>" class="btn btn-outline-primary btn-sm w-100 mt-3"><i class="bi bi-plus-lg"></i> Catat Kerusakan Aset Ini</a>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Riwayat Kerusakan</div>
            <table class="table">
                <thead><tr><th>Tanggal</th><th>Jenis</th><th>Deskripsi</th><th>Foto</th><th>Dicatat Oleh</th></tr></thead>
                <tbody>
                <?php foreach ($riwayat as $r): ?>
                    <tr>
                        <td class="text-nowrap"><?= tgl_indo($r['tanggal_kerusakan']) ?></td>
                        <td><?= esc($r['jenis_kerusakan']) ?></td>
                        <td><?= esc($r['deskripsi']) ?></td>
                        <td>
                            <?php if (isset($foto[$r['id_kerusakan']])): ?>
                                <div class="d-flex flex-wrap gap-2">
                                <?php foreach ($foto[$r['id_kerusakan']] as $f): ?>
                                    <a href="<?= base_url('uploads/kerusakan/' . $f['nama_file']) ?>" target="_blank" title="Buka foto"><img class="thumb" src="<?= base_url('uploads/kerusakan/' . $f['nama_file']) ?>" alt="Foto kerusakan"></a>
                                <?php endforeach ?>
                                </div>
                            <?php else: ?><span class="text-muted">Tidak ada foto</span><?php endif ?>
                        </td>
                        <td><?= esc($r['nama_user']) ?></td>
                    </tr>
                <?php endforeach ?>
                <?php if (! $riwayat): ?><tr><td colspan="5" class="empty">Aset ini belum pernah mengalami kerusakan.</td></tr><?php endif ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif ?>
<?= $this->endSection() ?>

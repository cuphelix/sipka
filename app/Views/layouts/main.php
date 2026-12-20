<?php
$menu = $menu ?? '';
$item = static fn (string $key, string $url, string $ikon, string $label) => '<li><a href="' . site_url($url) . '" class="' . ($menu === $key ? 'active' : '') . '"><i class="bi bi-' . $ikon . '"></i>' . $label . '</a></li>';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'SIPKA') ?> | SIPKA</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/sipka.css') ?>">
</head>
<body>
<div class="sidebar">
    <div class="brand">
        <b><i class="bi bi-clipboard2-pulse me-2"></i>SIPKA</b>
        <small>Sistem Informasi Pencatatan<br>Kerusakan Aset</small>
    </div>
    <ul class="menu">
        <?= $item('dashboard', 'dashboard', 'speedometer2', 'Dashboard') ?>
        <li class="sec">Data Master</li>
        <?= $item('aset', 'aset', 'box-seam', 'Data Aset') ?>
        <li class="sec">Kerusakan Aset</li>
        <?= $item('kerusakan', 'kerusakan', 'tools', 'Data Kerusakan') ?>
        <?= $item('riwayat', 'riwayat', 'clock-history', 'Riwayat Kerusakan') ?>
        <li class="sec">Laporan</li>
        <?= $item('laporan', 'laporan', 'file-earmark-text', 'Laporan') ?>
        <li class="sec">Akun</li>
        <?php if (session('role') === 'superadmin'): ?>
            <?= $item('pengguna', 'pengguna', 'people', 'Kelola Akun') ?>
        <?php endif ?>
        <?= $item('logout', 'logout', 'box-arrow-right', 'Logout') ?>
    </ul>
</div>

<div class="main">
    <div class="topbar">
        <div>
            <h5><?= esc($title ?? '') ?></h5>
            <div class="crumb"><?= esc($crumb ?? $title ?? '') ?></div>
        </div>
        <div class="user"><span class="text-end lh-sm"><?= esc(session('nama')) ?><br><small class="text-muted"><?= session('role') === 'superadmin' ? 'Super Admin' : 'Admin' ?></small></span><div class="avatar"><?= esc(strtoupper(substr((string) session('nama'), 0, 1))) ?></div></div>
    </div>

    <div class="content">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show py-2" role="alert" style="font-size:13px">
                <i class="bi bi-check-circle me-1"></i> <?= esc(session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show py-2" role="alert" style="font-size:13px">
                <i class="bi bi-exclamation-triangle me-1"></i> <?= esc(session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif ?>

        <?= $this->renderSection('content') ?>
    </div>
    <div class="foot">&copy; <?= date('Y') ?> PT APACARI INTEGRASI INDONESIA</div>
</div>

<!-- Dialog konfirmasi hapus, dipakai semua tombol hapus -->
<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" method="post" id="formHapus">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h6 class="modal-title fw-semibold"><i class="bi bi-exclamation-triangle text-danger me-1"></i> Konfirmasi Hapus</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                Yakin ingin menghapus <b id="namaHapus"></b>? Data yang sudah dihapus tidak dapat dikembalikan.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger"><i class="bi bi-trash"></i> Hapus</button>
            </div>
        </form>
    </div>
</div>

<script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
<script>
document.getElementById('modalHapus').addEventListener('show.bs.modal', function (e) {
    const tombol = e.relatedTarget;
    document.getElementById('formHapus').action = tombol.dataset.url;
    document.getElementById('namaHapus').textContent = tombol.dataset.nama;
});
</script>
<?= $this->renderSection('script') ?>
</body>
</html>

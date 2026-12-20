<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $v = static fn ($k) => old($k, $pengguna[$k] ?? ''); $ubah = ! empty($pengguna); ?>
<div class="row"><div class="col-lg-8">
    <?= $this->include('partials/errors') ?>
    <div class="card">
        <div class="card-header">Form Akun <?= $ubah && $pengguna['role'] === 'superadmin' ? 'Super Admin' : 'Admin' ?></div>
        <div class="card-body">
            <form method="post" action="<?= $aksi ?>" autocomplete="off">
                <?= csrf_field() ?>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label" for="nama">Nama <span class="text-danger">*</span></label>
                        <input class="form-control" id="nama" name="nama" value="<?= esc($v('nama')) ?>" maxlength="100" placeholder="Contoh: Admin Kantor"></div>
                    <div class="col-md-6 mb-3"><label class="form-label" for="username">Username <span class="text-danger">*</span></label>
                        <input class="form-control" id="username" name="username" value="<?= esc($v('username')) ?>" maxlength="50" placeholder="Huruf, angka, garis bawah"></div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label" for="password">Kata Sandi <?= $ubah ? '' : '<span class="text-danger">*</span>' ?></label>
                        <input type="password" class="form-control" id="password" name="password" autocomplete="new-password">
                        <div class="form-text"><?= $ubah ? 'Kosongkan jika kata sandi tidak diubah.' : 'Minimal 8 karakter.' ?></div></div>
                    <div class="col-md-6 mb-3"><label class="form-label" for="password_ulangi">Ulangi Kata Sandi <?= $ubah ? '' : '<span class="text-danger">*</span>' ?></label>
                        <input type="password" class="form-control" id="password_ulangi" name="password_ulangi" autocomplete="new-password"></div>
                </div>
                <div class="d-flex gap-2 pt-2">
                    <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
                    <a href="<?= site_url('pengguna') ?>" class="btn btn-light border">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div></div>
<?= $this->endSection() ?>

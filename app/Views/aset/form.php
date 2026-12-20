<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $v = static fn ($k) => old($k, $aset[$k] ?? ''); ?>
<div class="row"><div class="col-lg-8">
    <?= $this->include('partials/errors') ?>
    <div class="card">
        <div class="card-header">Form Data Aset</div>
        <div class="card-body">
            <form method="post" action="<?= $aksi ?>">
                <?= csrf_field() ?>
                <div class="row">
                    <div class="col-md-4 mb-3"><label class="form-label" for="kode_aset">Kode Aset <span class="text-danger">*</span></label>
                        <input class="form-control" id="kode_aset" name="kode_aset" value="<?= esc($v('kode_aset')) ?>" maxlength="30"></div>
                    <div class="col-md-8 mb-3"><label class="form-label" for="nama_aset">Nama Aset <span class="text-danger">*</span></label>
                        <input class="form-control" id="nama_aset" name="nama_aset" value="<?= esc($v('nama_aset')) ?>" maxlength="100" placeholder="Contoh: Laptop Lenovo ThinkPad E14"></div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3"><label class="form-label" for="kategori">Kategori <span class="text-danger">*</span></label>
                        <select class="form-select" id="kategori" name="kategori"><option value="">Pilih kategori</option>
                            <?php foreach (daftar_kategori() as $k): ?><option <?= $v('kategori') === $k ? 'selected' : '' ?>><?= $k ?></option><?php endforeach ?></select></div>
                    <div class="col-md-4 mb-3"><label class="form-label" for="lokasi">Lokasi <span class="text-danger">*</span></label>
                        <input class="form-control" id="lokasi" name="lokasi" value="<?= esc($v('lokasi')) ?>" maxlength="100" placeholder="Contoh: Ruang Backend"></div>
                    <div class="col-md-4 mb-3"><label class="form-label" for="kondisi">Kondisi <span class="text-danger">*</span></label>
                        <select class="form-select" id="kondisi" name="kondisi">
                            <?php foreach (daftar_kondisi() as $k): ?><option <?= $v('kondisi') === $k ? 'selected' : '' ?>><?= $k ?></option><?php endforeach ?></select></div>
                </div>
                <div class="d-flex gap-2 pt-2">
                    <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
                    <a href="<?= site_url('aset') ?>" class="btn btn-light border">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div></div>
<?= $this->endSection() ?>

<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<?php $v = static fn ($k) => old($k, $kerusakan[$k] ?? ''); ?>
<?= $this->include('partials/errors') ?>
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">Form Pencatatan Kerusakan Aset</div>
            <div class="card-body">
                <form method="post" action="<?= $aksi ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-3"><label class="form-label" for="id_aset">Aset <span class="text-danger">*</span></label>
                        <select class="form-select" id="id_aset" name="id_aset">
                            <option value="">Pilih aset</option>
                            <?php foreach ($daftarAset as $a): ?>
                                <option value="<?= $a['id_aset'] ?>" <?= (string) $v('id_aset') === (string) $a['id_aset'] ? 'selected' : '' ?>
                                        data-kode="<?= esc($a['kode_aset']) ?>" data-nama="<?= esc($a['nama_aset']) ?>" data-kategori="<?= esc($a['kategori']) ?>"
                                        data-lokasi="<?= esc($a['lokasi']) ?>" data-kondisi="<?= esc($a['kondisi']) ?>" data-jumlah="<?= (int) $a['jumlah_kerusakan'] ?>">
                                    <?= esc($a['kode_aset'] . ' - ' . $a['nama_aset'] . ' (' . $a['lokasi'] . ')') ?>
                                </option>
                            <?php endforeach ?>
                        </select></div>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="form-label" for="jenis_kerusakan">Jenis Kerusakan <span class="text-danger">*</span></label>
                            <select class="form-select" id="jenis_kerusakan" name="jenis_kerusakan"><option value="">Pilih jenis kerusakan</option>
                                <?php foreach (daftar_jenis_kerusakan() as $j): ?><option <?= $v('jenis_kerusakan') === $j ? 'selected' : '' ?>><?= $j ?></option><?php endforeach ?></select></div>
                        <div class="col-md-6 mb-3"><label class="form-label" for="tanggal_kerusakan">Tanggal Kerusakan <span class="text-danger">*</span></label>
                            <input type="date" class="form-control" id="tanggal_kerusakan" name="tanggal_kerusakan" value="<?= esc($v('tanggal_kerusakan')) ?>" max="<?= date('Y-m-d') ?>"></div>
                    </div>
                    <div class="mb-3"><label class="form-label" for="deskripsi">Deskripsi Kerusakan <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" placeholder="Jelaskan kerusakan yang terjadi"><?= esc($v('deskripsi')) ?></textarea></div>

                    <?php if ($fotoLama): ?>
                        <div class="mb-2"><label class="form-label">Foto Tersimpan</label>
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach ($fotoLama as $f): ?>
                                    <div class="foto-lama">
                                        <a href="<?= base_url('uploads/kerusakan/' . $f['nama_file']) ?>" target="_blank"><img src="<?= base_url('uploads/kerusakan/' . $f['nama_file']) ?>" alt="Foto kerusakan"></a>
                                        <button type="button" class="btn btn-danger btn-sm py-0 px-1" title="Hapus foto" data-bs-toggle="modal" data-bs-target="#modalHapus"
                                                data-url="<?= site_url('kerusakan/foto/hapus/' . $f['id_foto']) ?>" data-nama="foto ini"><i class="bi bi-x-lg"></i></button>
                                    </div>
                                <?php endforeach ?>
                            </div></div>
                    <?php endif ?>
                    <div class="mb-3"><label class="form-label" for="foto"><?= $fotoLama ? 'Tambah Foto Kerusakan' : 'Foto Kerusakan' ?></label>
                        <input type="file" class="form-control" id="foto" name="foto[]" accept=".jpg,.jpeg,.png" multiple>
                        <div class="form-text">Format JPG atau PNG, ukuran maksimal 2 MB per foto, paling banyak 5 foto. Foto bersifat opsional.</div></div>

                    <div class="d-flex gap-2 pt-2">
                        <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
                        <a href="<?= site_url('kerusakan') ?>" class="btn btn-light border">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">Informasi Aset</div>
            <div class="card-body" style="font-size:13px">
                <div id="infoKosong" class="empty py-3">Pilih aset untuk melihat informasinya.</div>
                <table class="table table-borderless table-sm m-0 d-none" id="infoAset">
                    <tr><td class="text-muted ps-0">Kode Aset</td><td data-isi="kode"></td></tr>
                    <tr><td class="text-muted ps-0">Nama Aset</td><td data-isi="nama"></td></tr>
                    <tr><td class="text-muted ps-0">Kategori</td><td data-isi="kategori"></td></tr>
                    <tr><td class="text-muted ps-0">Lokasi</td><td data-isi="lokasi"></td></tr>
                    <tr><td class="text-muted ps-0">Kondisi</td><td data-isi="kondisi"></td></tr>
                    <tr><td class="text-muted ps-0">Jumlah Kerusakan</td><td data-isi="jumlah"></td></tr>
                </table>
            </div>
        </div>
        <div class="alert alert-warning mt-3 mb-0" style="font-size:12.5px"><i class="bi bi-exclamation-circle me-1"></i> Kolom bertanda <span class="text-danger">*</span> wajib diisi.</div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
(function () {
    const pilih = document.getElementById('id_aset');
    const tabel = document.getElementById('infoAset');
    const kosong = document.getElementById('infoKosong');
    const warna = {'Baik': 'bg-success', 'Rusak Ringan': 'bg-warning text-dark', 'Rusak Berat': 'bg-danger', 'Dalam Perbaikan': 'bg-info text-dark'};
    function tampil() {
        const o = pilih.selectedOptions[0];
        if (!o || !o.value) { tabel.classList.add('d-none'); kosong.classList.remove('d-none'); return; }
        tabel.classList.remove('d-none'); kosong.classList.add('d-none');
        ['kode', 'nama', 'kategori', 'lokasi'].forEach(k => tabel.querySelector('[data-isi="' + k + '"]').textContent = o.dataset[k]);
        const b = document.createElement('span');
        b.className = 'badge ' + (warna[o.dataset.kondisi] || 'bg-secondary');
        b.textContent = o.dataset.kondisi;
        tabel.querySelector('[data-isi="kondisi"]').replaceChildren(b);
        tabel.querySelector('[data-isi="jumlah"]').textContent = o.dataset.jumlah + ' kali';
    }
    pilih.addEventListener('change', tampil);
    tampil();
})();
</script>
<?= $this->endSection() ?>

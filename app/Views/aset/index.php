<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Daftar Aset</span>
        <a href="<?= site_url('aset/tambah') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Aset</a>
    </div>
    <div class="card-body pb-3">
        <form class="row g-2 mb-3" method="get">
            <div class="col-md-5"><div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-search"></i></span>
                <input class="form-control" name="q" value="<?= esc($f['q']) ?>" placeholder="Cari kode atau nama aset..."></div></div>
            <div class="col-md-3"><select class="form-select form-select-sm" name="kategori" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                <?php foreach (daftar_kategori() as $k): ?><option <?= $f['kategori'] === $k ? 'selected' : '' ?>><?= $k ?></option><?php endforeach ?>
            </select></div>
            <div class="col-md-2"><select class="form-select form-select-sm" name="kondisi" onchange="this.form.submit()">
                <option value="">Semua Kondisi</option>
                <?php foreach (daftar_kondisi() as $k): ?><option <?= $f['kondisi'] === $k ? 'selected' : '' ?>><?= $k ?></option><?php endforeach ?>
            </select></div>
            <div class="col-md-2 d-flex gap-2"><button class="btn btn-outline-primary btn-sm flex-fill">Cari</button>
                <?php if ($f['q'] || $f['kategori'] || $f['kondisi']): ?><a href="<?= site_url('aset') ?>" class="btn btn-light border btn-sm" title="Reset filter"><i class="bi bi-x-lg"></i></a><?php endif ?></div>
        </form>

        <table class="table table-hover border">
            <thead><tr><th>No</th><th>Kode Aset</th><th>Nama Aset</th><th>Kategori</th><th>Lokasi</th><th>Kondisi</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php $no = 1 + ($pager->getCurrentPage() - 1) * $pager->getPerPage(); ?>
            <?php foreach ($aset as $a): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($a['kode_aset']) ?></td>
                    <td><?= esc($a['nama_aset']) ?></td>
                    <td><?= esc($a['kategori']) ?></td>
                    <td><?= esc($a['lokasi']) ?></td>
                    <td><?= badge_kondisi($a['kondisi']) ?></td>
                    <td class="text-nowrap">
                        <a href="<?= site_url('aset/ubah/' . $a['id_aset']) ?>" class="btn btn-sm btn-outline-primary" title="Ubah"><i class="bi bi-pencil"></i></a>
                        <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus" data-bs-toggle="modal" data-bs-target="#modalHapus"
                                data-url="<?= site_url('aset/hapus/' . $a['id_aset']) ?>" data-nama="<?= esc($a['kode_aset'] . ' ' . $a['nama_aset']) ?>"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if (! $aset): ?><tr><td colspan="7" class="empty">Tidak ada aset yang cocok dengan pencarian.</td></tr><?php endif ?>
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center mt-3" style="font-size:12.5px;color:#6b7a8f">
            <?php $total = $pager->getTotal(); $awal = $total ? ($pager->getCurrentPage() - 1) * $pager->getPerPage() + 1 : 0; ?>
            <span>Menampilkan <?= $awal ?> sampai <?= $awal ? $awal + count($aset) - 1 : 0 ?> dari <?= $total ?> data</span>
            <?= $pager->links('default', 'bootstrap') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

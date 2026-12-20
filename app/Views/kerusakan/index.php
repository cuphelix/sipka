<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Daftar Kerusakan Aset</span>
        <a href="<?= site_url('kerusakan/tambah') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Kerusakan</a>
    </div>
    <div class="card-body pb-3">
        <form class="row g-2 mb-3" method="get">
            <div class="col-md-5"><div class="input-group input-group-sm"><span class="input-group-text"><i class="bi bi-search"></i></span>
                <input class="form-control" name="q" value="<?= esc($f['q']) ?>" placeholder="Cari nama aset, kode, atau jenis kerusakan..."></div></div>
            <div class="col-md-3"><select class="form-select form-select-sm" name="jenis" onchange="this.form.submit()">
                <option value="">Semua Jenis Kerusakan</option>
                <?php foreach (daftar_jenis_kerusakan() as $j): ?><option <?= $f['jenis'] === $j ? 'selected' : '' ?>><?= $j ?></option><?php endforeach ?>
            </select></div>
            <div class="col-md-2"><select class="form-select form-select-sm" name="bulan" aria-label="Bulan kerusakan" onchange="this.form.submit()">
                <option value="">Semua Bulan</option>
                <?php foreach ($daftarBulan as $b): ?><option value="<?= $b ?>" <?= $f['bulan'] === $b ? 'selected' : '' ?>><?= bulan_indo((int) substr($b, 5, 2)) . ' ' . substr($b, 0, 4) ?></option><?php endforeach ?>
            </select></div>
            <div class="col-md-2 d-flex gap-2"><button class="btn btn-outline-primary btn-sm flex-fill">Cari</button>
                <?php if ($f['q'] || $f['jenis'] || $f['bulan']): ?><a href="<?= site_url('kerusakan') ?>" class="btn btn-light border btn-sm" title="Reset filter"><i class="bi bi-x-lg"></i></a><?php endif ?></div>
        </form>

        <table class="table table-hover border">
            <thead><tr><th>No</th><th>Tanggal</th><th>Kode Aset</th><th>Nama Aset</th><th>Jenis</th><th>Deskripsi</th><th>Foto</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php $no = 1 + ($pager->getCurrentPage() - 1) * $pager->getPerPage(); ?>
            <?php foreach ($kerusakan as $r): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td class="text-nowrap"><?= tgl_indo($r['tanggal_kerusakan']) ?></td>
                    <td><?= esc($r['kode_aset']) ?></td>
                    <td><?= esc($r['nama_aset']) ?></td>
                    <td><?= esc($r['jenis_kerusakan']) ?></td>
                    <td><?= esc($r['deskripsi']) ?></td>
                    <td class="text-nowrap"><?= isset($foto[$r['id_kerusakan']]) ? '<i class="bi bi-image"></i> ' . count($foto[$r['id_kerusakan']]) : '<span class="text-muted">-</span>' ?></td>
                    <td class="text-nowrap">
                        <a href="<?= site_url('riwayat?aset=' . $r['id_aset']) ?>" class="btn btn-sm btn-outline-secondary" title="Riwayat aset"><i class="bi bi-clock-history"></i></a>
                        <a href="<?= site_url('kerusakan/ubah/' . $r['id_kerusakan']) ?>" class="btn btn-sm btn-outline-primary" title="Ubah"><i class="bi bi-pencil"></i></a>
                        <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus" data-bs-toggle="modal" data-bs-target="#modalHapus"
                                data-url="<?= site_url('kerusakan/hapus/' . $r['id_kerusakan']) ?>" data-nama="<?= esc('kerusakan ' . $r['nama_aset'] . ' tanggal ' . tgl_indo($r['tanggal_kerusakan'])) ?>"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
            <?php endforeach ?>
            <?php if (! $kerusakan): ?><tr><td colspan="8" class="empty">Tidak ada data kerusakan yang cocok.</td></tr><?php endif ?>
            </tbody>
        </table>

        <div class="d-flex justify-content-between align-items-center mt-3" style="font-size:12.5px;color:#6b7a8f">
            <?php $total = $pager->getTotal(); $awal = $total ? ($pager->getCurrentPage() - 1) * $pager->getPerPage() + 1 : 0; ?>
            <span>Menampilkan <?= $awal ?> sampai <?= $awal ? $awal + count($kerusakan) - 1 : 0 ?> dari <?= $total ?> data</span>
            <?= $pager->links('default', 'bootstrap') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

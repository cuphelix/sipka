<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Daftar Akun Pengguna</span>
        <a href="<?= site_url('pengguna/tambah') ?>" class="btn btn-primary btn-sm"><i class="bi bi-person-plus"></i> Tambah Akun Admin</a>
    </div>
    <div class="card-body pb-3">
        <table class="table table-hover border">
            <thead><tr><th>No</th><th>Nama</th><th>Username</th><th>Peran</th><th>Data Kerusakan Dicatat</th><th>Dibuat</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($pengguna as $i => $u): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= esc($u['nama']) ?><?= (int) $u['id_user'] === (int) session('id_user') ? ' <span class="text-muted">(Anda)</span>' : '' ?></td>
                    <td><?= esc($u['username']) ?></td>
                    <td><?= $u['role'] === 'superadmin' ? '<span class="badge bg-dark">Super Admin</span>' : '<span class="badge bg-primary">Admin</span>' ?></td>
                    <td><?= (int) $u['jumlah_catatan'] ?></td>
                    <td class="text-nowrap"><?= tgl_indo($u['created_at']) ?></td>
                    <td class="text-nowrap">
                        <a href="<?= site_url('pengguna/ubah/' . $u['id_user']) ?>" class="btn btn-sm btn-outline-primary" title="Ubah"><i class="bi bi-pencil"></i></a>
                        <?php if ($u['role'] !== 'superadmin'): ?>
                            <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus" data-bs-toggle="modal" data-bs-target="#modalHapus"
                                    data-url="<?= site_url('pengguna/hapus/' . $u['id_user']) ?>" data-nama="<?= esc('akun ' . $u['username']) ?>"><i class="bi bi-trash"></i></button>
                        <?php endif ?>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
        <div class="mt-3" style="font-size:12.5px;color:#6b7a8f"><i class="bi bi-info-circle me-1"></i> Akun yang sudah mencatat data kerusakan tidak dapat dihapus agar riwayat pencatatannya tetap utuh.</div>
    </div>
</div>
<?= $this->endSection() ?>

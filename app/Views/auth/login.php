<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | SIPKA</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/sipka.css') ?>">
</head>
<body>
<div class="d-flex align-items-center justify-content-center" style="min-height:100vh;background:linear-gradient(135deg,#1f2d3d,#2d4a6b)">
    <div class="card" style="width:400px;border:none;box-shadow:0 10px 30px rgba(0,0,0,.25)">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <div style="width:60px;height:60px;border-radius:14px;background:#0d6efd;color:#fff;font-size:28px;display:flex;align-items:center;justify-content:center;margin:0 auto 12px"><i class="bi bi-clipboard2-pulse"></i></div>
                <h4 class="fw-bold mb-1">SIPKA</h4>
                <div class="text-muted" style="font-size:13px">Sistem Informasi Pencatatan Kerusakan Aset<br>PT APACARI INTEGRASI INDONESIA</div>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger py-2" style="font-size:13px"><i class="bi bi-exclamation-triangle me-1"></i> <?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif ?>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success py-2" style="font-size:13px"><i class="bi bi-check-circle me-1"></i> <?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif ?>

            <form method="post" action="<?= site_url('login') ?>">
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="username">Username</label>
                    <div class="input-group"><span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input class="form-control" id="username" name="username" value="<?= esc(old('username')) ?>" autocomplete="username" autofocus></div>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password">Kata Sandi</label>
                    <div class="input-group"><span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" autocomplete="current-password"></div>
                </div>
                <button class="btn btn-primary w-100 py-2 fw-semibold"><i class="bi bi-box-arrow-in-right me-1"></i> Masuk</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>

<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<?php if ($errors): ?>
    <div class="alert alert-danger py-2" style="font-size:13px">
        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle me-1"></i> Data belum dapat disimpan:</div>
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $e): ?><li><?= esc($e) ?></li><?php endforeach ?>
        </ul>
    </div>
<?php endif ?>

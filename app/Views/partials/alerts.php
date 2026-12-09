<?php
$sukses = session()->getFlashdata('sukses') ?? session()->getFlashdata('success');
$error  = session()->getFlashdata('error');
$errors = session()->getFlashdata('errors');

$perluLengkapiProfil = is_string($error)
    && (stripos($error, 'profil') !== false || stripos($error, 'tanggal lahir') !== false);
?>

<?php if (! empty($sukses)): ?>
    <div class="alert alert-success alert-dismissible fade show lk-alert d-flex align-items-start gap-2 mb-4 no-print" role="status">
        <svg class="flex-shrink-0 mt-1" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"></circle>
            <path d="m9 12 2 2 4-4"></path>
        </svg>
        <div class="flex-grow-1">
            <?= esc((string) $sukses) ?>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup pemberitahuan"></button>
    </div>
<?php endif; ?>

<?php if (! empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show lk-alert d-flex align-items-start gap-2 mb-4 no-print" role="alert">
        <svg class="flex-shrink-0 mt-1" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="8" x2="12" y2="12"></line>
            <line x1="12" y1="16" x2="12.01" y2="16"></line>
        </svg>
        <div class="flex-grow-1">
            <div><?= esc((string) $error) ?></div>
            <?php if ($perluLengkapiProfil): ?>
                <div class="mt-2">
                    <a href="<?= site_url('profil') ?>" class="btn btn-sm btn-outline-danger">
                        Lengkapi Profil Sekarang
                    </a>
                </div>
            <?php endif; ?>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup peringatan"></button>
    </div>
<?php endif; ?>

<?php if (! empty($errors) && is_array($errors)): ?>
    <div class="alert alert-danger alert-dismissible fade show lk-alert mb-4 no-print" role="alert">
        <div class="d-flex align-items-start gap-2">
            <svg class="flex-shrink-0 mt-1" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <div class="flex-grow-1">
                <div class="fw-semibold mb-1">Periksa kembali data yang diisi:</div>
                <ul class="mb-0 ps-3 small">
                    <?php foreach ($errors as $pesanError): ?>
                        <li><?= esc((string) $pesanError) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup daftar kesalahan"></button>
        </div>
    </div>
<?php endif; ?>

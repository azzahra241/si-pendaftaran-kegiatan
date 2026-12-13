<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php
$activeMenu = 'peserta';
$p          = $peserta ?? [];
$log        = $riwayat ?? [];
$st         = strtolower((string) ($p['status'] ?? 'terdaftar'));
?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Detail Pendaftaran Peserta</h1>
        <p class="text-secondary small mb-0">No. BIB <span class="font-monospace fw-bold text-primary"><?= esc($p['no_bib'] ?? '-') ?></span> &middot; <?= esc($p['event_nama'] ?? '') ?></p>
    </div>

    <div class="d-flex gap-2">
        <?php if ($st === 'terdaftar'): ?>
            <button
                type="button"
                class="btn btn-outline-danger btn-sm fw-semibold"
                data-bs-toggle="modal"
                data-bs-target="#modalAdminBatalDetail"
            >
                Batalkan Pendaftaran
            </button>
        <?php endif; ?>
        <a href="<?= site_url('admin/peserta') ?>" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-lg-6">
        <div class="card lk-admin-card h-100 shadow-sm">
            <div class="card-body p-3 p-md-4">
                <h2 class="h6 fw-bold mb-3">Data Peserta</h2>
                <dl class="row small mb-0 g-2">
                    <dt class="col-5 text-secondary">Nama Lengkap</dt>
                    <dd class="col-7 fw-bold"><?= esc($p['peserta_nama'] ?? '-') ?></dd>
                    <dt class="col-5 text-secondary">Email</dt>
                    <dd class="col-7"><?= esc($p['email'] ?? '-') ?></dd>
                    <dt class="col-5 text-secondary">No. HP</dt>
                    <dd class="col-7"><?= esc($p['no_hp'] ?? '-') ?></dd>
                    <dt class="col-5 text-secondary">Jenis Kelamin</dt>
                    <dd class="col-7"><?= esc($p['jenis_kelamin'] ?? '-') ?></dd>
                    <dt class="col-5 text-secondary">Usia saat Event</dt>
                    <dd class="col-7 fw-semibold"><?= isset($p['usia']) && $p['usia'] !== null ? esc($p['usia']) . ' tahun' : '-' ?></dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card lk-admin-card h-100 shadow-sm">
            <div class="card-body p-3 p-md-4">
                <h2 class="h6 fw-bold mb-3">Detail Pendaftaran &amp; Kontak Darurat</h2>
                <dl class="row small mb-0 g-2">
                    <dt class="col-5 text-secondary">Kategori</dt>
                    <dd class="col-7 fw-bold"><?= esc($p['kategori_nama'] ?? '-') ?></dd>
                    <dt class="col-5 text-secondary">Ukuran Jersey</dt>
                    <dd class="col-7 fw-bold"><?= esc($p['ukuran_jersey'] ?? '-') ?></dd>
                    <dt class="col-5 text-secondary">Status</dt>
                    <dd class="col-7"><span class="badge rounded-pill lk-badge-open"><?= esc(ucfirst($st)) ?></span></dd>
                    <dt class="col-5 text-secondary">Kontak Darurat</dt>
                    <dd class="col-7"><?= esc($p['kontak_darurat_nama'] ?? '-') ?> (<?= esc($p['kontak_darurat_telp'] ?? '-') ?>)</dd>
                    <dt class="col-5 text-secondary">Nama Wali</dt>
                    <dd class="col-7"><?= ! empty($p['nama_wali']) ? esc($p['nama_wali']) : '-' ?></dd>
                </dl>
            </div>
        </div>
    </div>
</div>

<div class="card lk-admin-card shadow-sm">
    <div class="card-body p-3 p-md-4">
        <h2 class="h6 fw-bold mb-3">Riwayat Perubahan Status</h2>
        <div class="table-responsive border rounded-3">
            <table class="table table-sm mb-0 lk-admin-table">
                <thead>
                    <tr>
                        <th class="ps-3">Waktu</th>
                        <th>Status Lama</th>
                        <th>Status Baru</th>
                        <th>Diubah Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($log)): ?>
                        <tr><td colspan="4" class="text-center text-secondary py-3">Belum ada riwayat status.</td></tr>
                    <?php else: ?>
                        <?php foreach ($log as $item): ?>
                            <tr>
                                <td class="ps-3 font-monospace small"><?= esc($item['waktu'] ?? '-') ?></td>
                                <td><?= esc($item['status_lama'] ?? '-') ?></td>
                                <td class="fw-bold"><?= esc($item['status_baru'] ?? '-') ?></td>
                                <td><?= esc($item['diubah_oleh_nama'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($st === 'terdaftar'): ?>
<div class="modal fade" id="modalAdminBatalDetail" tabindex="-1" aria-labelledby="modalAdminBatalDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h2 class="modal-title h5 fw-bold" id="modalAdminBatalDetailLabel">Konfirmasi Pembatalan</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">
                    Anda akan membatalkan pendaftaran peserta <strong><?= esc($p['peserta_nama'] ?? '-') ?></strong>
                    (Nomor BIB <span class="font-monospace fw-bold"><?= esc($p['no_bib'] ?? '-') ?></span>).
                </p>
                <p class="small text-secondary mb-0">
                    Status peserta akan diubah menjadi dibatalkan dan kursi dikembalikan ke kuota kategori.
                </p>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Kembali</button>
                <form action="<?= site_url('admin/peserta/batal/' . ($p['id'] ?? 0)) ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger fw-semibold">Ya, Batalkan Pendaftaran</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?= $this->endSection() ?>

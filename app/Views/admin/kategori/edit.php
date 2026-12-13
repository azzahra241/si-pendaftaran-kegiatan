<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php
$activeMenu = 'kategori';
$kat        = $kategori ?? [];
$ev         = $event ?? [];
?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Edit Kategori Lari</h1>
        <p class="text-secondary small mb-0"><?= esc($ev['nama'] ?? '') ?></p>
    </div>
    <a href="<?= site_url('admin/event/' . ($ev['id'] ?? 1) . '/kategori') ?>" class="btn btn-outline-secondary btn-sm">&larr; Kembali</a>
</div>

<div class="card lk-admin-card shadow-sm">
    <div class="card-body p-3 p-md-4">
        <form action="<?= site_url('admin/kategori/update/' . ($kat['id'] ?? 1)) ?>" method="post">
            <?= csrf_field() ?>

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-4">
                    <label for="nama" class="form-label small fw-semibold">Nama Kategori *</label>
                    <input type="text" id="nama" name="nama" class="form-control" value="<?= old('nama', $kat['nama'] ?? '') ?>" required>
                </div>
                <div class="col-6 col-md-2">
                    <label for="jarak_km" class="form-label small fw-semibold">Jarak (KM) *</label>
                    <input type="number" step="0.1" id="jarak_km" name="jarak_km" class="form-control" value="<?= old('jarak_km', $kat['jarak_km'] ?? '') ?>" required>
                </div>
                <div class="col-6 col-md-2">
                    <label for="kuota" class="form-label small fw-semibold">Kuota *</label>
                    <input type="number" id="kuota" name="kuota" class="form-control" value="<?= old('kuota', $kat['kuota'] ?? '') ?>" required>
                </div>
                <div class="col-6 col-md-2">
                    <label for="usia_min" class="form-label small fw-semibold">Min. Usia *</label>
                    <input type="number" id="usia_min" name="usia_min" class="form-control" value="<?= old('usia_min', $kat['usia_min'] ?? '') ?>" required>
                </div>
                <div class="col-6 col-md-2">
                    <label for="bib_awal" class="form-label small fw-semibold">BIB Awal *</label>
                    <input type="number" id="bib_awal" name="bib_awal" class="form-control" value="<?= old('bib_awal', $kat['bib_awal'] ?? '') ?>" required>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="<?= site_url('admin/event/' . ($ev['id'] ?? 1) . '/kategori') ?>" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary fw-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>

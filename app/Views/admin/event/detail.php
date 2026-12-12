<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php
$activeMenu = 'event';
$adminName  = $adminName ?? (session()->get('nama') ?? 'Az-Zahra');
$eventData  = $event ?? [];
$katList    = $kategori ?? [];
?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1"><?= esc($eventData['nama'] ?? 'Detail Event') ?></h1>
        <p class="text-secondary small mb-0"><?= esc($eventData['penyelenggara'] ?? '') ?></p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="<?= site_url('admin/event/edit/' . ($eventData['id'] ?? 1)) ?>" class="btn btn-primary btn-sm fw-semibold">Edit Event</a>
        <a href="<?= site_url('admin/event/' . ($eventData['id'] ?? 1) . '/kategori') ?>" class="btn btn-outline-secondary btn-sm fw-semibold">Kelola Kategori</a>
        <a href="<?= site_url('admin/event') ?>" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
</div>

<div class="card lk-admin-card mb-4 shadow-sm">
    <div class="card-body p-3 p-md-4">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="small text-secondary">Tanggal Event</div>
                <div class="fw-bold"><?= ! empty($eventData['tanggal_event']) ? esc(date('d M Y, H:i', strtotime((string) $eventData['tanggal_event']))) : '-' ?></div>
            </div>
            <div class="col-md-4">
                <div class="small text-secondary">Batas Pendaftaran</div>
                <div class="fw-bold"><?= ! empty($eventData['batas_daftar']) ? esc(date('d M Y, H:i', strtotime((string) $eventData['batas_daftar']))) : '-' ?></div>
            </div>
            <div class="col-md-4">
                <div class="small text-secondary">Status</div>
                <span class="badge rounded-pill lk-badge-open"><?= esc(ucfirst((string) ($eventData['status'] ?? 'dibuka'))) ?></span>
            </div>
            <div class="col-12">
                <div class="small text-secondary">Lokasi</div>
                <div class="fw-semibold"><?= esc($eventData['lokasi'] ?? '-') ?></div>
            </div>
            <div class="col-12">
                <div class="small text-secondary">Deskripsi</div>
                <div class="text-secondary small"><?= esc($eventData['deskripsi'] ?? '-') ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card lk-admin-card shadow-sm">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h6 fw-bold mb-0">Kategori Lari</h2>
            <a href="<?= site_url('admin/event/' . ($eventData['id'] ?? 1) . '/kategori/tambah') ?>" class="btn btn-primary btn-sm">+ Tambah Kategori</a>
        </div>

        <div class="table-responsive border rounded-3">
            <table class="table table-hover mb-0 lk-admin-table">
                <thead>
                    <tr>
                        <th class="ps-3">Kategori</th>
                        <th>Jarak</th>
                        <th>Terisi / Kuota</th>
                        <th>Usia Min.</th>
                        <th>BIB Awal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($katList)): ?>
                        <tr><td colspan="5" class="text-center text-secondary py-3">Belum ada kategori lari.</td></tr>
                    <?php else: ?>
                        <?php foreach ($katList as $k): ?>
                            <tr>
                                <td class="ps-3 fw-bold"><?= esc($k['nama']) ?></td>
                                <td><?= esc((float) ($k['jarak_km'] ?? 0)) ?> KM</td>
                                <td class="fw-semibold"><?= esc($k['terisi'] ?? 0) ?> / <?= esc($k['kuota'] ?? 0) ?></td>
                                <td><?= esc($k['usia_min'] ?? 0) ?> thn</td>
                                <td class="font-monospace fw-semibold"><?= esc($k['bib_awal'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

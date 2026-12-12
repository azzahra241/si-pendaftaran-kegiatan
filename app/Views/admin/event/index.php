<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php
$activeMenu = 'event';
$adminName  = $adminName ?? (session()->get('nama') ?? 'Az-Zahra');
$filter     = $filter ?? ['status' => '', 'cari' => ''];
$eventList  = $events ?? [];
?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Kelola Event</h1>
        <p class="text-secondary small mb-0">Daftar seluruh event fun run beserta kuota dan status pendaftaran.</p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="lk-admin-pill"><?= esc($adminName) ?> &middot; Panitia</span>
        <a href="<?= site_url('admin/event/tambah') ?>" class="btn btn-primary btn-sm fw-semibold">
            + Buat Event
        </a>
    </div>
</div>

<div class="card lk-admin-card mb-4 shadow-sm">
    <div class="card-body p-3">
        <form action="<?= site_url('admin/event') ?>" method="get" class="row g-3 align-items-end">
            <div class="col-12 col-md-5">
                <label for="cari" class="form-label small fw-semibold text-secondary mb-1">Cari Event</label>
                <input type="text" id="cari" name="cari" class="form-control form-control-sm" placeholder="Nama event, penyelenggara, atau lokasi..." value="<?= esc($filter['cari'] ?? '') ?>">
            </div>

            <div class="col-6 col-md-4">
                <label for="status" class="form-label small fw-semibold text-secondary mb-1">Status</label>
                <select id="status" name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <?php foreach (($daftarStatus ?? ['draft', 'dibuka', 'ditutup', 'selesai']) as $st): ?>
                        <option value="<?= esc($st) ?>" <?= ($filter['status'] ?? '') === $st ? 'selected' : '' ?>>
                            <?= esc(ucfirst($st)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm fw-semibold flex-grow-1">Filter</button>
                <a href="<?= site_url('admin/event') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card lk-admin-card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 lk-admin-table">
            <thead>
                <tr>
                    <th class="ps-3">Event &amp; Penyelenggara</th>
                    <th>Tanggal &amp; Lokasi</th>
                    <th>Kuota Terisi</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($eventList)): ?>
                    <tr>
                        <td colspan="5" class="text-center text-secondary py-4">Belum ada data event.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($eventList as $ev): ?>
                        <tr>
                            <td class="ps-3">
                                <div class="fw-bold text-dark"><?= esc($ev['nama']) ?></div>
                                <div class="text-secondary small"><?= esc($ev['penyelenggara']) ?></div>
                            </td>
                            <td>
                                <div class="small fw-semibold"><?= esc(date('d M Y, H:i', strtotime((string) $ev['tanggal_event']))) ?></div>
                                <div class="text-secondary small"><?= esc($ev['lokasi']) ?></div>
                            </td>
                            <td class="fw-semibold">
                                <?= esc($ev['total_terisi'] ?? 0) ?> / <?= esc($ev['total_kuota'] ?? 0) ?>
                            </td>
                            <td>
                                <span class="badge rounded-pill lk-badge-open"><?= esc(ucfirst((string) ($ev['status'] ?? 'draft'))) ?></span>
                            </td>
                            <td class="text-end pe-3">
                                <div class="d-inline-flex gap-1">
                                    <a href="<?= site_url('admin/event/detail/' . $ev['id']) ?>" class="btn btn-outline-secondary btn-sm py-1 px-2" style="font-size: 0.76rem;">Detail</a>
                                    <a href="<?= site_url('admin/event/edit/' . $ev['id']) ?>" class="btn btn-primary btn-sm py-1 px-2" style="font-size: 0.76rem;">Edit</a>
                                    <a href="<?= site_url('admin/event/' . $ev['id'] . '/kategori') ?>" class="btn btn-outline-secondary btn-sm py-1 px-2" style="font-size: 0.76rem;">Kategori</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

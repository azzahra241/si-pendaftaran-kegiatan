<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php
$activeMenu = 'peserta';
$adminName  = $adminName ?? (session()->get('nama') ?? 'Az-Zahra');
$filter         = $filter ?? ['cari' => '', 'kategori_id' => '', 'status' => '', 'jersey' => ''];
$selectedJersey = strtoupper(trim((string) ($_GET['jersey'] ?? ($filter['jersey'] ?? ''))));
if (! in_array($selectedJersey, ['S', 'M', 'L', 'XL', 'XXL'], true)) {
    $selectedJersey = '';
}

$daftarPeserta = isset($peserta) ? $peserta : [
    ['id' => 1, 'no_bib' => '1001', 'peserta_nama' => 'Andi Wijaya', 'email' => 'andi.wijaya@gmail.com', 'no_hp' => '0812-8810-2201', 'kategori_nama' => '5KM', 'ukuran_jersey' => 'L', 'waktu_daftar' => '10 Des 2026', 'status' => 'terdaftar', 'perlu_wali' => false],
    ['id' => 2, 'no_bib' => '1002', 'peserta_nama' => 'Budi Santoso', 'email' => 'budi.santoso@smpn1.sch.id', 'no_hp' => '0813-1421-0987', 'kategori_nama' => '5KM', 'ukuran_jersey' => 'M', 'waktu_daftar' => '10 Des 2026', 'status' => 'terdaftar', 'perlu_wali' => true],
    ['id' => 3, 'no_bib' => '2001', 'peserta_nama' => 'Siti Rahmawati', 'email' => 'siti.rahma@mahasiswa.ac.id', 'no_hp' => '0856-9012-3344', 'kategori_nama' => '10KM', 'ukuran_jersey' => 'S', 'waktu_daftar' => '09 Des 2026', 'status' => 'hadir', 'perlu_wali' => false],
    ['id' => 4, 'no_bib' => '1003', 'peserta_nama' => 'Dewi Lestari', 'email' => 'dewi.lestari@yahoo.com', 'no_hp' => '0819-7730-1120', 'kategori_nama' => '5KM', 'ukuran_jersey' => 'M', 'waktu_daftar' => '09 Des 2026', 'status' => 'terdaftar', 'perlu_wali' => false],
    ['id' => 5, 'no_bib' => '2002', 'peserta_nama' => 'Rizky Ramadhan', 'email' => 'rizky.ramadhan@gmail.com', 'no_hp' => '0811-2290-4455', 'kategori_nama' => '10KM', 'ukuran_jersey' => 'XL', 'waktu_daftar' => '08 Des 2026', 'status' => 'hadir', 'perlu_wali' => false],
    ['id' => 6, 'no_bib' => '1004', 'peserta_nama' => 'Nadia Kartika', 'email' => 'nadia.kartika@mahasiswa.ac.id', 'no_hp' => '0812-7740-2190', 'kategori_nama' => '5KM', 'ukuran_jersey' => 'L', 'waktu_daftar' => '08 Des 2026', 'status' => 'hadir', 'perlu_wali' => false],
    ['id' => 7, 'no_bib' => '1003', 'peserta_nama' => 'Fajar Nugroho', 'email' => 'fajar.nugroho@gmail.com', 'no_hp' => '0821-5560-8832', 'kategori_nama' => '10KM', 'ukuran_jersey' => 'XXL', 'waktu_daftar' => '07 Des 2026', 'status' => 'dibatalkan', 'perlu_wali' => false],
    ['id' => 8, 'no_bib' => '1005', 'peserta_nama' => 'Putri Amelia', 'email' => 'putri.amelia@outlook.com', 'no_hp' => '0878-3341-9902', 'kategori_nama' => '5KM', 'ukuran_jersey' => 'S', 'waktu_daftar' => '07 Des 2026', 'status' => 'terdaftar', 'perlu_wali' => false],
    ['id' => 9, 'no_bib' => '2004', 'peserta_nama' => 'Bagas Pratama', 'email' => 'bagas.p@kantor.co.id', 'no_hp' => '0815-9982-1450', 'kategori_nama' => '10KM', 'ukuran_jersey' => 'L', 'waktu_daftar' => '06 Des 2026', 'status' => 'hadir', 'perlu_wali' => false],
    ['id' => 10, 'no_bib' => '1006', 'peserta_nama' => 'Tari Kusuma', 'email' => 'tari.kusuma@gmail.com', 'no_hp' => '0812-3008-1182', 'kategori_nama' => '5KM', 'ukuran_jersey' => 'M', 'waktu_daftar' => '06 Des 2026', 'status' => 'terdaftar', 'perlu_wali' => false],
];

if ($selectedJersey !== '') {
    $daftarPeserta = array_values(array_filter(
        $daftarPeserta,
        static fn ($r): bool => strtoupper((string) ($r['ukuran_jersey'] ?? '')) === $selectedJersey
    ));
}
?>

<!-- Top Header -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Daftar Peserta</h1>
        <p class="text-secondary small mb-0">Kelola data seluruh pendaftar LariKuy Fun Run 2026</p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="lk-admin-pill"><?= esc($adminName) ?> &middot; Panitia</span>
        <a href="<?= site_url('admin/checkin') ?>" class="btn btn-outline-secondary btn-sm fw-semibold">
            Check-in Race Pack
        </a>
        <a href="<?= site_url('admin/laporan/export') ?>" class="btn btn-primary btn-sm fw-semibold">
            Export CSV
        </a>
    </div>
</div>

<!-- Filter & Pencarian -->
<div class="card lk-admin-card mb-4 shadow-sm">
    <div class="card-body p-3">
        <form action="<?= site_url('admin/peserta') ?>" method="get" class="row g-3 align-items-end">
            <div class="col-12 col-lg-3">
                <label for="event_id" class="form-label small fw-semibold text-secondary mb-1">Event</label>
                <select id="event_id" name="event_id" class="form-select form-select-sm">
                    <option value="">Semua Event</option>
                    <?php if (! empty($events)): ?>
                        <?php foreach ($events as $ev): ?>
                            <option value="<?= esc($ev['id']) ?>" <?= (string) ($filter['event_id'] ?? '') === (string) $ev['id'] ? 'selected' : '' ?>>
                                <?= esc($ev['nama']) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="col-12 col-lg-3">
                <label for="cari" class="form-label small fw-semibold text-secondary mb-1">Cari Peserta</label>
                <input
                    type="text"
                    id="cari"
                    name="cari"
                    class="form-control form-control-sm"
                    placeholder="Nama, No. BIB, atau Email"
                    value="<?= esc($filter['cari'] ?? '') ?>"
                >
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <label for="kategori_id" class="form-label small fw-semibold text-secondary mb-1">Kategori</label>
                <select id="kategori_id" name="kategori_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    <?php if (! empty($kategori)): ?>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= esc($k['id']) ?>" <?= (string) ($filter['kategori_id'] ?? '') === (string) $k['id'] ? 'selected' : '' ?>>
                                <?= esc($k['nama']) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <option value="1">5KM</option>
                        <option value="2">10KM</option>
                    <?php endif; ?>
                </select>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <label for="status" class="form-label small fw-semibold text-secondary mb-1">Status</label>
                <select id="status" name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="terdaftar" <?= ($filter['status'] ?? '') === 'terdaftar' ? 'selected' : '' ?>>Terdaftar</option>
                    <option value="hadir" <?= ($filter['status'] ?? '') === 'hadir' ? 'selected' : '' ?>>Hadir</option>
                    <option value="dibatalkan" <?= ($filter['status'] ?? '') === 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                </select>
            </div>

            <div class="col-12 col-md-4 col-lg-3">
                <label for="jersey" class="form-label small fw-semibold text-secondary mb-1">Ukuran Jersey</label>
                <div class="d-flex gap-2">
                    <select id="jersey" name="jersey" class="form-select form-select-sm">
                        <option value="">Semua Ukuran</option>
                        <?php foreach (['S', 'M', 'L', 'XL', 'XXL'] as $sz): ?>
                            <option value="<?= $sz ?>" <?= $selectedJersey === $sz ? 'selected' : '' ?>><?= $sz ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold px-3">Filter</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Daftar Peserta -->
<div class="card lk-admin-card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 lk-admin-table">
            <thead>
                <tr>
                    <th class="ps-3">No. BIB</th>
                    <th>Peserta</th>
                    <th>Kategori</th>
                    <th>Jersey</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($daftarPeserta === []): ?>
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-4">
                            Belum ada peserta untuk filter yang dipilih.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarPeserta as $row): ?>
                    <?php
                    $st        = strtolower((string) ($row['status'] ?? 'terdaftar'));
                    $perluWali = ! empty($row['perlu_wali']) || ! empty($row['nama_wali']);
                    ?>
                    <tr>
                        <td class="ps-3 fw-bold text-primary font-monospace"><?= esc($row['no_bib'] ?? '-') ?></td>
                        <td>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="fw-bold text-dark"><?= esc($row['peserta_nama'] ?? '-') ?></span>
                                <?php if ($perluWali): ?>
                                    <span class="badge rounded-pill lk-badge-wali" style="font-size: 0.7rem;">&lt;17 thn - Wali</span>
                                <?php endif; ?>
                            </div>
                            <div class="text-secondary" style="font-size: 0.76rem;">
                                <?= esc($row['email'] ?? '-') ?> &middot; <?= esc($row['no_hp'] ?? '-') ?>
                            </div>
                        </td>
                        <td class="fw-semibold"><?= esc($row['kategori_nama'] ?? '-') ?></td>
                        <td class="fw-semibold"><?= esc($row['ukuran_jersey'] ?? '-') ?></td>
                        <td class="text-dark small"><?= esc($row['waktu_daftar'] ?? '-') ?></td>
                        <td>
                            <?php if ($st === 'hadir'): ?>
                                <span class="badge rounded-pill lk-badge-open">Hadir</span>
                            <?php elseif ($st === 'dibatalkan'): ?>
                                <span class="badge rounded-pill lk-badge-cancelled">Dibatalkan</span>
                            <?php else: ?>
                                <span class="badge rounded-pill lk-badge-registered">Terdaftar</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end pe-3">
                            <div class="d-inline-flex align-items-center gap-1">
                                <a href="<?= site_url('admin/peserta/detail/' . ($row['id'] ?? 1)) ?>" class="btn btn-outline-secondary btn-sm py-1 px-2" style="font-size: 0.76rem;">
                                    Detail
                                </a>
                                <?php if ($st === 'terdaftar'): ?>
                                    <form action="<?= site_url('admin/checkin/proses') ?>" method="post" class="d-inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="pendaftaran_id" value="<?= esc($row['id'] ?? 1) ?>">
                                        <button type="submit" class="btn btn-primary btn-sm py-1 px-2" style="font-size: 0.76rem;">
                                            Tandai Hadir
                                        </button>
                                    </form>
                                    <button
                                        type="button"
                                        class="btn btn-outline-danger btn-sm py-1 px-2"
                                        style="font-size: 0.76rem;"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalAdminBatalPeserta"
                                        data-batal-url="<?= esc(site_url('admin/peserta/batal/' . ($row['id'] ?? 1))) ?>"
                                        data-peserta-nama="<?= esc($row['peserta_nama'] ?? '-') ?>"
                                        data-no-bib="<?= esc($row['no_bib'] ?? '-') ?>"
                                    >
                                        Batalkan
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white border-top d-flex flex-wrap align-items-center justify-content-between gap-2 py-3 px-3">
        <span class="text-secondary small">
            <?php if ($daftarPeserta === []): ?>
                Menampilkan 0 peserta
            <?php else: ?>
                Menampilkan 1&ndash;<?= count($daftarPeserta) ?> dari <?= count($daftarPeserta) ?> peserta
            <?php endif; ?>
        </span>
    </div>
</div>

<!-- Modal Konfirmasi Pembatalan Peserta (Bootstrap 5.3) -->
<div class="modal fade" id="modalAdminBatalPeserta" tabindex="-1" aria-labelledby="modalAdminBatalPesertaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h2 class="modal-title h5 fw-bold" id="modalAdminBatalPesertaLabel">Konfirmasi Pembatalan</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">
                    Anda akan membatalkan pendaftaran peserta <strong id="modalAdminBatalNama">-</strong>
                    (Nomor BIB <span class="font-monospace fw-bold" id="modalAdminBatalBib">-</span>).
                </p>
                <p class="small text-secondary mb-0">
                    Status peserta akan diubah menjadi dibatalkan dan kursi dikembalikan ke kuota kategori.
                </p>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Kembali</button>
                <form id="formAdminBatalPeserta" method="post" action="">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger fw-semibold">Ya, Batalkan Pendaftaran</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('modalAdminBatalPeserta');
    if (!modalEl) return;
    modalEl.addEventListener('show.bs.modal', function (event) {
        var btn = event.relatedTarget;
        if (!btn) return;
        document.getElementById('formAdminBatalPeserta').action = btn.getAttribute('data-batal-url') || '';
        document.getElementById('modalAdminBatalNama').textContent = btn.getAttribute('data-peserta-nama') || '-';
        document.getElementById('modalAdminBatalBib').textContent = btn.getAttribute('data-no-bib') || '-';
    });
});
</script>

<?= $this->endSection() ?>

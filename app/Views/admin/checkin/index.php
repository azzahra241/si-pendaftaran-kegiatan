<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php
$activeMenu = 'checkin';
$adminName  = $adminName ?? (session()->get('nama') ?? 'Az-Zahra');
$filter     = $filter ?? ['event_id' => 1, 'kategori_id' => '', 'cari' => ''];

$eventList = $events ?? [
    ['id' => 1, 'nama' => 'LariKuy Fun Run 2026'],
];

$totalAktif   = (int) ($ringkasan['total_aktif'] ?? 420);
$belumCheckin = (int) ($ringkasan['belum_checkin'] ?? 270);
$sudahCheckin = (int) ($ringkasan['sudah_checkin'] ?? 150);

$daftarPeserta = isset($peserta) ? $peserta : [
    ['id' => 1, 'no_bib' => '1001', 'peserta_nama' => 'Andi Wijaya', 'email' => 'andi.wijaya@gmail.com', 'no_hp' => '0812-8810-2201', 'kategori_nama' => '5KM', 'ukuran_jersey' => 'L', 'status' => 'terdaftar', 'waktu_checkin' => null, 'nama_wali' => null],
    ['id' => 2, 'no_bib' => '1002', 'peserta_nama' => 'Budi Santoso', 'email' => 'budi.santoso@smpn1.sch.id', 'no_hp' => '0813-1421-0987', 'kategori_nama' => '5KM', 'ukuran_jersey' => 'M', 'status' => 'terdaftar', 'waktu_checkin' => null, 'nama_wali' => 'Ratna Dewi'],
    ['id' => 3, 'no_bib' => '2001', 'peserta_nama' => 'Siti Rahmawati', 'email' => 'siti.rahma@mahasiswa.ac.id', 'no_hp' => '0856-9012-3344', 'kategori_nama' => '10KM', 'ukuran_jersey' => 'S', 'status' => 'hadir', 'waktu_checkin' => '2026-12-19 08:42:00', 'nama_wali' => null],
    ['id' => 4, 'no_bib' => '1003', 'peserta_nama' => 'Dewi Lestari', 'email' => 'dewi.lestari@yahoo.com', 'no_hp' => '0819-7730-1120', 'kategori_nama' => '5KM', 'ukuran_jersey' => 'M', 'status' => 'terdaftar', 'waktu_checkin' => null, 'nama_wali' => null],
    ['id' => 5, 'no_bib' => '2002', 'peserta_nama' => 'Rizky Ramadhan', 'email' => 'rizky.ramadhan@gmail.com', 'no_hp' => '0811-2290-4455', 'kategori_nama' => '10KM', 'ukuran_jersey' => 'XL', 'status' => 'hadir', 'waktu_checkin' => '2026-12-19 10:15:00', 'nama_wali' => null],
    ['id' => 6, 'no_bib' => '1004', 'peserta_nama' => 'Nadia Kartika', 'email' => 'nadia.kartika@mahasiswa.ac.id', 'no_hp' => '0812-7740-2190', 'kategori_nama' => '5KM', 'ukuran_jersey' => 'L', 'status' => 'hadir', 'waktu_checkin' => '2026-12-19 11:05:00', 'nama_wali' => 'Budi Santoso'],
    ['id' => 7, 'no_bib' => '1005', 'peserta_nama' => 'Putri Amelia', 'email' => 'putri.amelia@outlook.com', 'no_hp' => '0878-3341-9902', 'kategori_nama' => '5KM', 'ukuran_jersey' => 'S', 'status' => 'terdaftar', 'waktu_checkin' => null, 'nama_wali' => null],
];
?>

<!-- Top Header -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Check-in Race Pack</h1>
        <p class="text-secondary small mb-0">Verifikasi pengambilan race pack peserta berdasarkan nomor BIB atau daftar hadir.</p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="lk-admin-pill"><?= esc($adminName) ?> &middot; Panitia</span>
        <a href="<?= site_url('admin/peserta') ?>" class="btn btn-outline-secondary btn-sm fw-semibold">
            Daftar Peserta
        </a>
    </div>
</div>

<!-- 3 Kartu Ringkasan -->
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card lk-admin-card h-100 shadow-sm">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-secondary">Total Pendaftar Aktif</span>
                    <span class="lk-admin-stat-icon" aria-hidden="true">&#9787;</span>
                </div>
                <div class="h3 fw-bold text-dark mb-1"><?= esc($totalAktif) ?></div>
                <div class="text-secondary" style="font-size: 0.75rem;">peserta aktif terverifikasi</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card lk-admin-card h-100 shadow-sm">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-secondary">Belum Check-in</span>
                    <span class="lk-admin-stat-icon" aria-hidden="true">&#9716;</span>
                </div>
                <div class="h3 fw-bold text-dark mb-1"><?= esc($belumCheckin) ?></div>
                <div class="text-secondary" style="font-size: 0.75rem;">status terdaftar</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card lk-admin-card h-100 shadow-sm">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-secondary">Sudah Check-in</span>
                    <span class="lk-admin-stat-icon" aria-hidden="true">&#10003;</span>
                </div>
                <div class="h3 fw-bold text-primary mb-1"><?= esc($sudahCheckin) ?></div>
                <div class="text-secondary" style="font-size: 0.75rem;">status hadir / race pack diambil</div>
            </div>
        </div>
    </div>
</div>

<!-- Check-in Cepat Nomor BIB -->
<div class="card lk-admin-card mb-4 shadow-sm">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <h2 class="h6 fw-bold text-dark mb-0">Check-in Cepat Nomor BIB</h2>
            <span class="text-secondary" style="font-size: 0.78rem;">Ketik atau pindai nomor BIB untuk proses instan</span>
        </div>

        <form action="<?= site_url('admin/checkin/proses') ?>" method="post" class="row g-3 align-items-end">
            <?= csrf_field() ?>

            <div class="col-12 col-md-4">
                <label for="quick_event_id" class="form-label small fw-semibold text-secondary mb-1">Pilih Event</label>
                <select id="quick_event_id" name="event_id" class="form-select" required>
                    <?php foreach ($eventList as $ev): ?>
                        <option value="<?= esc($ev['id']) ?>" <?= (string) ($filter['event_id'] ?? '') === (string) $ev['id'] ? 'selected' : '' ?>>
                            <?= esc($ev['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 col-md-5">
                <label for="no_bib" class="form-label small fw-semibold text-secondary mb-1">Nomor BIB</label>
                <input
                    type="text"
                    id="no_bib"
                    name="no_bib"
                    class="form-control"
                    placeholder="Masukkan Nomor BIB (contoh: 1001)"
                    required
                >
            </div>

            <div class="col-12 col-md-3">
                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                    Proses Check-in
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Filter & Tabel Check-in -->
<div class="card lk-admin-card shadow-sm">
    <div class="card-body p-3 border-bottom">
        <form action="<?= site_url('admin/checkin') ?>" method="get" class="row g-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="event_id" class="form-label small fw-semibold text-secondary mb-1">Event</label>
                <select id="event_id" name="event_id" class="form-select form-select-sm">
                    <option value="">Semua Event</option>
                    <?php foreach ($eventList as $ev): ?>
                        <option value="<?= esc($ev['id']) ?>" <?= (string) ($filter['event_id'] ?? '') === (string) $ev['id'] ? 'selected' : '' ?>>
                            <?= esc($ev['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-3">
                <label for="kategori_id" class="form-label small fw-semibold text-secondary mb-1">Kategori</label>
                <select id="kategori_id" name="kategori_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    <?php if (! empty($kategori)): ?>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= esc($k['id']) ?>" <?= (string) ($filter['kategori_id'] ?? '') === (string) $k['id'] ? 'selected' : '' ?>>
                                <?= esc($k['nama']) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div class="col-6 col-md-5">
                <label for="cari" class="form-label small fw-semibold text-secondary mb-1">Pencarian</label>
                <div class="d-flex gap-2">
                    <input
                        type="text"
                        id="cari"
                        name="cari"
                        class="form-control form-control-sm"
                        placeholder="Cari nama peserta atau nomor BIB..."
                        value="<?= esc($filter['cari'] ?? '') ?>"
                    >
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold px-3">Cari</button>
                </div>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0 lk-admin-table">
            <thead>
                <tr>
                    <th class="ps-3">No. BIB</th>
                    <th>Peserta</th>
                    <th>Kategori</th>
                    <th>Jersey</th>
                    <th>Status</th>
                    <th>Waktu Check-in</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftarPeserta)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-4">Tidak ada peserta aktif yang sesuai filter.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarPeserta as $row): ?>
                        <?php
                        $st        = strtolower((string) ($row['status'] ?? 'terdaftar'));
                        $sudah     = $st === 'hadir';
                        $perluWali = ! empty($row['nama_wali']);
                        ?>
                        <tr>
                            <td class="ps-3 fw-bold text-primary font-monospace"><?= esc($row['no_bib'] ?? '-') ?></td>
                            <td>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span class="fw-bold text-dark"><?= esc($row['peserta_nama'] ?? '-') ?></span>
                                    <?php if ($perluWali): ?>
                                        <span class="badge rounded-pill lk-badge-wali" style="font-size: 0.7rem;">Wali (&lt;17 thn)</span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-secondary" style="font-size: 0.76rem;">
                                    <?= esc($row['email'] ?? '-') ?> &middot; <?= esc($row['no_hp'] ?? '-') ?>
                                </div>
                            </td>
                            <td class="fw-semibold"><?= esc($row['kategori_nama'] ?? '-') ?></td>
                            <td class="fw-semibold"><?= esc($row['ukuran_jersey'] ?? '-') ?></td>
                            <td>
                                <?php if ($sudah): ?>
                                    <span class="badge rounded-pill lk-badge-open">Sudah Check-in</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill lk-badge-registered">Belum Check-in</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-secondary small">
                                <?= ! empty($row['waktu_checkin']) ? esc(date('d M Y, H:i', strtotime((string) $row['waktu_checkin']))) : '-' ?>
                            </td>
                            <td class="text-end pe-3">
                                <?php if ($sudah): ?>
                                    <button
                                        type="button"
                                        class="btn btn-outline-danger btn-sm py-1 px-2"
                                        style="font-size: 0.76rem;"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalAdminBatalCheckin"
                                        data-batal-url="<?= esc(site_url('admin/checkin/batal/' . ($row['id'] ?? 0))) ?>"
                                        data-peserta-nama="<?= esc($row['peserta_nama'] ?? '-') ?>"
                                        data-no-bib="<?= esc($row['no_bib'] ?? '-') ?>"
                                    >
                                        Batal Check-in
                                    </button>
                                <?php elseif ($perluWali): ?>
                                    <button
                                        type="button"
                                        class="btn btn-primary btn-sm py-1 px-3"
                                        style="font-size: 0.76rem;"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalAdminCheckinWali"
                                        data-pendaftaran-id="<?= esc($row['id'] ?? 0) ?>"
                                        data-peserta-nama="<?= esc($row['peserta_nama'] ?? '-') ?>"
                                        data-no-bib="<?= esc($row['no_bib'] ?? '-') ?>"
                                        data-nama-wali="<?= esc($row['nama_wali'] ?? '-') ?>"
                                    >
                                        Check-in
                                    </button>
                                <?php else: ?>
                                    <form action="<?= site_url('admin/checkin/proses') ?>" method="post" class="d-inline">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="pendaftaran_id" value="<?= esc($row['id'] ?? 0) ?>">
                                        <button type="submit" class="btn btn-primary btn-sm py-1 px-3" style="font-size: 0.76rem;">
                                            Check-in
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white border-top d-flex flex-wrap align-items-center justify-content-between gap-2 py-3 px-3">
        <span class="text-secondary small">Menampilkan <?= count($daftarPeserta) ?> peserta</span>
        <a href="<?= site_url('admin/peserta') ?>" class="text-decoration-none fw-semibold small text-primary">
            Lihat seluruh peserta &rarr;
        </a>
    </div>
</div>

<!-- Modal Konfirmasi Check-in Peserta < 17 Tahun (Bootstrap 5.3) -->
<div class="modal fade" id="modalAdminCheckinWali" tabindex="-1" aria-labelledby="modalAdminCheckinWaliLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h2 class="modal-title h5 fw-bold" id="modalAdminCheckinWaliLabel">Verifikasi Peserta di Bawah 17 Tahun</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">
                    Peserta <strong id="modalWaliNama">-</strong> (Nomor BIB <span class="font-monospace fw-bold" id="modalWaliBib">-</span>) berusia di bawah 17 tahun.
                </p>
                <div class="alert alert-warning py-2 px-3 small mb-2">
                    <strong>Wali terdaftar:</strong> <span id="modalWaliOrangTua">-</span><br>
                    Pastikan peserta telah menyerahkan <strong>surat izin orang tua bertanda tangan secara fisik</strong> sebelum menandai check-in hadir.
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="<?= site_url('admin/checkin/proses') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="pendaftaran_id" id="modalWaliPendaftaranId" value="">
                    <button type="submit" class="btn btn-primary fw-semibold">Berkas Lengkap, Tandai Hadir</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Batal Check-in (Bootstrap 5.3) -->
<div class="modal fade" id="modalAdminBatalCheckin" tabindex="-1" aria-labelledby="modalAdminBatalCheckinLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h2 class="modal-title h5 fw-bold" id="modalAdminBatalCheckinLabel">Konfirmasi Batal Check-in</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup dialog"></button>
            </div>
            <div class="modal-body">
                <p class="mb-2">
                    Anda akan membatalkan status check-in untuk <strong id="modalBatalCheckinNama">-</strong>
                    (Nomor BIB <span class="font-monospace fw-bold" id="modalBatalCheckinBib">-</span>).
                </p>
                <p class="small text-secondary mb-0">
                    Status peserta akan dikembalikan menjadi Terdaftar (belum mengambil race pack).
                </p>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Kembali</button>
                <form id="formAdminBatalCheckin" method="post" action="">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger fw-semibold">Ya, Batalkan Check-in</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalWali = document.getElementById('modalAdminCheckinWali');
    if (modalWali) {
        modalWali.addEventListener('show.bs.modal', function (event) {
            var btn = event.relatedTarget;
            if (!btn) return;
            document.getElementById('modalWaliPendaftaranId').value = btn.getAttribute('data-pendaftaran-id') || '';
            document.getElementById('modalWaliNama').textContent = btn.getAttribute('data-peserta-nama') || '-';
            document.getElementById('modalWaliBib').textContent = btn.getAttribute('data-no-bib') || '-';
            document.getElementById('modalWaliOrangTua').textContent = btn.getAttribute('data-nama-wali') || '-';
        });
    }

    var modalBatal = document.getElementById('modalAdminBatalCheckin');
    if (modalBatal) {
        modalBatal.addEventListener('show.bs.modal', function (event) {
            var btn = event.relatedTarget;
            if (!btn) return;
            document.getElementById('formAdminBatalCheckin').action = btn.getAttribute('data-batal-url') || '';
            document.getElementById('modalBatalCheckinNama').textContent = btn.getAttribute('data-peserta-nama') || '-';
            document.getElementById('modalBatalCheckinBib').textContent = btn.getAttribute('data-no-bib') || '-';
        });
    }
});
</script>

<?= $this->endSection() ?>

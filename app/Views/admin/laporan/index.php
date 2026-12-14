<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php
$activeMenu = 'laporan';
$adminName  = $adminName ?? (session()->get('nama') ?? 'Az-Zahra');
$filter     = $filter ?? ['event_id' => null, 'kategori_id' => null, 'status' => '', 'cari' => ''];
$eventList  = $events ?? [['id' => 1, 'nama' => 'LariKuy Fun Run 2026']];

$exportQuery = http_build_query(array_filter([
    'event_id'    => $filter['event_id'] ?? null,
    'kategori_id' => $filter['kategori_id'] ?? null,
    'status'      => $filter['status'] ?? '',
    'cari'        => $filter['cari'] ?? '',
], static fn ($v) => $v !== null && $v !== ''));
$exportUrl = site_url('admin/laporan/export') . ($exportQuery !== '' ? '?' . $exportQuery : '');

$listRekapKategori = isset($rekapKategori) ? $rekapKategori : [
    ['nama' => '5KM', 'kuota' => 300, 'total_terdaftar' => 210, 'total_hadir' => 78, 'total_dibatalkan' => 5, 'sisa_kuota' => 90],
    ['nama' => '10KM', 'kuota' => 500, 'total_terdaftar' => 210, 'total_hadir' => 72, 'total_dibatalkan' => 7, 'sisa_kuota' => 290],
];

$totalKuotaKat  = 0;
$totalDaftarKat = 0;
$totalHadirKat  = 0;
$totalBatalKat  = 0;
$totalSisaKat   = 0;
foreach ($listRekapKategori as $rk) {
    $totalKuotaKat  += (int) ($rk['kuota'] ?? 0);
    $totalDaftarKat += (int) ($rk['total_terdaftar'] ?? $rk['terdaftar'] ?? 0);
    $totalHadirKat  += (int) ($rk['total_hadir'] ?? $rk['hadir'] ?? 0);
    $totalBatalKat  += (int) ($rk['total_dibatalkan'] ?? $rk['dibatalkan'] ?? 0);
    $totalSisaKat   += (int) ($rk['sisa_kuota'] ?? 0);
}
$totalPersenKat = $totalKuotaKat > 0 ? (int) round((($totalKuotaKat - $totalSisaKat) / $totalKuotaKat) * 100) : 0;

$listJersey = ['S' => 65, 'M' => 140, 'L' => 120, 'XL' => 70, 'XXL' => 25];
if (isset($rekapJersey) && is_array($rekapJersey)) {
    $listJersey = ['S' => 0, 'M' => 0, 'L' => 0, 'XL' => 0, 'XXL' => 0];
    foreach ($rekapJersey as $key => $val) {
        if (is_array($val)) {
            $uk = strtoupper((string) ($val['ukuran_jersey'] ?? $val['ukuran'] ?? ''));
            if (isset($listJersey[$uk])) {
                $listJersey[$uk] = (int) ($val['total'] ?? $val['jumlah'] ?? 0);
            }
        } else {
            $uk = strtoupper((string) $key);
            if (isset($listJersey[$uk])) {
                $listJersey[$uk] = (int) $val;
            }
        }
    }
}
$maxJersey   = max(1, max($listJersey));
$totalJersey = array_sum($listJersey);

$listDetail = isset($detailPeserta) ? $detailPeserta : [
    ['no_bib' => '1001', 'peserta_nama' => 'Andi Wijaya', 'email' => 'andi.wijaya@gmail.com', 'event_nama' => 'LariKuy Fun Run 2026', 'kategori_nama' => '5KM', 'usia' => 24, 'ukuran_jersey' => 'L', 'nama_wali' => null, 'status' => 'terdaftar', 'waktu_daftar' => '2026-12-10 08:15:00', 'waktu_checkin' => null],
    ['no_bib' => '1002', 'peserta_nama' => 'Budi Santoso', 'email' => 'budi.santoso@smpn1.sch.id', 'event_nama' => 'LariKuy Fun Run 2026', 'kategori_nama' => '5KM', 'usia' => 15, 'ukuran_jersey' => 'M', 'nama_wali' => 'Ratna Dewi', 'status' => 'terdaftar', 'waktu_daftar' => '2026-12-10 09:04:00', 'waktu_checkin' => null],
    ['no_bib' => '2001', 'peserta_nama' => 'Siti Rahmawati', 'email' => 'siti.rahma@mahasiswa.ac.id', 'event_nama' => 'LariKuy Fun Run 2026', 'kategori_nama' => '10KM', 'usia' => 21, 'ukuran_jersey' => 'S', 'nama_wali' => null, 'status' => 'hadir', 'waktu_daftar' => '2026-12-09 14:22:00', 'waktu_checkin' => '2026-12-19 08:42:00'],
    ['no_bib' => '2002', 'peserta_nama' => 'Rizky Ramadhan', 'email' => 'rizky.ramadhan@gmail.com', 'event_nama' => 'LariKuy Fun Run 2026', 'kategori_nama' => '10KM', 'usia' => 29, 'ukuran_jersey' => 'XL', 'nama_wali' => null, 'status' => 'hadir', 'waktu_daftar' => '2026-12-08 11:10:00', 'waktu_checkin' => '2026-12-19 10:15:00'],
    ['no_bib' => '1003', 'peserta_nama' => 'Fajar Nugroho', 'email' => 'fajar.nugroho@gmail.com', 'event_nama' => 'LariKuy Fun Run 2026', 'kategori_nama' => '10KM', 'usia' => 31, 'ukuran_jersey' => 'XXL', 'nama_wali' => null, 'status' => 'dibatalkan', 'waktu_daftar' => '2026-12-07 16:40:00', 'waktu_checkin' => null],
    ['no_bib' => '1004', 'peserta_nama' => 'Nadia Kartika', 'email' => 'nadia.kartika@mahasiswa.ac.id', 'event_nama' => 'LariKuy Fun Run 2026', 'kategori_nama' => '5KM', 'usia' => 16, 'ukuran_jersey' => 'L', 'nama_wali' => 'Budi Santoso', 'status' => 'hadir', 'waktu_daftar' => '2026-12-08 13:50:00', 'waktu_checkin' => '2026-12-19 11:05:00'],
];
?>

<!-- Top Header -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-1">Laporan</h1>
        <p class="text-secondary small mb-0">Rekapitulasi peserta, sisa kuota, distribusi jersey, dan export data CSV.</p>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2 lk-no-print">
        <span class="lk-admin-pill"><?= esc($adminName) ?> &middot; Panitia</span>
        <button type="button" class="btn btn-outline-secondary btn-sm fw-semibold" onclick="window.print()">
            Cetak / PDF
        </button>
        <a href="<?= esc($exportUrl) ?>" class="btn btn-primary btn-sm fw-semibold">
            Export CSV
        </a>
    </div>
</div>

<!-- Filter Laporan -->
<div class="card lk-admin-card mb-4 shadow-sm lk-no-print">
    <div class="card-body p-3">
        <form action="<?= site_url('admin/laporan') ?>" method="get" class="row g-3 align-items-end">
            <div class="col-12 col-md-3">
                <label for="event_id" class="form-label small fw-semibold text-secondary mb-1">Pilih Event</label>
                <select id="event_id" name="event_id" class="form-select form-select-sm">
                    <option value="">Semua Event</option>
                    <?php foreach ($eventList as $ev): ?>
                        <option value="<?= esc($ev['id']) ?>" <?= (string) ($filter['event_id'] ?? '') === (string) $ev['id'] ? 'selected' : '' ?>>
                            <?= esc($ev['nama']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-6 col-md-2">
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

            <div class="col-6 col-md-2">
                <label for="status" class="form-label small fw-semibold text-secondary mb-1">Status</label>
                <select id="status" name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="terdaftar" <?= ($filter['status'] ?? '') === 'terdaftar' ? 'selected' : '' ?>>Terdaftar</option>
                    <option value="hadir" <?= ($filter['status'] ?? '') === 'hadir' ? 'selected' : '' ?>>Hadir</option>
                    <option value="dibatalkan" <?= ($filter['status'] ?? '') === 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                </select>
            </div>

            <div class="col-12 col-md-5">
                <label for="cari" class="form-label small fw-semibold text-secondary mb-1">Pencarian</label>
                <div class="d-flex gap-2">
                    <input
                        type="text"
                        id="cari"
                        name="cari"
                        class="form-control form-control-sm"
                        placeholder="Cari nama, email, atau nomor BIB..."
                        value="<?= esc($filter['cari'] ?? '') ?>"
                    >
                    <button type="submit" class="btn btn-primary btn-sm fw-semibold px-3 text-nowrap">Terapkan Filter</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Rekapitulasi Kategori & Ukuran Jersey -->
<div class="row g-3 mb-4">
    <div class="col-12 col-lg-7">
        <div class="card lk-admin-card h-100 shadow-sm">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h6 fw-bold text-dark mb-0">Rekapitulasi Kategori</h2>
                    <span class="lk-admin-pill">Total <?= esc($totalKuotaKat) ?> Kuota</span>
                </div>

                <div class="table-responsive border rounded-3">
                    <table class="table table-hover mb-0 lk-admin-table">
                        <thead>
                            <tr>
                                <th class="ps-3">Kategori</th>
                                <th>Kuota</th>
                                <th>Terdaftar</th>
                                <th>Hadir</th>
                                <th>Dibatalkan</th>
                                <th>Sisa Kuota</th>
                                <th class="pe-3" style="min-width: 110px;">Terisi (%)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($listRekapKategori as $rk): ?>
                                <?php
                                $kKuota  = (int) ($rk['kuota'] ?? 0);
                                $kDaftar = (int) ($rk['total_terdaftar'] ?? $rk['terdaftar'] ?? 0);
                                $kHadir  = (int) ($rk['total_hadir'] ?? $rk['hadir'] ?? 0);
                                $kBatal  = (int) ($rk['total_dibatalkan'] ?? $rk['dibatalkan'] ?? 0);
                                $kSisa   = (int) ($rk['sisa_kuota'] ?? 0);
                                $kPersen = $kKuota > 0 ? (int) round((($kKuota - $kSisa) / $kKuota) * 100) : 0;
                                ?>
                                <tr>
                                    <td class="ps-3 fw-bold"><?= esc($rk['kategori_nama'] ?? $rk['nama'] ?? '-') ?></td>
                                    <td><?= esc($kKuota) ?></td>
                                    <td class="fw-semibold text-primary"><?= esc($kDaftar) ?></td>
                                    <td class="fw-semibold"><?= esc($kHadir) ?></td>
                                    <td class="text-danger fw-semibold"><?= esc($kBatal) ?></td>
                                    <td><?= esc($kSisa) ?></td>
                                    <td class="pe-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 6px;">
                                                <div class="progress-bar bg-primary" style="width: <?= esc($kPersen) ?>%;"></div>
                                            </div>
                                            <span class="small fw-semibold"><?= esc($kPersen) ?>%</span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td class="ps-3">Total</td>
                                <td><?= esc($totalKuotaKat) ?></td>
                                <td class="text-primary"><?= esc($totalDaftarKat) ?></td>
                                <td><?= esc($totalHadirKat) ?></td>
                                <td class="text-danger"><?= esc($totalBatalKat) ?></td>
                                <td><?= esc($totalSisaKat) ?></td>
                                <td class="pe-3"><?= esc($totalPersenKat) ?>%</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card lk-admin-card h-100 shadow-sm">
            <div class="card-body p-3 p-md-4 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h2 class="h6 fw-bold text-dark mb-0">Rekapitulasi Ukuran Jersey</h2>
                        <span class="lk-admin-pill">5 Ukuran</span>
                    </div>

                    <div class="d-flex flex-column gap-3 mb-3">
                        <?php foreach ($listJersey as $uk => $jml): ?>
                            <?php $pct = (int) round(($jml / $maxJersey) * 100); ?>
                            <div>
                                <div class="d-flex justify-content-between small fw-semibold mb-1">
                                    <span><?= esc($uk) ?></span>
                                    <span><?= esc($jml) ?> pcs</span>
                                </div>
                                <div class="progress" style="height: 7px;">
                                    <div class="progress-bar bg-primary" style="width: <?= esc($pct) ?>%;"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top fw-bold small">
                    <span>Total Kebutuhan Jersey</span>
                    <span class="text-primary"><?= esc($totalJersey) ?> pcs</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Detail Peserta -->
<div class="lk-print-page-break">
<div class="card lk-admin-card shadow-sm">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <h2 class="h6 fw-bold text-dark mb-0">Tabel Detail Peserta</h2>
            <span class="text-dark small fw-semibold">Menampilkan <?= count($listDetail) ?> data peserta</span>
        </div>

        <div class="table-responsive border rounded-3">
            <table class="table table-hover mb-0 lk-admin-table">
                <thead>
                    <tr>
                        <th class="ps-3">No</th>
                        <th>No. BIB</th>
                        <th>Nama Peserta</th>
                        <th>Event &amp; Kategori</th>
                        <th>Usia</th>
                        <th>Jersey</th>
                        <th>Wali</th>
                        <th>Status</th>
                        <th>Waktu Daftar</th>
                        <th class="pe-3">Waktu Check-in</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($listDetail)): ?>
                        <tr>
                            <td colspan="10" class="text-center text-secondary py-4">Belum ada data peserta untuk filter ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($listDetail as $idx => $row): ?>
                            <?php $st = strtolower((string) ($row['status'] ?? 'terdaftar')); ?>
                            <tr>
                                <td class="ps-3"><?= $idx + 1 ?></td>
                                <td class="fw-bold text-primary font-monospace"><?= esc($row['no_bib'] ?? '-') ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= esc($row['peserta_nama'] ?? '-') ?></div>
                                    <div class="text-secondary" style="font-size: 0.75rem;"><?= esc($row['email'] ?? '-') ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= esc($row['event_nama'] ?? '-') ?></div>
                                    <div class="text-secondary" style="font-size: 0.75rem;"><?= esc($row['kategori_nama'] ?? '-') ?></div>
                                </td>
                                <td><?= isset($row['usia']) && $row['usia'] !== '' ? esc($row['usia']) . ' thn' : '-' ?></td>
                                <td class="fw-semibold"><?= esc($row['ukuran_jersey'] ?? '-') ?></td>
                                <td><?= ! empty($row['nama_wali']) ? esc($row['nama_wali']) : '-' ?></td>
                                <td>
                                    <?php if ($st === 'hadir'): ?>
                                        <span class="badge rounded-pill lk-badge-open">Hadir</span>
                                    <?php elseif ($st === 'dibatalkan'): ?>
                                        <span class="badge rounded-pill lk-badge-cancelled">Dibatalkan</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill lk-badge-registered">Terdaftar</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-dark small">
                                    <?= ! empty($row['waktu_daftar']) ? esc(date('d M Y, H:i', strtotime((string) $row['waktu_daftar']))) : '-' ?>
                                </td>
                                <td class="pe-3 text-dark small">
                                    <?= ! empty($row['waktu_checkin']) ? esc(date('d M Y, H:i', strtotime((string) $row['waktu_checkin']))) : '-' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>

<?= $this->endSection() ?>

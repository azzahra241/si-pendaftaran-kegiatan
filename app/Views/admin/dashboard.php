<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php
$activeMenu = 'dashboard';
$adminName  = $adminName ?? (session()->get('nama') ?? 'Az-Zahra');

$featuredEvent = $eventTerbaru[0] ?? [
    'id'            => 1,
    'nama'          => 'LariKuy Fun Run 2026',
    'status'        => 'dibuka',
    'tanggal_event' => '2026-12-20 06:00:00',
    'batas_daftar'  => '2026-12-15 23:59:00',
    'total_kuota'   => 800,
    'total_terisi'  => 420,
];

$totalKuota = (int) ($featuredEvent['total_kuota'] ?? 800);
$statAktif  = (int) ($statistik['total_aktif'] ?? 420);
$statSisa   = max(0, $totalKuota - $statAktif);
$statHadir  = (int) ($statistik['total_hadir'] ?? 150);
$statBatal  = (int) ($statistik['total_dibatalkan'] ?? 12);

$kategoriMonitor = $kategoriMonitor ?? null;
if ($kategoriMonitor === null && isset($statistik) && ! empty($featuredEvent['id'])) {
    try {
        $katRows = (new \App\Models\KategoriLariModel())->withSisaKuota((int) $featuredEvent['id']);
        $kategoriMonitor = array_map(static function (array $k): array {
            $kuota   = (int) ($k['kuota'] ?? 0);
            $terisi  = (int) ($k['terisi'] ?? 0);
            $sisa    = max(0, (int) ($k['sisa_kuota'] ?? ($kuota - $terisi)));
            $persen  = $kuota > 0 ? (int) round(($terisi / $kuota) * 100) : 0;

            return [
                'nama'      => 'Kategori ' . ($k['nama'] ?? ''),
                'usia_min'  => (int) ($k['usia_min'] ?? 0),
                'bib_awal'  => (int) ($k['bib_awal'] ?? 0),
                'kuota'     => $kuota,
                'terdaftar' => $terisi,
                'sisa'      => $sisa,
                'persen'    => $persen,
            ];
        }, $katRows);
    } catch (\Throwable $e) {
        $kategoriMonitor = null;
    }
}

$kategoriMonitor = $kategoriMonitor ?? [
    [
        'nama'      => 'Kategori 5KM',
        'usia_min'  => 12,
        'bib_awal'  => 1001,
        'kuota'     => 300,
        'terdaftar' => 210,
        'sisa'      => 90,
        'persen'    => 70,
    ],
    [
        'nama'      => 'Kategori 10KM',
        'usia_min'  => 17,
        'bib_awal'  => 2001,
        'kuota'     => 500,
        'terdaftar' => 210,
        'sisa'      => 290,
        'persen'    => 42,
    ],
];

$listPendaftar = isset($pendaftaranTerbaru) ? $pendaftaranTerbaru : [
    ['peserta_nama' => 'Andi', 'kategori_nama' => '5KM', 'ukuran_jersey' => 'L', 'status' => 'terdaftar'],
    ['peserta_nama' => 'Siti', 'kategori_nama' => '10KM', 'ukuran_jersey' => 'S', 'status' => 'hadir'],
    ['peserta_nama' => 'Budi', 'kategori_nama' => '5KM', 'ukuran_jersey' => 'M', 'status' => 'terdaftar'],
    ['peserta_nama' => 'Rina', 'kategori_nama' => '10KM', 'ukuran_jersey' => 'XL', 'status' => 'terdaftar'],
];

$ringkasanJersey = $ringkasanJersey ?? null;
if ($ringkasanJersey === null && isset($statistik)) {
    try {
        $rekapJ = (new \App\Models\PendaftaranModel())->rekapJersey();
        $maxJ   = max(1, max($rekapJ));
        $ringkasanJersey = [];
        foreach ($rekapJ as $uk => $jml) {
            $ringkasanJersey[] = [
                'ukuran' => $uk,
                'jumlah' => (int) $jml,
                'persen' => (int) round(((int) $jml / $maxJ) * 100),
            ];
        }
    } catch (\Throwable $e) {
        $ringkasanJersey = null;
    }
}

$ringkasanJersey = $ringkasanJersey ?? [
    ['ukuran' => 'S', 'jumlah' => 65, 'persen' => 46],
    ['ukuran' => 'M', 'jumlah' => 140, 'persen' => 100],
    ['ukuran' => 'L', 'jumlah' => 120, 'persen' => 86],
    ['ukuran' => 'XL', 'jumlah' => 70, 'persen' => 50],
    ['ukuran' => 'XXL', 'jumlah' => 25, 'persen' => 18],
];
?>

<!-- Top Header -->
<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <h1 class="h3 fw-bold text-dark mb-0">Dashboard</h1>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="lk-admin-pill"><?= esc($adminName) ?> &middot; Panitia</span>
        <a href="<?= site_url('admin/checkin') ?>" class="btn btn-outline-secondary btn-sm fw-semibold">
            Check-in Peserta
        </a>
        <a href="<?= site_url('admin/event/tambah') ?>" class="btn btn-primary btn-sm fw-semibold">
            + Buat Event
        </a>
    </div>
</div>

<!-- Event Aktif Banner -->
<div class="card lk-admin-card mb-4 shadow-sm">
    <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 p-md-4">
        <div>
            <h2 class="h5 fw-bold text-dark mb-1"><?= esc($featuredEvent['nama']) ?></h2>
            <?php
            $evStatus = strtolower((string) ($featuredEvent['status'] ?? 'dibuka'));
            $pillClass = $evStatus === 'dibuka' ? 'is-open' : ($evStatus === 'ditutup' ? 'is-closed' : '');
            ?>
            <span class="lk-admin-pill <?= $pillClass ?> mb-2">
                &bull; <?= esc(ucfirst($evStatus)) ?>
            </span>
            <div class="text-secondary small">
                <?= esc(date('d F Y', strtotime((string) ($featuredEvent['tanggal_event'] ?? '2026-12-20')))) ?>
                | Batas Daftar: <?= esc(date('d F Y', strtotime((string) ($featuredEvent['batas_daftar'] ?? '2026-12-15')))) ?>
            </div>
        </div>
        <a href="<?= site_url('admin/event') ?>" class="btn btn-primary fw-semibold">
            Kelola Event
        </a>
    </div>
</div>

<!-- 4 Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card lk-admin-card h-100 shadow-sm">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-secondary">Total Pendaftar Aktif</span>
                    <span class="lk-admin-stat-icon" aria-hidden="true">&#9787;</span>
                </div>
                <div class="h3 fw-bold text-dark mb-1"><?= esc($statAktif) ?></div>
                <div class="text-secondary" style="font-size: 0.75rem;">tidak termasuk yang batal</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card lk-admin-card h-100 shadow-sm">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-secondary">Total Sisa Kuota</span>
                    <span class="lk-admin-stat-icon" aria-hidden="true">&#9745;</span>
                </div>
                <div class="h3 fw-bold text-dark mb-1"><?= esc($statSisa) ?></div>
                <div class="text-secondary" style="font-size: 0.75rem;">dari total <?= esc($totalKuota) ?> kuota</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card lk-admin-card h-100 shadow-sm">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-secondary">Sudah Ambil Race Pack</span>
                    <span class="lk-admin-stat-icon" aria-hidden="true">&#10003;</span>
                </div>
                <div class="h3 fw-bold text-dark mb-1"><?= esc($statHadir) ?></div>
                <div class="text-secondary" style="font-size: 0.75rem;">status hadir</div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card lk-admin-card h-100 shadow-sm">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-secondary">Dibatalkan</span>
                    <span class="lk-admin-stat-icon is-danger" aria-hidden="true">&#10005;</span>
                </div>
                <div class="h3 fw-bold text-dark mb-1"><?= esc($statBatal) ?></div>
                <div class="text-secondary" style="font-size: 0.75rem;">status dibatalkan</div>
            </div>
        </div>
    </div>
</div>

<!-- Monitor Kuota per Kategori -->
<h2 class="h6 fw-bold text-dark mb-3">Monitor Kuota per Kategori</h2>
<div class="row g-3 mb-4">
    <?php foreach ($kategoriMonitor as $kat): ?>
        <div class="col-12 col-lg-6">
            <div class="card lk-admin-card h-100 shadow-sm">
                <div class="card-body p-3 p-md-4">
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-3">
                        <div>
                            <h3 class="h6 fw-bold text-dark mb-1"><?= esc($kat['nama']) ?></h3>
                            <div class="text-secondary" style="font-size: 0.78rem;">
                                Min. usia <?= esc($kat['usia_min']) ?> tahun | BIB mulai <?= esc($kat['bib_awal']) ?>
                            </div>
                        </div>
                        <span class="lk-admin-pill <?= (int) ($kat['persen'] ?? 0) >= 100 ? 'is-closed' : 'is-open' ?>"><?= esc($kat['persen']) ?>% terisi</span>
                    </div>

                    <div class="progress mb-3" style="height: 8px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: <?= esc($kat['persen']) ?>%;" aria-valuenow="<?= esc($kat['persen']) ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>

                    <div class="row g-2">
                        <div class="col-4">
                            <div class="lk-admin-mini-box">
                                <div class="text-secondary" style="font-size: 0.72rem;">Kuota</div>
                                <div class="fw-bold text-dark"><?= esc($kat['kuota']) ?></div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="lk-admin-mini-box">
                                <div class="text-secondary" style="font-size: 0.72rem;">Terdaftar</div>
                                <div class="fw-bold text-primary"><?= esc($kat['terdaftar']) ?></div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="lk-admin-mini-box">
                                <div class="text-secondary" style="font-size: 0.72rem;">Sisa Kuota</div>
                                <div class="fw-bold text-dark"><?= esc($kat['sisa']) ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Pendaftar Terbaru & Ringkasan Ukuran Jersey -->
<div class="row g-3">
    <div class="col-12 col-lg-7">
        <div class="card lk-admin-card h-100 shadow-sm">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h6 fw-bold text-dark mb-0">Pendaftar Terbaru</h2>
                    <a href="<?= site_url('admin/peserta') ?>" class="text-decoration-none fw-semibold small text-primary">
                        Lihat semua &rarr;
                    </a>
                </div>

                <div class="table-responsive border rounded-3">
                    <table class="table table-hover mb-0 lk-admin-table">
                        <thead>
                            <tr>
                                <th>Peserta</th>
                                <th>Kategori</th>
                                <th>Jersey</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($listPendaftar as $row): ?>
                                <tr>
                                    <td class="fw-semibold"><?= esc($row['peserta_nama'] ?? '-') ?></td>
                                    <td><?= esc($row['kategori_nama'] ?? '-') ?></td>
                                    <td class="fw-semibold"><?= esc($row['ukuran_jersey'] ?? '-') ?></td>
                                    <td>
                                        <?php $st = strtolower((string) ($row['status'] ?? 'terdaftar')); ?>
                                        <?php if ($st === 'hadir'): ?>
                                            <span class="badge rounded-pill lk-badge-open">Hadir</span>
                                        <?php elseif ($st === 'dibatalkan'): ?>
                                            <span class="badge rounded-pill lk-badge-cancelled">Dibatalkan</span>
                                        <?php else: ?>
                                            <span class="badge rounded-pill lk-badge-registered">Terdaftar</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card lk-admin-card h-100 shadow-sm">
            <div class="card-body p-3 p-md-4 d-flex flex-column justify-content-between">
                <div>
                    <h2 class="h6 fw-bold text-dark mb-3">Ringkasan Ukuran Jersey</h2>

                    <div class="d-flex flex-column gap-3 mb-3">
                        <?php foreach ($ringkasanJersey as $j): ?>
                            <div>
                                <div class="d-flex justify-content-between small fw-semibold mb-1">
                                    <span><?= esc($j['ukuran']) ?></span>
                                    <span><?= esc($j['jumlah']) ?></span>
                                </div>
                                <div class="progress" style="height: 7px;">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: <?= esc($j['persen']) ?>%;"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <a href="<?= site_url('admin/laporan') ?>" class="text-decoration-none fw-semibold small text-primary">
                    Buka Laporan &amp; Export CSV &rarr;
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

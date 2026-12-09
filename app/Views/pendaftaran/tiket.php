<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Tiket BIB #<?= esc((string) ($pendaftaran['no_bib'] ?? '-')) ?> - LariKuy<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$pendaftaran   = is_array($pendaftaran ?? null) ? $pendaftaran : [];
$riwayatStatus = is_array($riwayatStatus ?? null) ? $riwayatStatus : [];

$formatTanggal = static function (?string $tgl, bool $denganWaktu = false): string {
    if (empty($tgl)) {
        return '-';
    }
    $ts = strtotime($tgl);
    if ($ts === false) {
        return $tgl;
    }
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];
    $hasil = date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
    if ($denganWaktu) {
        $hasil .= ', ' . date('H:i', $ts) . ' WIB';
    }
    return $hasil;
};

$status = (string) ($pendaftaran['status'] ?? 'terdaftar');
$statusMap = [
    'terdaftar'  => ['label' => 'Terdaftar', 'class' => 'badge-terdaftar'],
    'hadir'      => ['label' => 'Hadir (Ambil Race Pack)', 'class' => 'badge-hadir'],
    'dibatalkan' => ['label' => 'Dibatalkan', 'class' => 'badge-dibatalkan'],
];
$badge = $statusMap[$status] ?? ['label' => ucfirst($status), 'class' => 'badge-dibatalkan'];
?>

<section class="py-4 py-lg-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-9 col-xl-8">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
                    <nav aria-label="Breadcrumb">
                        <ol class="breadcrumb small mb-0">
                            <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Beranda</a></li>
                            <li class="breadcrumb-item"><a href="<?= site_url('riwayat') ?>">Riwayat Saya</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Tiket BIB</li>
                        </ol>
                    </nav>

                    <a href="<?= site_url('riwayat') ?>" class="btn btn-outline-primary btn-sm px-3">
                        Kembali ke Riwayat
                    </a>
                </div>

                <?= view('partials/alerts') ?>

                <article class="lk-ticket-card">
                    <div class="ticket-banner">
                        <div class="row align-items-center g-3">
                            <div class="col-md-8">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                    <span class="lk-badge bg-mint-soft text-body border border-sage-soft">
                                        Tiket Peserta LariKuy
                                    </span>
                                    <span class="lk-badge <?= esc($badge['class']) ?>">
                                        <?= esc($badge['label']) ?>
                                    </span>
                                </div>

                                <h1 class="h3 fw-bold text-white mb-1 text-break">
                                    <?= esc((string) ($pendaftaran['event_nama'] ?? 'Event Fun Run')) ?>
                                </h1>

                                <?php if (! empty($pendaftaran['penyelenggara'])): ?>
                                    <p class="small mb-0 fw-semibold" style="color: #0F1B18;">
                                        Penyelenggara: <?= esc((string) $pendaftaran['penyelenggara']) ?>
                                    </p>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-4 d-flex justify-content-md-end">
                                <div class="lk-bib-panel w-100 w-md-auto">
                                    <div class="small fw-semibold text-body-secondary">
                                        Nomor BIB
                                    </div>
                                    <div class="font-bib lk-bib-number my-1">
                                        <?= esc((string) ($pendaftaran['no_bib'] ?? '-')) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 p-sm-4">
                        <?php if ($status === 'dibatalkan'): ?>
                            <div class="alert alert-warning mb-4" role="status">
                                Pendaftaran ini telah dibatalkan sehingga nomor BIB tidak berlaku untuk check-in.
                                <?php if (! empty($pendaftaran['event_id'])): ?>
                                    Anda dapat membuka <a href="<?= site_url('event/' . (int) $pendaftaran['event_id']) ?>" class="alert-link">halaman event</a> untuk mendaftar kembali selama kuota dan waktu masih tersedia.
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <h2 class="lk-section-label mb-3">Data peserta</h2>
                                <dl class="row g-2 mb-0 small">
                                    <dt class="col-sm-5 text-body-secondary fw-medium">Nama Peserta</dt>
                                    <dd class="col-sm-7 fw-semibold mb-2 mb-sm-1 text-break"><?= esc((string) ($pendaftaran['peserta_nama'] ?? '-')) ?></dd>

                                    <dt class="col-sm-5 text-body-secondary fw-medium">Kategori Lari</dt>
                                    <dd class="col-sm-7 fw-semibold mb-2 mb-sm-1">
                                        <?= esc((string) ($pendaftaran['kategori_nama'] ?? '-')) ?>
                                        <?php if (! empty($pendaftaran['jarak_km'])): ?>
                                            (<?= esc(rtrim(rtrim(number_format((float) $pendaftaran['jarak_km'], 2, '.', ''), '0'), '.')) ?> km)
                                        <?php endif; ?>
                                    </dd>

                                    <dt class="col-sm-5 text-body-secondary fw-medium">Ukuran Jersey</dt>
                                    <dd class="col-sm-7 fw-semibold mb-2 mb-sm-1"><?= esc((string) ($pendaftaran['ukuran_jersey'] ?? '-')) ?></dd>

                                    <dt class="col-sm-5 text-body-secondary fw-medium">Waktu Daftar</dt>
                                    <dd class="col-sm-7 mb-2 mb-sm-1 lk-tabular"><?= esc($formatTanggal($pendaftaran['waktu_daftar'] ?? null, true)) ?></dd>

                                    <?php if ($status === 'hadir' || ! empty($pendaftaran['waktu_checkin'])): ?>
                                        <dt class="col-sm-5 text-body-secondary fw-medium">Ambil Race Pack</dt>
                                        <dd class="col-sm-7 fw-semibold mb-2 mb-sm-1 lk-tabular" style="color: var(--lk-success-text);">
                                            <?= esc($formatTanggal($pendaftaran['waktu_checkin'] ?? null, true)) ?>
                                        </dd>
                                    <?php endif; ?>
                                </dl>
                            </div>

                            <div class="col-md-6">
                                <h2 class="lk-section-label mb-3">Jadwal dan kontak darurat</h2>
                                <dl class="row g-2 mb-0 small">
                                    <dt class="col-sm-5 text-body-secondary fw-medium">Tanggal Event</dt>
                                    <dd class="col-sm-7 fw-semibold mb-2 mb-sm-1"><?= esc($formatTanggal($pendaftaran['tanggal_event'] ?? null)) ?></dd>

                                    <dt class="col-sm-5 text-body-secondary fw-medium">Lokasi</dt>
                                    <dd class="col-sm-7 mb-2 mb-sm-1 text-break"><?= esc((string) ($pendaftaran['lokasi'] ?? '-')) ?></dd>

                                    <dt class="col-sm-5 text-body-secondary fw-medium">Kontak Darurat</dt>
                                    <dd class="col-sm-7 fw-semibold mb-2 mb-sm-1 text-break"><?= esc((string) ($pendaftaran['kontak_darurat_nama'] ?? '-')) ?></dd>

                                    <dt class="col-sm-5 text-body-secondary fw-medium">Telepon Darurat</dt>
                                    <dd class="col-sm-7 mb-2 mb-sm-1 lk-tabular"><?= esc((string) ($pendaftaran['kontak_darurat_telp'] ?? '-')) ?></dd>
                                </dl>
                            </div>
                        </div>

                        <?php if (! empty($pendaftaran['nama_wali'])): ?>
                            <div class="lk-wali-box mt-4">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                                    <span class="fw-semibold small">Persetujuan Orang Tua / Wali</span>
                                    <span class="lk-badge badge-izin-wali">Peserta di Bawah 17 Tahun</span>
                                </div>
                                <p class="small mb-1 text-break">
                                    Nama Wali: <strong><?= esc((string) $pendaftaran['nama_wali']) ?></strong>
                                </p>
                                <p class="small text-body-secondary mb-0">
                                    Harap membawa surat izin orang tua atau wali yang sudah ditandatangani saat pengambilan paket lomba (race pack).
                                </p>
                            </div>
                        <?php endif; ?>

                        <?php if (! empty($riwayatStatus)): ?>
                            <div class="lk-ticket-perforation pt-3 mt-4">
                                <h2 class="lk-section-label mb-2">Riwayat perubahan status</h2>
                                <ul class="list-unstyled small text-body-secondary mb-0 d-grid gap-1">
                                    <?php foreach ($riwayatStatus as $log): ?>
                                        <li class="d-flex flex-wrap justify-content-between gap-2 lk-tabular">
                                            <span><?= esc($formatTanggal($log['waktu'] ?? $log['created_at'] ?? null, true)) ?></span>
                                            <span>Status: <strong class="text-body"><?= esc((string) ($log['status_baru'] ?? '-')) ?></strong></span>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <div class="lk-ticket-perforation pt-3 mt-4">
                            <p class="small text-body-secondary mb-0">
                                Simpan tangkapan layar (screenshot) atau cetak tiket ini, lalu tunjukkan bersama kartu identitas saat pengambilan paket lomba (race pack).
                            </p>
                        </div>
                    </div>
                </article>

                <div class="d-grid gap-2 d-sm-flex justify-content-sm-between align-items-sm-center mt-4 no-print">
                    <?php if (! empty($pendaftaran['event_id'])): ?>
                        <a href="<?= site_url('event/' . (int) $pendaftaran['event_id']) ?>" class="btn btn-outline-primary py-2">
                            Lihat Detail Event
                        </a>
                    <?php else: ?>
                        <a href="<?= site_url('/') ?>" class="btn btn-outline-primary py-2">
                            Kembali ke Beranda
                        </a>
                    <?php endif; ?>

                    <button type="button" class="btn btn-primary px-4 py-2" onclick="window.print()">
                        Cetak / Simpan PDF
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

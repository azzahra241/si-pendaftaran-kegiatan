<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>LariKuy - Pendaftaran Fun Run Komunitas<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$events     = is_array($events ?? null) ? $events : [];
$isLoggedIn = (bool) (session()->get('login') ?? false);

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

$resolvePoster = static function (?string $poster, int $index = 0): string {
    $fallback = ($index % 2 === 0) ? 'img/event-campus-5k.jpg' : 'img/event-park-10k.jpg';
    if (empty($poster)) {
        return base_url($fallback);
    }
    if (preg_match('#^https?://#i', $poster)) {
        return $poster;
    }
    $clean = ltrim(str_replace('\\', '/', $poster), '/');
    if (defined('FCPATH') && is_file(FCPATH . $clean)) {
        return base_url($clean);
    }
    if (defined('FCPATH') && is_file(FCPATH . 'uploads/poster/' . $clean)) {
        return base_url('uploads/poster/' . $clean);
    }
    return base_url($fallback);
};
?>

<section class="hero-larikuy py-4 py-lg-5">
    <div class="container">
        <?= view('partials/alerts') ?>

        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6">
                <h1 class="display-6 fw-bold mb-3">
                    Daftar kegiatan lari komunitas dalam satu alur yang jelas.
                </h1>
                <p class="lead fs-6 text-body-secondary mb-4 lk-prose">
                    Pilih kategori jarak yang sesuai, periksa sisa kuota secara langsung, dan dapatkan nomor BIB otomatis untuk pengambilan paket lomba (race pack).
                </p>
                <div class="d-grid gap-2 d-sm-flex">
                    <a href="#daftar-event" class="btn btn-primary px-4 py-2">
                        Lihat Event Dibuka
                    </a>
                    <?php if ($isLoggedIn): ?>
                        <a href="<?= site_url('riwayat') ?>" class="btn btn-outline-primary px-4 py-2">
                            Riwayat Saya
                        </a>
                    <?php else: ?>
                        <a href="<?= site_url('register') ?>" class="btn btn-outline-primary px-4 py-2">
                            Buat Akun Peserta
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="lk-hero-media">
                    <img
                        src="<?= base_url('img/hero-funrun.jpg') ?>"
                        alt="Peserta fun run komunitas bersiap di garis start pada pagi hari"
                        loading="eager"
                    >
                </div>
            </div>
        </div>
    </div>
</section>

<section id="daftar-event" class="py-5 lk-scroll-target">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2 mb-4">
            <div>
                <h2 class="h3 fw-bold mb-1">Event Sedang Dibuka</h2>
                <p class="text-body-secondary mb-0">
                    Pilih event di bawah untuk melihat kategori jarak, syarat usia, dan sisa kursi.
                </p>
            </div>
            <span class="lk-badge badge-dibuka align-self-start align-self-md-auto lk-tabular">
                <?= count($events) ?> event tersedia
            </span>
        </div>

        <?php if (empty($events)): ?>
            <div class="card p-4 p-md-5 text-center">
                <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle bg-mint-soft border border-sage-soft" style="width: 56px; height: 56px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#466E64" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                </div>
                <h3 class="h5 fw-semibold mb-2">Belum ada event yang dibuka saat ini</h3>
                <p class="text-body-secondary mx-auto mb-4 lk-prose">
                    Jadwal kegiatan lari terbaru akan tampil di halaman ini begitu panitia membuka pendaftaran.
                </p>
                <div class="d-flex justify-content-center gap-2 flex-wrap">
                    <?php if ($isLoggedIn): ?>
                        <a href="<?= site_url('riwayat') ?>" class="btn btn-primary px-4">Lihat Riwayat Saya</a>
                        <a href="<?= site_url('profil') ?>" class="btn btn-outline-primary px-4">Perbarui Profil</a>
                    <?php else: ?>
                        <a href="<?= site_url('register') ?>" class="btn btn-primary px-4">Daftar Akun Dulu</a>
                        <a href="<?= site_url('login') ?>" class="btn btn-outline-primary px-4">Masuk</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <?php foreach ($events as $idx => $ev): ?>
                    <?php
                    $lewatBatas = ! empty($ev['batas_daftar']) && strtotime((string) $ev['batas_daftar']) < time();
                    $posterUrl  = $resolvePoster($ev['poster'] ?? null, $idx);
                    ?>
                    <div class="col">
                        <article class="card h-100 lk-event-card">
                            <div class="lk-event-media">
                                <img
                                    src="<?= esc($posterUrl) ?>"
                                    alt="Poster <?= esc((string) ($ev['nama'] ?? 'Event Lari')) ?>"
                                    loading="lazy"
                                >
                            </div>

                            <div class="card-body d-flex flex-column p-4">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                    <?php if ($lewatBatas): ?>
                                        <span class="lk-badge badge-ditutup">Batas Lewat</span>
                                    <?php else: ?>
                                        <span class="lk-badge badge-dibuka">Dibuka</span>
                                    <?php endif; ?>

                                    <?php if (! empty($ev['penyelenggara'])): ?>
                                        <span class="small text-body-secondary text-truncate">
                                            <?= esc((string) $ev['penyelenggara']) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <h3 class="h5 fw-semibold mb-3 lk-event-title text-break">
                                    <?= esc((string) ($ev['nama'] ?? 'Event Fun Run')) ?>
                                </h3>

                                <ul class="list-unstyled small text-body-secondary d-grid gap-2 mb-3">
                                    <li class="d-flex align-items-start gap-2">
                                        <svg class="flex-shrink-0 mt-1" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                        </svg>
                                        <span><?= esc($formatTanggal($ev['tanggal_event'] ?? null)) ?></span>
                                    </li>
                                    <li class="d-flex align-items-start gap-2">
                                        <svg class="flex-shrink-0 mt-1" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                            <circle cx="12" cy="10" r="3"></circle>
                                        </svg>
                                        <span><?= esc((string) ($ev['lokasi'] ?? '-')) ?></span>
                                    </li>
                                    <li class="d-flex align-items-start gap-2">
                                        <svg class="flex-shrink-0 mt-1" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <polyline points="12 6 12 12 16 14"></polyline>
                                        </svg>
                                        <span>Tutup: <?= esc($formatTanggal($ev['batas_daftar'] ?? null, true)) ?></span>
                                    </li>
                                </ul>

                                <?php if (! empty($ev['kategori']) && is_array($ev['kategori'])): ?>
                                    <div class="d-flex flex-wrap gap-1 mb-3">
                                        <?php foreach ($ev['kategori'] as $kat): ?>
                                            <span class="lk-badge badge-chip">
                                                <?= esc((string) ($kat['nama'] ?? '')) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="mt-auto pt-2">
                                    <a
                                        href="<?= site_url('event/' . (int) $ev['id']) ?>"
                                        class="btn <?= $lewatBatas ? 'btn-outline-primary' : 'btn-primary' ?> w-100 stretched-link"
                                    >
                                        <?= $lewatBatas ? 'Lihat Detail Event' : 'Lihat Detail &amp; Daftar' ?>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section id="alur-pendaftaran" class="py-5 bg-white border-top border-sage-soft lk-scroll-target">
    <div class="container">
        <div class="mb-4">
            <h2 class="h3 fw-bold mb-1">Alur Pendaftaran Peserta</h2>
            <p class="text-body-secondary mb-0 lk-prose">
                Empat langkah pendaftaran gratis hingga nomor BIB diterbitkan.
            </p>
        </div>

        <ol class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 list-unstyled mb-0">
            <li class="col">
                <div class="lk-step-item">
                    <div class="lk-step-num lk-tabular mb-3" aria-hidden="true">1</div>
                    <h3 class="h6 fw-semibold mb-2">Buat Akun &amp; Profil</h3>
                    <p class="small text-body-secondary mb-0">
                        Daftarkan akun peserta dan pastikan tanggal lahir terisi agar batas usia kategori tervalidasi.
                    </p>
                </div>
            </li>
            <li class="col">
                <div class="lk-step-item">
                    <div class="lk-step-num lk-tabular mb-3" aria-hidden="true">2</div>
                    <h3 class="h6 fw-semibold mb-2">Pilih Event &amp; Kategori</h3>
                    <p class="small text-body-secondary mb-0">
                        Buka detail event untuk memeriksa jadwal, batas daftar, serta sisa kursi tiap jarak lari.
                    </p>
                </div>
            </li>
            <li class="col">
                <div class="lk-step-item">
                    <div class="lk-step-num lk-tabular mb-3" aria-hidden="true">3</div>
                    <h3 class="h6 fw-semibold mb-2">Isi Data &amp; Pernyataan Kesehatan</h3>
                    <p class="small text-body-secondary mb-0">
                        Pilih ukuran jersey, lengkapi kontak darurat, isi nama wali bila di bawah 17 tahun, lalu setujui pernyataan kesehatan (waiver).
                    </p>
                </div>
            </li>
            <li class="col">
                <div class="lk-step-item">
                    <div class="lk-step-num lk-tabular mb-3" aria-hidden="true">4</div>
                    <h3 class="h6 fw-semibold mb-2">Simpan Tiket &amp; BIB</h3>
                    <p class="small text-body-secondary mb-0">
                        Nomor BIB terbit langsung setelah mendaftar. Simpan tangkapan layar atau cetak tiket untuk pengambilan paket lomba (race pack).
                    </p>
                </div>
            </li>
        </ol>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?><?= esc((string) ($event['nama'] ?? 'Detail Event')) ?> - LariKuy<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$event        = is_array($event ?? null) ? $event : [];
$kategoriList = is_array($kategoriList ?? null) ? $kategoriList : [];
$pendaftaran  = is_array($pendaftaran ?? null) ? $pendaftaran : null;
$perluWali    = (bool) ($perluWali ?? false);

$isLoggedIn = (bool) (session()->get('login') ?? false);
$errors     = session()->getFlashdata('errors');
$errors     = is_array($errors) ? $errors : [];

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

$formatJarak = static function ($jarak): string {
    $angka = (float) $jarak;
    if ($angka <= 0) {
        return '-';
    }
    return rtrim(rtrim(number_format($angka, 2, '.', ''), '0'), '.') . ' km';
};

$resolvePoster = static function (?string $poster, int $id = 0): string {
    $fallback = ($id % 2 === 0) ? 'img/event-park-10k.jpg' : 'img/event-campus-5k.jpg';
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

$statusEvent       = (string) ($event['status'] ?? 'ditutup');
$lewatBatas        = ! empty($event['batas_daftar']) && strtotime((string) $event['batas_daftar']) < time();
$pendaftaranDibuka = ($statusEvent === 'dibuka') && ! $lewatBatas;

$statusBadgeMap = [
    'dibuka'  => ['label' => $lewatBatas ? 'Batas Daftar Lewat' : 'Pendaftaran Dibuka', 'class' => $lewatBatas ? 'badge-ditutup' : 'badge-dibuka'],
    'ditutup' => ['label' => 'Pendaftaran Ditutup', 'class' => 'badge-ditutup'],
    'selesai' => ['label' => 'Event Selesai', 'class' => 'badge-selesai'],
];
$badgeEvent = $statusBadgeMap[$statusEvent] ?? ['label' => ucfirst($statusEvent), 'class' => 'badge-ditutup'];

$kategoriTersedia = array_filter($kategoriList, static fn ($k) => (int) ($k['sisa_kuota'] ?? 0) > 0);
$semuaPenuh       = empty($kategoriTersedia);

$kategoriTerdaftarNama = '';
if ($pendaftaran !== null) {
    foreach ($kategoriList as $k) {
        if ((int) ($k['id'] ?? 0) === (int) ($pendaftaran['kategori_id'] ?? 0)) {
            $kategoriTerdaftarNama = (string) ($k['nama'] ?? '');
            break;
        }
    }
}

$daftarJersey = ['S', 'M', 'L', 'XL', 'XXL'];
$oldKategori  = (string) old('kategori_id');
$oldJersey    = (string) old('ukuran_jersey');
$oldWaiver    = (string) old('setuju_waiver');
?>

<section class="py-4 py-lg-5">
    <div class="container">
        <nav aria-label="Breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc((string) ($event['nama'] ?? 'Detail Event')) ?></li>
            </ol>
        </nav>

        <?= view('partials/alerts') ?>

        <div class="row g-4 align-items-start">
            <!-- Kolom Informasi Event -->
            <div class="col-lg-7">
                <div class="lk-detail-poster mb-4">
                    <img
                        src="<?= esc($resolvePoster($event['poster'] ?? null, (int) ($event['id'] ?? 0))) ?>"
                        alt="Poster <?= esc((string) ($event['nama'] ?? 'Event Fun Run')) ?>"
                    >
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="lk-badge <?= esc($badgeEvent['class']) ?>">
                        <?= esc($badgeEvent['label']) ?>
                    </span>
                    <?php if (! empty($event['penyelenggara'])): ?>
                        <span class="small text-body-secondary">
                            Penyelenggara: <strong class="text-body"><?= esc((string) $event['penyelenggara']) ?></strong>
                        </span>
                    <?php endif; ?>
                </div>

                <h1 class="h2 fw-bold mb-3"><?= esc((string) ($event['nama'] ?? 'Detail Event')) ?></h1>

                <div class="lk-meta-strip mb-4">
                    <div class="row g-0">
                        <div class="col-sm-4 lk-meta-cell p-3">
                            <div class="small text-body-secondary mb-1">Tanggal Event</div>
                            <div class="fw-semibold small"><?= esc($formatTanggal($event['tanggal_event'] ?? null)) ?></div>
                        </div>
                        <div class="col-sm-4 lk-meta-cell p-3">
                            <div class="small text-body-secondary mb-1">Lokasi</div>
                            <div class="fw-semibold small"><?= esc((string) ($event['lokasi'] ?? '-')) ?></div>
                        </div>
                        <div class="col-sm-4 lk-meta-cell p-3">
                            <div class="small text-body-secondary mb-1">Batas Daftar</div>
                            <div class="fw-semibold small"><?= esc($formatTanggal($event['batas_daftar'] ?? null, true)) ?></div>
                        </div>
                    </div>
                </div>

                <!-- Pintasan aksi cepat khusus layar HP agar tombol daftar langsung terlihat -->
                <div class="d-lg-none mb-4">
                    <?php if ($pendaftaran !== null): ?>
                        <div class="card bg-mint-soft border-sage-soft p-3">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <span class="fw-semibold small">Anda sudah terdaftar</span>
                                <span class="font-bib fw-bold">BIB <?= esc((string) ($pendaftaran['no_bib'] ?? '-')) ?></span>
                            </div>
                            <a href="<?= site_url('tiket/' . (int) $pendaftaran['id']) ?>" class="btn btn-primary w-100 py-2">
                                Lihat Tiket &amp; Nomor BIB
                            </a>
                        </div>
                    <?php elseif (! $isLoggedIn): ?>
                        <div class="d-grid gap-2">
                            <a href="<?= site_url('login') ?>" class="btn btn-primary py-2">
                                Masuk untuk Mendaftar
                            </a>
                            <a href="<?= site_url('register') ?>" class="btn btn-outline-primary py-2">
                                Belum punya akun? Daftar Baru
                            </a>
                        </div>
                    <?php elseif ($pendaftaranDibuka && ! $semuaPenuh): ?>
                        <div class="d-grid gap-1">
                            <a href="#panel-pendaftaran" class="btn btn-primary py-2">
                                Isi Formulir Pendaftaran
                            </a>
                            <span class="small text-body-secondary text-center">
                                Pendaftaran gratis, nomor BIB langsung terbit.
                            </span>
                        </div>
                    <?php elseif (! $pendaftaranDibuka): ?>
                        <div class="card p-3">
                            <div class="fw-semibold small mb-1">Pendaftaran tidak tersedia</div>
                            <p class="small text-body-secondary mb-2">
                                <?= $lewatBatas ? 'Batas waktu pendaftaran untuk event ini telah berakhir.' : 'Pendaftaran untuk event ini sedang ditutup.' ?>
                            </p>
                            <a href="<?= site_url('/') ?>" class="btn btn-outline-primary btn-sm w-100">
                                Lihat Event Lainnya
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="card p-3">
                            <div class="fw-semibold small mb-1" style="color: var(--lk-danger-text);">Seluruh kuota kategori penuh</div>
                            <p class="small text-body-secondary mb-2">
                                Semua kursi telah terisi. Periksa kembali nanti jika ada peserta yang membatalkan.
                            </p>
                            <a href="<?= site_url('/') ?>" class="btn btn-outline-primary btn-sm w-100">
                                Lihat Event Lainnya
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="card p-4 mb-4">
                    <h2 class="h5 fw-semibold mb-2">Tentang Kegiatan</h2>
                    <?php if (! empty($event['deskripsi'])): ?>
                        <p class="text-body-secondary mb-0 lk-prose">
                            <?= nl2br(esc((string) $event['deskripsi'])) ?>
                        </p>
                    <?php else: ?>
                        <p class="text-body-secondary mb-0">
                            Informasi detail kegiatan belum ditambahkan oleh penyelenggara.
                        </p>
                    <?php endif; ?>
                </div>

                <div class="card p-4">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                        <h2 class="h5 fw-semibold mb-0">Kategori Lari &amp; Sisa Kuota</h2>
                        <span class="small text-body-secondary lk-tabular">
                            <?= count($kategoriList) ?> kategori
                        </span>
                    </div>

                    <?php if (empty($kategoriList)): ?>
                        <p class="text-body-secondary mb-0">
                            Belum ada kategori lari yang tersedia untuk event ini.
                        </p>
                    <?php else: ?>
                        <div>
                            <?php foreach ($kategoriList as $kat): ?>
                                <?php
                                $kuota    = max(0, (int) ($kat['kuota'] ?? 0));
                                $terisi   = max(0, (int) ($kat['terisi'] ?? 0));
                                $sisa     = max(0, (int) ($kat['sisa_kuota'] ?? ($kuota - $terisi)));
                                $penuh    = $sisa <= 0;
                                $persen   = $kuota > 0 ? min(100, (int) round(($terisi / $kuota) * 100)) : 100;
                                ?>
                                <div class="lk-kategori-item <?= $penuh ? 'is-full' : '' ?>">
                                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-2">
                                        <div>
                                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                                <span class="fw-semibold"><?= esc((string) ($kat['nama'] ?? '-')) ?></span>
                                                <span class="lk-badge badge-chip"><?= esc($formatJarak($kat['jarak_km'] ?? 0)) ?></span>
                                            </div>
                                            <div class="d-flex flex-wrap gap-3 small text-body-secondary mt-1">
                                                <span>Usia minimal <?= (int) ($kat['usia_min'] ?? 0) ?> tahun</span>
                                                <span>BIB mulai <span class="font-bib"><?= (int) ($kat['bib_awal'] ?? 0) ?></span></span>
                                            </div>
                                        </div>

                                        <div class="text-sm-end">
                                            <?php if ($penuh): ?>
                                                <span class="lk-badge badge-penuh">Kuota Penuh</span>
                                            <?php else: ?>
                                                <div class="small fw-semibold quota-count text-body">
                                                    Sisa <?= $sisa ?> dari <?= $kuota ?> kursi
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                                    <div class="progress" style="height: 6px; background-color: #E6F2DD;" role="progressbar" aria-label="Keterisian kuota <?= esc((string) ($kat['nama'] ?? '')) ?>" aria-valuenow="<?= $persen ?>" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-bar" style="width: <?= $persen ?>%; background-color: <?= $penuh ? '#9B2C2C' : '#659287' ?>;"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Kolom Panel Pendaftaran (Tiga Pintu) -->
            <div class="col-lg-5 lk-scroll-target" id="panel-pendaftaran">
                <div class="lk-sticky-panel">
                    <?php if ($pendaftaran !== null): ?>
                        <?php
                        $statusDaftar = (string) ($pendaftaran['status'] ?? 'terdaftar');
                        $badgeDaftar  = $statusDaftar === 'hadir'
                            ? ['label' => 'Hadir (Ambil Race Pack)', 'class' => 'badge-hadir']
                            : ['label' => 'Terdaftar', 'class' => 'badge-terdaftar'];
                        ?>
                        <div class="card bg-mint-soft border-sage-soft p-4">
                            <div class="mb-2">
                                <span class="lk-badge <?= esc($badgeDaftar['class']) ?>"><?= esc($badgeDaftar['label']) ?></span>
                            </div>

                            <h2 class="h5 fw-bold mb-2">Anda sudah terdaftar di event ini</h2>
                            <p class="small text-body-secondary mb-3">
                                Satu peserta hanya dapat mendaftar satu kategori pada event yang sama.
                            </p>

                            <div class="border-top border-bottom border-sage-soft py-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="small text-body-secondary">Nomor BIB</div>
                                        <div class="font-bib fs-2 lh-1 mt-1"><?= esc((string) ($pendaftaran['no_bib'] ?? '-')) ?></div>
                                    </div>
                                    <div class="text-end small">
                                        <?php if ($kategoriTerdaftarNama !== ''): ?>
                                            <div class="fw-semibold"><?= esc($kategoriTerdaftarNama) ?></div>
                                        <?php endif; ?>
                                        <div class="text-body-secondary">Jersey <?= esc((string) ($pendaftaran['ukuran_jersey'] ?? '-')) ?></div>
                                    </div>
                                </div>
                            </div>

                            <?php if (! empty($pendaftaran['nama_wali'])): ?>
                                <div class="small text-body-secondary mb-3">
                                    Nama wali tercatat: <strong class="text-body"><?= esc((string) $pendaftaran['nama_wali']) ?></strong>.
                                    Bawa surat izin wali saat pengambilan paket lomba (race pack).
                                </div>
                            <?php endif; ?>

                            <div class="d-grid gap-2">
                                <a href="<?= site_url('tiket/' . (int) $pendaftaran['id']) ?>" class="btn btn-primary py-2">
                                    Lihat Tiket &amp; BIB
                                </a>
                                <a href="<?= site_url('riwayat') ?>" class="btn btn-outline-primary py-2">
                                    Buka Riwayat Saya
                                </a>
                            </div>
                        </div>

                    <?php elseif (! $isLoggedIn): ?>
                        <div class="card p-4">
                            <h2 class="h5 fw-bold mb-2">Masuk untuk mendaftar</h2>
                            <p class="small text-body-secondary mb-4">
                                Masuk dengan akun peserta Anda agar sistem dapat memvalidasi batas usia kategori dan menerbitkan nomor BIB.
                            </p>
                            <div class="d-grid gap-2">
                                <a href="<?= site_url('login') ?>" class="btn btn-primary py-2">
                                    Masuk ke Akun
                                </a>
                                <a href="<?= site_url('register') ?>" class="btn btn-outline-primary py-2">
                                    Daftar Akun Baru
                                </a>
                            </div>
                        </div>

                    <?php elseif (! $pendaftaranDibuka): ?>
                        <div class="card p-4">
                            <div class="mb-2">
                                <span class="lk-badge <?= esc($badgeEvent['class']) ?>"><?= esc($badgeEvent['label']) ?></span>
                            </div>
                            <h2 class="h5 fw-bold mb-2">Pendaftaran tidak tersedia</h2>
                            <p class="small text-body-secondary mb-4">
                                <?php if ($lewatBatas): ?>
                                    Batas waktu pendaftaran untuk event ini telah berakhir pada <?= esc($formatTanggal($event['batas_daftar'] ?? null, true)) ?>.
                                <?php else: ?>
                                    Pendaftaran untuk event ini sedang ditutup oleh penyelenggara.
                                <?php endif; ?>
                            </p>
                            <a href="<?= site_url('/') ?>" class="btn btn-outline-primary w-100 py-2">
                                Lihat Event Lainnya
                            </a>
                        </div>

                    <?php elseif ($semuaPenuh): ?>
                        <div class="card p-4">
                            <div class="mb-2">
                                <span class="lk-badge badge-penuh">Kuota Penuh</span>
                            </div>
                            <h2 class="h5 fw-bold mb-2">Seluruh kategori sudah penuh</h2>
                            <p class="small text-body-secondary mb-4">
                                Semua kursi pada kategori lari event ini telah terisi. Periksa kembali nanti apabila ada peserta yang membatalkan pendaftaran.
                            </p>
                            <a href="<?= site_url('/') ?>" class="btn btn-outline-primary w-100 py-2">
                                Kembali ke Daftar Event
                            </a>
                        </div>

                    <?php else: ?>
                        <div class="card p-4">
                            <h2 class="h5 fw-bold mb-1">Formulir Pendaftaran</h2>
                            <p class="small text-body-secondary mb-4">
                                Pendaftaran gratis tanpa transaksi pembayaran. Nomor BIB terbit langsung setelah dikirim.
                            </p>

                            <form method="post" action="<?= site_url('pendaftaran') ?>" data-lk-submit-lock="Mendaftarkan..." novalidate>
                                <?= csrf_field() ?>

                                <div class="mb-3">
                                    <label for="kategori_id" class="form-label">Kategori Lari</label>
                                    <select
                                        id="kategori_id"
                                        name="kategori_id"
                                        class="form-select <?= isset($errors['kategori_id']) ? 'is-invalid' : '' ?>"
                                        required
                                    >
                                        <option value="">Pilih kategori jarak</option>
                                        <?php foreach ($kategoriList as $kat): ?>
                                            <?php
                                            $katId = (string) ($kat['id'] ?? '');
                                            $sisa  = max(0, (int) ($kat['sisa_kuota'] ?? 0));
                                            $penuh = $sisa <= 0;
                                            ?>
                                            <option
                                                value="<?= esc($katId) ?>"
                                                <?= $oldKategori === $katId ? 'selected' : '' ?>
                                                <?= $penuh ? 'disabled' : '' ?>
                                            >
                                                <?= esc((string) ($kat['nama'] ?? '')) ?>
                                                (<?= esc($formatJarak($kat['jarak_km'] ?? 0)) ?>, min. <?= (int) ($kat['usia_min'] ?? 0) ?> th, <?= $penuh ? 'Kuota penuh' : 'sisa ' . $sisa ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php if (isset($errors['kategori_id'])): ?>
                                        <div class="invalid-feedback"><?= esc((string) $errors['kategori_id']) ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <span class="form-label d-block">Ukuran Jersey</span>
                                    <div class="lk-jersey-grid" role="radiogroup" aria-label="Pilih ukuran jersey">
                                        <?php foreach ($daftarJersey as $ukuran): ?>
                                            <div>
                                                <input
                                                    type="radio"
                                                    class="btn-check"
                                                    name="ukuran_jersey"
                                                    id="jersey_<?= esc($ukuran) ?>"
                                                    value="<?= esc($ukuran) ?>"
                                                    <?= $oldJersey === $ukuran ? 'checked' : '' ?>
                                                    required
                                                >
                                                <label class="lk-jersey-btn" for="jersey_<?= esc($ukuran) ?>">
                                                    <?= esc($ukuran) ?>
                                                </label>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php if (isset($errors['ukuran_jersey'])): ?>
                                        <div class="invalid-feedback d-block mt-1"><?= esc((string) $errors['ukuran_jersey']) ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="kontak_darurat_nama" class="form-label">Nama Kontak Darurat</label>
                                    <input
                                        type="text"
                                        id="kontak_darurat_nama"
                                        name="kontak_darurat_nama"
                                        value="<?= esc((string) old('kontak_darurat_nama')) ?>"
                                        class="form-control <?= isset($errors['kontak_darurat_nama']) ? 'is-invalid' : '' ?>"
                                        placeholder="Nama anggota keluarga atau kerabat"
                                        maxlength="100"
                                        required
                                    >
                                    <?php if (isset($errors['kontak_darurat_nama'])): ?>
                                        <div class="invalid-feedback"><?= esc((string) $errors['kontak_darurat_nama']) ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="kontak_darurat_telp" class="form-label">Telepon Kontak Darurat</label>
                                    <input
                                        type="tel"
                                        inputmode="tel"
                                        id="kontak_darurat_telp"
                                        name="kontak_darurat_telp"
                                        value="<?= esc((string) old('kontak_darurat_telp')) ?>"
                                        class="form-control <?= isset($errors['kontak_darurat_telp']) ? 'is-invalid' : '' ?>"
                                        placeholder="Contoh: 081234567890"
                                        maxlength="20"
                                        required
                                    >
                                    <?php if (isset($errors['kontak_darurat_telp'])): ?>
                                        <div class="invalid-feedback"><?= esc((string) $errors['kontak_darurat_telp']) ?></div>
                                    <?php endif; ?>
                                </div>

                                <?php if ($perluWali): ?>
                                    <div class="lk-wali-box mb-3">
                                        <div class="mb-2">
                                            <span class="lk-badge badge-izin-wali">Peserta di Bawah 17 Tahun</span>
                                        </div>
                                        <p class="small text-body-secondary mb-2">
                                            Usia Anda pada hari pelaksanaan berada di bawah 17 tahun. Isi nama orang tua atau wali, dan bawa surat izin wali bertanda tangan saat pengambilan paket lomba (race pack).
                                        </p>
                                        <label for="nama_wali" class="form-label">Nama Orang Tua / Wali</label>
                                        <input
                                            type="text"
                                            id="nama_wali"
                                            name="nama_wali"
                                            value="<?= esc((string) old('nama_wali')) ?>"
                                            class="form-control <?= isset($errors['nama_wali']) ? 'is-invalid' : '' ?>"
                                            placeholder="Masukkan nama lengkap wali"
                                            maxlength="100"
                                            required
                                        >
                                        <?php if (isset($errors['nama_wali'])): ?>
                                            <div class="invalid-feedback"><?= esc((string) $errors['nama_wali']) ?></div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>

                                <div class="lk-waiver-box mb-4 <?= isset($errors['setuju_waiver']) ? 'is-invalid' : '' ?>">
                                    <div class="form-check">
                                        <input
                                            class="form-check-input <?= isset($errors['setuju_waiver']) ? 'is-invalid' : '' ?>"
                                            type="checkbox"
                                            id="setuju_waiver"
                                            name="setuju_waiver"
                                            value="1"
                                            <?= $oldWaiver === '1' ? 'checked' : '' ?>
                                            required
                                        >
                                        <label class="form-check-label small" for="setuju_waiver">
                                            Saya menyatakan dalam kondisi sehat untuk mengikuti kegiatan lari ini, menanggung risiko keselamatan diri sendiri selama kegiatan, dan bersedia mematuhi seluruh ketentuan panitia.
                                        </label>
                                    </div>
                                    <?php if (isset($errors['setuju_waiver'])): ?>
                                        <div class="invalid-feedback d-block mt-1"><?= esc((string) $errors['setuju_waiver']) ?></div>
                                    <?php endif; ?>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-2">
                                    Daftar &amp; Dapatkan Nomor BIB
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="lk-hero">
    <div class="lk-container lk-hero-grid">
        <div>
            <h1 class="lk-hero-title">Daftar fun run kampus tanpa antre formulir ganda</h1>
            <p class="lk-hero-desc">
                Pilih kategori 5K atau 10K, pantau sisa kuota secara langsung, dan terima nomor BIB otomatis setelah mendaftar.
            </p>
            <div class="lk-hero-actions">
                <a href="#daftar-event" class="lk-btn lk-btn-primary lk-btn-lg">Lihat Daftar Event</a>
                <a href="#alur-pendaftaran" class="lk-btn lk-btn-outline lk-btn-lg">Cara Mendaftar</a>
            </div>
        </div>

        <div class="lk-hero-media">
            <div class="lk-image-placeholder lk-image-placeholder-hero" aria-label="Slot gambar hero">
                <span>Area Gambar Hero</span>
            </div>
        </div>
    </div>
</section>

<!-- Event yang Sedang Dibuka -->
<section id="daftar-event" class="lk-section">
    <div class="lk-container">
        <div class="lk-section-header">
            <h2 class="lk-section-title">Event yang sedang dibuka</h2>
            <p class="lk-section-subtitle">
                Buka rincian kegiatan untuk melihat syarat usia minimal, sisa kursi per kategori, dan formulir pendaftaran.
            </p>
        </div>

        <div class="lk-event-grid">
            <!-- Card 1 -->
            <article class="lk-event-card">
                <div class="lk-image-placeholder lk-image-placeholder-card" aria-label="Slot poster Campus Morning Run 2027">
                    <span>Area Gambar Event</span>
                </div>
                <div class="lk-event-body">
                    <div class="lk-event-top">
                        <span class="lk-badge lk-badge-open">Dibuka</span>
                        <span class="lk-event-fee">Gratis (Tanpa Pembayaran)</span>
                    </div>

                    <h3 class="lk-event-title">Campus Morning Run 2027</h3>
                    <p class="lk-event-org">Komunitas Lari Mahasiswa Nusantara (Simulasi)</p>

                    <div class="lk-event-meta">
                        <span><strong>Minggu, 14 Maret 2027</strong> | Lapangan Utama Kampus Terpadu</span>
                        <span>Batas pendaftaran: 10 Maret 2027, pukul 23:59 WIB</span>
                    </div>

                    <div class="lk-quota-list">
                        <span class="lk-quota-pill">5K: Sisa 42/200 (Min. 12 th)</span>
                        <span class="lk-quota-pill is-full">10K: Penuh (Min. 17 th)</span>
                    </div>

                    <div class="lk-event-footer">
                        <a href="<?= site_url('event/1') ?>" class="lk-btn lk-btn-primary lk-btn-block">
                            Lihat Detail Event
                        </a>
                    </div>
                </div>
            </article>

            <!-- Card 2 -->
            <article class="lk-event-card">
                <div class="lk-image-placeholder lk-image-placeholder-card" aria-label="Slot poster Botanical Park Fun Run 2027">
                    <span>Area Gambar Event</span>
                </div>
                <div class="lk-event-body">
                    <div class="lk-event-top">
                        <span class="lk-badge lk-badge-open">Dibuka</span>
                        <span class="lk-event-fee">Gratis (Tanpa Pembayaran)</span>
                    </div>

                    <h3 class="lk-event-title">Botanical Park Fun Run 2027</h3>
                    <p class="lk-event-org">Unit Kegiatan Olahraga Kampus (Simulasi)</p>

                    <div class="lk-event-meta">
                        <span><strong>Minggu, 11 April 2027</strong> | Taman Raya Kota</span>
                        <span>Batas pendaftaran: 7 April 2027, pukul 23:59 WIB</span>
                    </div>

                    <div class="lk-quota-list">
                        <span class="lk-quota-pill">5K: Sisa 118/200 (Min. 12 th)</span>
                        <span class="lk-quota-pill">10K: Sisa 64/100 (Min. 17 th)</span>
                    </div>

                    <div class="lk-event-footer">
                        <a href="<?= site_url('event/2') ?>" class="lk-btn lk-btn-primary lk-btn-block">
                            Lihat Detail Event
                        </a>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>

<!-- Alur Pendaftaran Peserta -->
<section id="alur-pendaftaran" class="lk-steps-section">
    <div class="lk-container">
        <div class="lk-section-header">
            <h2 class="lk-section-title">Alur pendaftaran peserta</h2>
            <p class="lk-section-subtitle">
                Empat langkah dari pembuatan akun sampai penerbitan nomor BIB otomatis.
            </p>
        </div>

        <div class="lk-steps-grid">
            <div class="lk-step-card">
                <span class="lk-step-num">1</span>
                <h3 class="lk-step-title">Buat akun peserta</h3>
                <p class="lk-step-desc">
                    Isi nama, nomor HP, jenis kelamin, dan tanggal lahir untuk pemeriksaan usia otomatis.
                </p>
            </div>

            <div class="lk-step-card">
                <span class="lk-step-num">2</span>
                <h3 class="lk-step-title">Pilih kategori lari</h3>
                <p class="lk-step-desc">
                    Buka detail event, cek batas usia minimal, lalu pilih kategori 5K atau 10K yang masih tersedia.
                </p>
            </div>

            <div class="lk-step-card">
                <span class="lk-step-num">3</span>
                <h3 class="lk-step-title">Lengkapi data dan waiver</h3>
                <p class="lk-step-desc">
                    Pilih ukuran jersey, isi kontak darurat, nama wali bila di bawah 17 tahun, lalu centang waiver.
                </p>
            </div>

            <div class="lk-step-card">
                <span class="lk-step-num">4</span>
                <h3 class="lk-step-title">Simpan tiket dan BIB</h3>
                <p class="lk-step-desc">
                    Nomor BIB terbit otomatis untuk pengambilan race pack. Pembatalan tersedia sebelum batas daftar.
                </p>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>

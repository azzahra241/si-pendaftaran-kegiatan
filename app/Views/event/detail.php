<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<main class="lk-detail-main">
    <div class="lk-container">
        <nav class="lk-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= site_url('/') ?>">Beranda</a>
            <span aria-hidden="true">/</span>
            <span class="lk-breadcrumb-current"><?= esc($event['nama']) ?></span>
        </nav>

        <div class="lk-detail-grid">
            <!-- Kolom Kiri: Info Event & Kategori -->
            <div class="lk-detail-left">
                <div class="lk-image-placeholder lk-image-placeholder-detail" aria-label="Slot gambar <?= esc($event['nama']) ?>">
                    <span>Area Gambar Event</span>
                </div>

                <section class="lk-card">
                    <div class="lk-event-top">
                        <span class="lk-badge lk-badge-open">Dibuka</span>
                        <span class="lk-event-fee">Gratis (Tanpa Pembayaran)</span>
                    </div>

                    <h1 class="lk-detail-title"><?= esc($event['nama']) ?></h1>
                    <p class="lk-detail-org">Penyelenggara: <?= esc($event['penyelenggara']) ?></p>

                    <div class="lk-info-grid">
                        <div class="lk-info-box">
                            <span class="lk-info-label">Tanggal Event</span>
                            <span class="lk-info-value"><?= esc($event['tanggal_event']) ?></span>
                        </div>
                        <div class="lk-info-box">
                            <span class="lk-info-label">Batas Pendaftaran</span>
                            <span class="lk-info-value"><?= esc($event['batas_daftar']) ?></span>
                        </div>
                    </div>

                    <div class="lk-info-box is-full">
                        <span class="lk-info-label">Lokasi Start dan Pengambilan Race Pack</span>
                        <span class="lk-info-value"><?= esc($event['lokasi']) ?></span>
                    </div>

                    <p class="lk-detail-desc"><?= esc($event['deskripsi']) ?></p>
                </section>

                <section class="lk-card">
                    <h2 class="lk-card-heading">Kategori Lari dan Sisa Kuota</h2>

                    <div class="lk-kategori-list">
                        <?php foreach ($kategoriList as $kat): ?>
                            <?php $penuh = $kat['sisa_kuota'] <= 0; ?>
                            <div class="lk-kategori-item">
                                <div>
                                    <div class="lk-kategori-name">
                                        <?= esc($kat['nama']) ?> (<?= esc($kat['jarak_km']) ?> km)
                                    </div>
                                    <div class="lk-kategori-sub">
                                        Usia minimal <?= esc($kat['usia_min']) ?> tahun | Nomor BIB mulai <?= esc($kat['bib_awal']) ?>
                                    </div>
                                </div>

                                <div class="lk-kategori-right">
                                    <span class="lk-kategori-count">
                                        Terisi <?= esc($kat['terisi']) ?> / <?= esc($kat['kuota']) ?>
                                    </span>
                                    <?php if ($penuh): ?>
                                        <span class="lk-badge lk-badge-full">Kuota Penuh</span>
                                    <?php else: ?>
                                        <span class="lk-badge lk-badge-open">Tersisa <?= esc($kat['sisa_kuota']) ?> kursi</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>

            <!-- Kolom Kanan: Formulir Pendaftaran -->
            <aside class="lk-card">
                <h2 class="lk-card-heading" style="margin-bottom: 4px;">Formulir Pendaftaran</h2>
                <p class="lk-event-org" style="margin-bottom: 18px;">
                    Peserta masuk sebagai <?= esc($userName ?? 'Nadia Kartika') ?> (usia pada hari event: 16 tahun).
                </p>

                <?= view('partials/alerts') ?>

                <form action="<?= site_url('pendaftaran') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="lk-form-group">
                        <label for="kategori_id" class="lk-label">Kategori Lari</label>
                        <select id="kategori_id" name="kategori_id" class="lk-select" required>
                            <?php foreach ($kategoriList as $kat): ?>
                                <?php $penuh = $kat['sisa_kuota'] <= 0; ?>
                                <option value="<?= esc($kat['id']) ?>" <?= $penuh ? 'disabled' : '' ?>>
                                    <?= esc($kat['nama']) ?>
                                    <?= $penuh ? '(Kuota Penuh)' : '(Sisa ' . $kat['sisa_kuota'] . ' kursi, min. ' . $kat['usia_min'] . ' th)' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="lk-form-group">
                        <span class="lk-label">Ukuran Jersey</span>
                        <div class="lk-jersey-grid">
                            <?php foreach (['S', 'M', 'L', 'XL', 'XXL'] as $size): ?>
                                <label class="lk-jersey-option">
                                    <input
                                        type="radio"
                                        name="ukuran_jersey"
                                        value="<?= $size ?>"
                                        <?= $size === 'L' ? 'checked' : '' ?>
                                    >
                                    <span><?= $size ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="lk-form-group">
                        <label for="kontak_darurat_nama" class="lk-label">Nama Kontak Darurat</label>
                        <input
                            type="text"
                            id="kontak_darurat_nama"
                            name="kontak_darurat_nama"
                            class="lk-input"
                            placeholder="Budi Santoso"
                            value="Budi Santoso"
                            required
                        >
                    </div>

                    <div class="lk-form-group">
                        <label for="kontak_darurat_telp" class="lk-label">Nomor Telepon Kontak Darurat</label>
                        <input
                            type="tel"
                            id="kontak_darurat_telp"
                            name="kontak_darurat_telp"
                            class="lk-input"
                            placeholder="0812-3456-7890"
                            value="0812-3456-7890"
                            required
                        >
                    </div>

                    <div class="lk-wali-box">
                        <p class="lk-wali-title">Data Wali (Tampil karena usia di bawah 17 tahun)</p>
                        <label for="nama_wali" class="lk-label">Nama Orang Tua atau Wali</label>
                        <input
                            type="text"
                            id="nama_wali"
                            name="nama_wali"
                            class="lk-input"
                            placeholder="Ratna Dewi"
                            value="Ratna Dewi"
                        >
                        <p class="lk-wali-note">
                            Bawa surat izin orang tua bertanda tangan saat pengambilan race pack. Sistem tidak menyimpan unggahan berkas.
                        </p>
                    </div>

                    <label class="lk-waiver-label">
                        <input type="checkbox" name="setuju_waiver" value="1" checked required>
                        <span>
                            Saya menyatakan dalam kondisi sehat untuk mengikuti kegiatan lari ini dan menanggung risiko pribadi selama acara berlangsung.
                        </span>
                    </label>

                    <button type="submit" class="lk-btn lk-btn-primary lk-btn-block lk-btn-lg">
                        Daftar Event Ini
                    </button>

                    <p class="lk-form-footnote">
                        Nomor BIB dibuat otomatis setelah ketiga tahap pemeriksaan lolos.
                    </p>
                </form>
            </aside>
        </div>
    </div>
</main>

<?= $this->endSection() ?>

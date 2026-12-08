<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<main class="lk-auth-main">
    <div class="lk-container">
        <div class="lk-auth-card is-wide">
            <div class="lk-auth-header">
                <h1 class="lk-auth-title">Buat Akun Peserta</h1>
                <p class="lk-auth-subtitle">
                    Lengkapi data diri berikut untuk pemeriksaan usia otomatis saat memilih kategori lari.
                </p>
            </div>

            <?= view('partials/alerts') ?>

            <form action="<?= site_url('register') ?>" method="post" onsubmit="return false;">
                <?= csrf_field() ?>

                <div class="lk-form-grid">
                    <div class="lk-form-group is-full">
                        <label for="nama" class="lk-label">Nama Lengkap</label>
                        <input
                            type="text"
                            id="nama"
                            name="nama"
                            class="lk-input"
                            placeholder="Contoh: Nadia Kartika"
                            value="<?= old('nama') ?>"
                            required
                        >
                    </div>

                    <div class="lk-form-group">
                        <label for="email" class="lk-label">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="lk-input"
                            placeholder="nama@mahasiswa.ac.id"
                            value="<?= old('email') ?>"
                            required
                        >
                    </div>

                    <div class="lk-form-group">
                        <label for="no_hp" class="lk-label">Nomor HP / WhatsApp</label>
                        <input
                            type="tel"
                            id="no_hp"
                            name="no_hp"
                            class="lk-input"
                            placeholder="081234567890"
                            value="<?= old('no_hp') ?>"
                            required
                        >
                    </div>

                    <div class="lk-form-group">
                        <label for="tanggal_lahir" class="lk-label">Tanggal Lahir</label>
                        <input
                            type="date"
                            id="tanggal_lahir"
                            name="tanggal_lahir"
                            class="lk-input"
                            value="<?= old('tanggal_lahir') ?>"
                            required
                        >
                    </div>

                    <div class="lk-form-group">
                        <label for="jenis_kelamin" class="lk-label">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="lk-select" required>
                            <option value="">Pilih jenis kelamin</option>
                            <option value="L" <?= old('jenis_kelamin') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                            <option value="P" <?= old('jenis_kelamin') === 'P' ? 'selected' : '' ?>>Perempuan</option>
                        </select>
                    </div>

                    <div class="lk-form-group">
                        <label for="password" class="lk-label">Kata Sandi</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="lk-input"
                            placeholder="Minimal 8 karakter"
                            required
                        >
                    </div>

                    <div class="lk-form-group">
                        <label for="password_konfirmasi" class="lk-label">Konfirmasi Kata Sandi</label>
                        <input
                            type="password"
                            id="password_konfirmasi"
                            name="password_konfirmasi"
                            class="lk-input"
                            placeholder="Ulangi kata sandi"
                            required
                        >
                    </div>
                </div>

                <button type="submit" class="lk-btn lk-btn-primary lk-btn-block lk-btn-lg">
                    Daftar Akun
                </button>
            </form>

            <div class="lk-demo-note">
                Mode pratinjau tampilan front-end: form belum terhubung ke backend/database.
            </div>

            <div class="lk-auth-footer">
                Sudah memiliki akun?
                <a href="<?= site_url('login') ?>" class="lk-link">Masuk di sini</a>
            </div>
        </div>
    </div>
</main>

<?= $this->endSection() ?>

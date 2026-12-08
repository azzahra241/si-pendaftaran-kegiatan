<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<main class="lk-auth-main">
    <div class="lk-container">
        <div class="lk-auth-card">
            <div class="lk-auth-header">
                <h1 class="lk-auth-title">Masuk ke LariKuy</h1>
                <p class="lk-auth-subtitle">
                    Gunakan akun peserta Anda untuk mendaftar event dan memantau nomor BIB.
                </p>
            </div>

            <?= view('partials/alerts') ?>

            <form action="<?= site_url('login') ?>" method="post" onsubmit="return false;">
                <?= csrf_field() ?>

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
                    <label for="password" class="lk-label">Kata Sandi</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="lk-input"
                        placeholder="Masukkan kata sandi"
                        required
                    >
                </div>

                <div class="lk-form-row">
                    <label class="lk-checkbox-label">
                        <input type="checkbox" name="ingat" value="1">
                        <span>Ingat saya</span>
                    </label>
                    <a href="<?= site_url('lupa-password') ?>" class="lk-link">Lupa password?</a>
                </div>

                <button type="submit" class="lk-btn lk-btn-primary lk-btn-block lk-btn-lg">
                    Masuk
                </button>
            </form>

            <div class="lk-demo-note">
                Mode pratinjau tampilan front-end: form belum terhubung ke backend/database.
            </div>

            <div class="lk-auth-footer">
                Belum punya akun peserta?
                <a href="<?= site_url('register') ?>" class="lk-link">Daftar Akun</a>
            </div>
        </div>
    </div>
</main>

<?= $this->endSection() ?>

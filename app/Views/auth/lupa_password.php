<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<main class="lk-auth-main">
    <div class="lk-container">
        <div class="lk-auth-card">
            <div class="lk-auth-header">
                <h1 class="lk-auth-title">Lupa Kata Sandi</h1>
                <p class="lk-auth-subtitle">
                    Masukkan email akun LariKuy Anda untuk menerima tautan pengaturan ulang kata sandi.
                </p>
            </div>

            <?= view('partials/alerts') ?>

            <form action="<?= site_url('lupa-password') ?>" method="post" onsubmit="return false;">
                <?= csrf_field() ?>

                <div class="lk-form-group">
                    <label for="email" class="lk-label">Email Terdaftar</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="lk-input"
                        placeholder="nama@mahasiswa.ac.id"
                        required
                    >
                </div>

                <button type="submit" class="lk-btn lk-btn-primary lk-btn-block lk-btn-lg">
                    Kirim Tautan Reset
                </button>
            </form>

            <div class="lk-demo-note">
                Mode pratinjau tampilan front-end: form belum terhubung ke backend/database.
            </div>

            <div class="lk-auth-footer">
                Ingat kata sandi Anda?
                <a href="<?= site_url('login') ?>" class="lk-link">Kembali ke halaman Masuk</a>
            </div>
        </div>
    </div>
</main>

<?= $this->endSection() ?>

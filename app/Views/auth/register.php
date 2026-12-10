<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Daftar Akun - LariKuy<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$errors    = session()->getFlashdata('errors');
$errors    = is_array($errors) ? $errors : [];
$oldGender = (string) old('jenis_kelamin');
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-7">
                <div class="text-center mb-4">
                    <img src="<?= base_url('img/logo-larikuy.svg') ?>" alt="" width="48" height="41" class="mb-3">
                    <h1 class="h3 fw-bold mb-1">Buat Akun Peserta</h1>
                    <p class="text-body-secondary mb-0">
                        Lengkapi data diri Anda untuk mulai mendaftar pada kegiatan fun run yang dibuka.
                    </p>
                </div>

                <?= view('partials/alerts') ?>

                <div class="card p-4 p-md-5">
                    <p class="small text-body-secondary mb-3">
                        Semua kolom di bawah wajib diisi agar sistem dapat memvalidasi usia kategori saat pendaftaran event.
                    </p>
                    <form method="post" action="<?= site_url('register') ?>" data-lk-submit-lock="Membuat akun..." novalidate>
                        <?= csrf_field() ?>

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input
                                    type="text"
                                    id="nama"
                                    name="nama"
                                    value="<?= esc((string) old('nama')) ?>"
                                    class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                                    placeholder="Masukkan nama sesuai identitas"
                                    minlength="3"
                                    maxlength="100"
                                    autocomplete="name"
                                    required
                                >
                                <?php if (isset($errors['nama'])): ?>
                                    <div class="invalid-feedback"><?= esc((string) $errors['nama']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="<?= esc((string) old('email')) ?>"
                                    class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                    placeholder="nama@email.com"
                                    autocomplete="email"
                                    required
                                >
                                <?php if (isset($errors['email'])): ?>
                                    <div class="invalid-feedback"><?= esc((string) $errors['email']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="no_hp" class="form-label">Nomor HP / WhatsApp</label>
                                <input
                                    type="tel"
                                    inputmode="tel"
                                    id="no_hp"
                                    name="no_hp"
                                    value="<?= esc((string) old('no_hp')) ?>"
                                    class="form-control <?= isset($errors['no_hp']) ? 'is-invalid' : '' ?>"
                                    placeholder="Contoh: 081234567890"
                                    maxlength="20"
                                    autocomplete="tel"
                                    required
                                >
                                <?php if (isset($errors['no_hp'])): ?>
                                    <div class="invalid-feedback"><?= esc((string) $errors['no_hp']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <select
                                    id="jenis_kelamin"
                                    name="jenis_kelamin"
                                    class="form-select <?= isset($errors['jenis_kelamin']) ? 'is-invalid' : '' ?>"
                                    required
                                >
                                    <option value="">Pilih jenis kelamin</option>
                                    <option value="Laki-laki" <?= $oldGender === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                                    <option value="Perempuan" <?= $oldGender === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                                </select>
                                <?php if (isset($errors['jenis_kelamin'])): ?>
                                    <div class="invalid-feedback"><?= esc((string) $errors['jenis_kelamin']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                <input
                                    type="date"
                                    id="tanggal_lahir"
                                    name="tanggal_lahir"
                                    value="<?= esc((string) old('tanggal_lahir')) ?>"
                                    max="<?= date('Y-m-d') ?>"
                                    class="form-control <?= isset($errors['tanggal_lahir']) ? 'is-invalid' : '' ?>"
                                    required
                                >
                                <?php if (isset($errors['tanggal_lahir'])): ?>
                                    <div class="invalid-feedback"><?= esc((string) $errors['tanggal_lahir']) ?></div>
                                <?php else: ?>
                                    <div class="form-text">
                                        Ketuk angka tahun di bagian atas kalender untuk mengganti tahun dengan cepat. Dipakai untuk cek batas usia kategori dan syarat wali (&lt; 17 tahun).
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group has-validation">
                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                                        placeholder="Minimal 6 karakter"
                                        minlength="6"
                                        autocomplete="new-password"
                                        required
                                    >
                                    <button
                                        type="button"
                                        class="btn lk-pass-toggle"
                                        data-lk-toggle-password="password"
                                        aria-pressed="false"
                                    >
                                        Tampilkan
                                    </button>
                                    <?php if (isset($errors['password'])): ?>
                                        <div class="invalid-feedback"><?= esc((string) $errors['password']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="konfirmasi_pass" class="form-label">Konfirmasi Password</label>
                                <div class="input-group has-validation">
                                    <input
                                        type="password"
                                        id="konfirmasi_pass"
                                        name="konfirmasi_pass"
                                        class="form-control <?= isset($errors['konfirmasi_pass']) ? 'is-invalid' : '' ?>"
                                        placeholder="Ulangi password"
                                        minlength="6"
                                        autocomplete="new-password"
                                        required
                                    >
                                    <button
                                        type="button"
                                        class="btn lk-pass-toggle"
                                        data-lk-toggle-password="konfirmasi_pass"
                                        aria-pressed="false"
                                    >
                                        Tampilkan
                                    </button>
                                    <?php if (isset($errors['konfirmasi_pass'])): ?>
                                        <div class="invalid-feedback"><?= esc((string) $errors['konfirmasi_pass']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 mt-4">
                            Buat Akun Peserta
                        </button>
                    </form>
                </div>

                <p class="text-center small text-body-secondary mt-3 mb-0">
                    Sudah punya akun?
                    <a href="<?= site_url('login') ?>" class="fw-semibold text-decoration-none">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Masuk - LariKuy<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
$errors = session()->getFlashdata('errors');
$errors = is_array($errors) ? $errors : [];
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-5">
                <div class="text-center mb-4">
                    <img src="<?= base_url('img/logo-larikuy.svg') ?>" alt="" width="48" height="41" class="mb-3">
                    <h1 class="h3 fw-bold mb-1">Masuk ke LariKuy</h1>
                    <p class="text-body-secondary mb-0">
                        Masuk menggunakan akun Anda untuk mendaftar event dan mengakses tiket BIB.
                    </p>
                </div>

                <?= view('partials/alerts') ?>

                <div class="card p-4">
                    <form method="post" action="<?= site_url('login') ?>" data-lk-submit-lock="Memproses..." novalidate>
                        <?= csrf_field() ?>

                        <div class="mb-3">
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

                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group has-validation">
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                                    placeholder="Masukkan password"
                                    autocomplete="current-password"
                                    minlength="6"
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

                        <button type="submit" class="btn btn-primary w-100 py-2">
                            Masuk
                        </button>
                    </form>
                </div>

                <p class="text-center small text-body-secondary mt-3 mb-0">
                    Belum punya akun peserta?
                    <a href="<?= site_url('register') ?>" class="fw-semibold text-decoration-none">Daftar akun</a>
                </p>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

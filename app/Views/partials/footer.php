<?php
$isLoggedIn = (bool) (session()->get('login') ?? false);
$userRole   = (string) (session()->get('role') ?? '');
?>
<footer class="footer-larikuy py-4 mt-auto">
    <div class="container">
        <div class="row align-items-center gy-3">
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <img src="<?= base_url('img/logo-larikuy.svg') ?>" alt="" width="28" height="24">
                    <span class="fw-bold text-body">LariKuy</span>
                </div>
                <p class="small text-body-secondary mb-0">
                    Sistem Informasi Pendaftaran Fun Run
                </p>
            </div>

            <div class="col-md-6">
                <ul class="list-inline d-flex flex-wrap gap-3 justify-content-md-end mb-0">
                    <li class="list-inline-item m-0">
                        <a href="<?= site_url('/') ?>" class="lk-footer-link">Beranda</a>
                    </li>
                    <?php if ($isLoggedIn): ?>
                        <li class="list-inline-item m-0">
                            <a href="<?= site_url('riwayat') ?>" class="lk-footer-link">Riwayat Saya</a>
                        </li>
                        <li class="list-inline-item m-0">
                            <a href="<?= site_url('profil') ?>" class="lk-footer-link">Profil Saya</a>
                        </li>
                        <?php if ($userRole === 'admin'): ?>
                            <li class="list-inline-item m-0">
                                <a href="<?= site_url('admin/dashboard') ?>" class="lk-footer-link">Panel Admin</a>
                            </li>
                        <?php endif; ?>
                    <?php else: ?>
                        <li class="list-inline-item m-0">
                            <a href="<?= site_url('login') ?>" class="lk-footer-link">Masuk</a>
                        </li>
                        <li class="list-inline-item m-0">
                            <a href="<?= site_url('register') ?>" class="lk-footer-link">Daftar Akun</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

        <hr class="border-sage-soft my-3">

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-1 small text-body-secondary">
            <span>Komunitas Lari (Simulasi)</span>
            <span>Pendaftaran gratis tanpa transaksi pembayaran</span>
        </div>
    </div>
</footer>

<?php
$isLoggedIn = $isLoggedIn ?? false;
?>
<footer class="lk-footer">
    <div class="lk-container">
        <div class="lk-footer-top">
            <div>
                <p class="lk-footer-brand">LariKuy</p>
                <p class="lk-footer-tagline">Sistem Informasi Pendaftaran Fun Run</p>
            </div>

            <ul class="lk-footer-links">
                <?php if ($isLoggedIn): ?>
                    <li><a href="<?= site_url('/') ?>">Beranda</a></li>
                    <li><a href="<?= site_url('riwayat') ?>">Riwayat Saya</a></li>
                    <li><a href="<?= site_url('profil') ?>">Profil Saya</a></li>
                <?php else: ?>
                    <li><a href="<?= site_url('/') ?>">Beranda</a></li>
                    <li><a href="<?= site_url('login') ?>">Masuk</a></li>
                    <li><a href="<?= site_url('register') ?>">Daftar Akun</a></li>
                <?php endif; ?>
            </ul>
        </div>

        <div class="lk-footer-bottom">
            Komunitas Lari
        </div>
    </div>
</footer>

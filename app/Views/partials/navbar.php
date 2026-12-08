<?php
$isLoggedIn = $isLoggedIn ?? false;
$activeNav  = $activeNav ?? '';
$userName   = $userName ?? 'Nadia Kartika';
?>
<header class="lk-navbar">
    <div class="lk-container lk-navbar-inner">
        <a href="<?= site_url('/') ?>" class="lk-brand">
            <span class="lk-brand-mark" aria-hidden="true"></span>
            <span>LariKuy</span>
        </a>

        <nav aria-label="Navigasi utama">
            <ul class="lk-nav-links">
                <?php if ($isLoggedIn): ?>
                    <li>
                        <a href="<?= site_url('/#daftar-event') ?>" class="lk-nav-link <?= $activeNav === 'event' ? 'is-active' : '' ?>">
                            Daftar Event
                        </a>
                    </li>
                    <li>
                        <a href="<?= site_url('riwayat') ?>" class="lk-nav-link <?= $activeNav === 'riwayat' ? 'is-active' : '' ?>">
                            Riwayat Saya
                        </a>
                    </li>
                <?php else: ?>
                    <li>
                        <a href="<?= site_url('/#daftar-event') ?>" class="lk-nav-link <?= $activeNav === 'event' ? 'is-active' : '' ?>">
                            Daftar Event
                        </a>
                    </li>
                    <li>
                        <a href="<?= site_url('/#alur-pendaftaran') ?>" class="lk-nav-link <?= $activeNav === 'alur' ? 'is-active' : '' ?>">
                            Alur Pendaftaran
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>

        <div class="lk-nav-actions">
            <?php if ($isLoggedIn): ?>
                <a href="<?= site_url('profil') ?>" class="lk-user-pill <?= $activeNav === 'profil' ? 'is-active' : '' ?>">
                    <?= esc($userName) ?>
                </a>
                <a href="<?= site_url('login') ?>" class="lk-btn lk-btn-outline">Keluar</a>
            <?php else: ?>
                <a href="<?= site_url('login') ?>" class="lk-btn lk-btn-outline">Masuk</a>
                <a href="<?= site_url('register') ?>" class="lk-btn lk-btn-primary">Daftar Akun</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<?php
$isLoggedIn = (bool) (session()->get('login') ?? false);
$userName   = trim((string) (session()->get('nama') ?? ''));
if ($userName === '') {
    $userName = 'Peserta';
}
$userRole   = (string) (session()->get('role') ?? '');

$currentUri = trim((string) uri_string(), '/');
if (! isset($activeNav) || $activeNav === null || $activeNav === '') {
    if ($currentUri === '' || str_starts_with($currentUri, 'event/')) {
        $activeNav = 'event';
    } elseif ($currentUri === 'riwayat' || str_starts_with($currentUri, 'tiket/')) {
        $activeNav = 'riwayat';
    } elseif ($currentUri === 'profil') {
        $activeNav = 'profil';
    } elseif ($currentUri === 'login') {
        $activeNav = 'login';
    } elseif ($currentUri === 'register') {
        $activeNav = 'register';
    } else {
        $activeNav = '';
    }
}

$words    = preg_split('/\s+/', $userName) ?: ['P'];
$initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
?>
<header class="sticky-top">
    <nav class="navbar navbar-expand-lg navbar-larikuy" aria-label="Navigasi utama">
        <div class="container">
            <a class="navbar-brand" href="<?= site_url('/') ?>">
                <img src="<?= base_url('img/logo-larikuy.svg') ?>" alt="" width="40" height="34" class="lk-brand-logo">
                <span>LariKuy</span>
            </a>

            <!-- Pintasan langsung & tombol menu berlabel khusus layar HP -->
            <div class="d-flex align-items-center gap-2 d-lg-none">
                <?php if ($isLoggedIn): ?>
                    <?php if ($activeNav === 'riwayat'): ?>
                        <a href="<?= site_url('profil') ?>" class="btn btn-outline-primary btn-sm px-3">
                            Profil
                        </a>
                    <?php else: ?>
                        <a href="<?= site_url('riwayat') ?>" class="btn btn-outline-primary btn-sm px-3">
                            Riwayat
                        </a>
                    <?php endif; ?>
                <?php else: ?>
                    <?php if ($activeNav === 'login'): ?>
                        <a href="<?= site_url('register') ?>" class="btn btn-primary btn-sm px-3">
                            Daftar
                        </a>
                    <?php else: ?>
                        <a href="<?= site_url('login') ?>" class="btn btn-primary btn-sm px-3">
                            Masuk
                        </a>
                    <?php endif; ?>
                <?php endif; ?>

                <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#lkNavbarMenu"
                    aria-controls="lkNavbarMenu"
                    aria-expanded="false"
                    aria-label="Buka atau tutup menu navigasi"
                >
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <line x1="4" y1="7" x2="20" y2="7"></line>
                        <line x1="4" y1="12" x2="20" y2="12"></line>
                        <line x1="4" y1="17" x2="20" y2="17"></line>
                    </svg>
                    <span>Menu</span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="lkNavbarMenu">
                <ul class="navbar-nav me-auto my-3 my-lg-0 ms-lg-4 gap-1 gap-lg-0">
                    <li class="nav-item">
                        <a
                            class="nav-link <?= $activeNav === 'event' ? 'active' : '' ?>"
                            href="<?= site_url('/') . '#daftar-event' ?>"
                            <?= $activeNav === 'event' ? 'aria-current="page"' : '' ?>
                        >
                            Daftar Event
                        </a>
                    </li>
                    <?php if ($isLoggedIn): ?>
                        <li class="nav-item">
                            <a
                                class="nav-link <?= $activeNav === 'riwayat' ? 'active' : '' ?>"
                                href="<?= site_url('riwayat') ?>"
                                <?= $activeNav === 'riwayat' ? 'aria-current="page"' : '' ?>
                            >
                                Riwayat Saya
                            </a>
                        </li>
                        <?php if ($userRole === 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= site_url('admin/dashboard') ?>">
                                    Panel Admin
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= site_url('/') . '#alur-pendaftaran' ?>">
                                Alur Pendaftaran
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>

                <div class="d-grid d-lg-flex align-items-lg-center gap-2 pb-2 pb-lg-0">
                    <?php if ($isLoggedIn): ?>
                        <a
                            href="<?= site_url('profil') ?>"
                            class="lk-user-pill <?= $activeNav === 'profil' ? 'active' : '' ?>"
                            <?= $activeNav === 'profil' ? 'aria-current="page"' : '' ?>
                            title="Buka profil <?= esc($userName) ?>"
                        >
                            <span class="lk-user-pill-avatar" aria-hidden="true"><?= esc($initials) ?></span>
                            <span class="text-truncate"><?= esc($userName) ?></span>
                        </a>
                        <a href="<?= site_url('logout') ?>" class="btn btn-outline-primary btn-sm px-3 py-2 py-lg-1">
                            Keluar
                        </a>
                    <?php else: ?>
                        <a
                            href="<?= site_url('login') ?>"
                            class="btn btn-outline-primary btn-sm px-3 py-2 py-lg-1"
                            <?= $activeNav === 'login' ? 'aria-current="page"' : '' ?>
                        >
                            Masuk
                        </a>
                        <a href="<?= site_url('register') ?>" class="btn btn-primary btn-sm px-3 py-2 py-lg-1">
                            Daftar Akun
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>

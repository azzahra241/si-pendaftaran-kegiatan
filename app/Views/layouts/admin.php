<?php
$uriPath = trim(uri_string(), '/');
if (isset($activeMenu)) {
    // pakai nilai eksplisit jika dikirim controller
} elseif (str_contains($uriPath, 'kategori')) {
    $activeMenu = 'kategori';
} elseif (str_contains($uriPath, 'admin/event') || str_contains($uriPath, 'preview/admin/event')) {
    $activeMenu = 'event';
} elseif (str_contains($uriPath, 'admin/peserta') || str_contains($uriPath, 'preview/admin/peserta')) {
    $activeMenu = 'peserta';
} elseif (str_contains($uriPath, 'admin/checkin') || str_contains($uriPath, 'preview/admin/checkin')) {
    $activeMenu = 'checkin';
} elseif (str_contains($uriPath, 'admin/laporan') || str_contains($uriPath, 'preview/admin/laporan')) {
    $activeMenu = 'laporan';
} else {
    $activeMenu = 'dashboard';
}
$adminName = $adminName ?? (session()->get('nama') ?? 'Az-Zahra');
$initials  = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', (string) $adminName) ?: 'AZ', 0, 2));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'LariKuy Admin - Panel Panitia Fun Run') ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('img/logo-larikuy.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Nunito+Sans:opsz,wght@6..12,400;6..12,500;6..12,600;6..12,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('bootstrap/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/larikuy.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/admin.css') ?>">
</head>
<body>
    <!-- Mobile & Tablet Top Navbar (< 992px) -->
    <header class="navbar bg-white border-bottom sticky-top d-lg-none lk-no-print">
        <div class="container-fluid px-3">
            <a href="<?= site_url('admin/dashboard') ?>" class="d-flex align-items-center gap-2 text-decoration-none">
                <img src="<?= base_url('img/logo-larikuy.svg') ?>" alt="Logo LariKuy" width="32" height="32" class="rounded-2 flex-shrink-0">
                <div>
                    <div class="fw-bold text-dark lh-sm" style="font-size: 0.92rem;">LariKuy Admin</div>
                    <div class="text-secondary" style="font-size: 0.7rem;">Panel Panitia Fun Run</div>
                </div>
            </a>

            <button
                class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-1 fw-semibold"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#lkAdminSidebar"
                aria-controls="lkAdminSidebar"
                aria-label="Buka menu navigasi admin"
            >
                <span aria-hidden="true">&#9776;</span>
                <span>Menu</span>
            </button>
        </div>
    </header>

    <div class="lk-admin-shell d-flex flex-column flex-lg-row">
        <!-- Sidebar (Offcanvas drawer di HP/Tablet, Sticky sidebar di Laptop >= 992px) -->
        <aside
            class="offcanvas-lg offcanvas-start lk-admin-sidebar lk-no-print"
            tabindex="-1"
            id="lkAdminSidebar"
            aria-labelledby="lkAdminSidebarLabel"
        >
            <div class="offcanvas-header border-bottom d-lg-none">
                <div class="d-flex align-items-center gap-2" id="lkAdminSidebarLabel">
                    <img src="<?= base_url('img/logo-larikuy.svg') ?>" alt="Logo LariKuy" width="32" height="32" class="rounded-2">
                    <div>
                        <div class="fw-bold text-dark lh-sm" style="font-size: 0.92rem;">LariKuy Admin</div>
                        <div class="text-secondary" style="font-size: 0.7rem;">Panel Panitia Fun Run</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#lkAdminSidebar" aria-label="Tutup menu"></button>
            </div>

            <div class="offcanvas-body d-flex flex-column justify-content-between p-3 h-100">
                <div>
                    <a href="<?= site_url('admin/dashboard') ?>" class="d-none d-lg-flex align-items-center gap-2 text-decoration-none pb-3 mb-3 border-bottom">
                        <img src="<?= base_url('img/logo-larikuy.svg') ?>" alt="Logo LariKuy" width="36" height="36" class="rounded-2 flex-shrink-0">
                        <div>
                            <div class="fw-bold text-dark lh-sm" style="font-size: 0.95rem;">LariKuy Admin</div>
                            <div class="text-secondary" style="font-size: 0.72rem;">Panel Panitia Fun Run</div>
                        </div>
                    </a>

                    <nav aria-label="Menu Admin">
                        <ul class="nav flex-column gap-1 lk-admin-nav">
                            <li class="nav-item">
                                <a href="<?= site_url('admin/dashboard') ?>" class="nav-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>">
                                    Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= site_url('admin/event') ?>" class="nav-link <?= $activeMenu === 'event' ? 'active' : '' ?>">
                                    Kelola Event
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= site_url('admin/event/1/kategori') ?>" class="nav-link <?= $activeMenu === 'kategori' ? 'active' : '' ?>">
                                    Kelola Kategori
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= site_url('admin/peserta') ?>" class="nav-link <?= $activeMenu === 'peserta' ? 'active' : '' ?>">
                                    Daftar Peserta
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= site_url('admin/checkin') ?>" class="nav-link <?= $activeMenu === 'checkin' ? 'active' : '' ?>">
                                    Check-in Race Pack
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= site_url('admin/laporan') ?>" class="nav-link <?= $activeMenu === 'laporan' ? 'active' : '' ?>">
                                    Laporan
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>

                <div class="pt-3 border-top mt-4">
                    <div class="d-flex align-items-center gap-2 mb-3 px-1">
                        <span class="lk-admin-avatar"><?= esc($initials) ?></span>
                        <div class="min-w-0">
                            <div class="fw-bold text-dark text-truncate" style="font-size: 0.82rem;"><?= esc($adminName) ?></div>
                            <div class="text-secondary" style="font-size: 0.72rem;">Admin Panitia</div>
                        </div>
                    </div>
                    <a href="<?= site_url('logout') ?>" class="btn btn-outline-danger btn-sm w-100 fw-semibold">
                        Logout
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-grow-1 min-w-0 p-3 p-md-4">
            <div class="container-fluid px-0">
                <?= view('partials/alerts') ?>
                <?= $this->renderSection('content') ?>
            </div>
        </main>
    </div>

    <script src="<?= base_url('bootstrap/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>

<?php
ob_start();
$this->renderSection('title');
$lkSectionTitle = trim((string) ob_get_clean());
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $lkSectionTitle !== '' ? $lkSectionTitle : esc((string) ($title ?? 'LariKuy - Sistem Informasi Pendaftaran Fun Run')) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= base_url('img/logo-larikuy.svg') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Nunito+Sans:opsz,wght@6..12,400;6..12,500;6..12,600;6..12,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('bootstrap/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/larikuy.css') ?>">
    <?= $this->renderSection('styles') ?>
</head>
<body class="lk-shell">
    <a class="visually-hidden-focusable lk-skip-link" href="#konten-utama">Lewati ke konten utama</a>

    <?= view('partials/navbar', [
        'activeNav' => $activeNav ?? null,
    ]) ?>

    <main id="konten-utama" class="lk-main">
        <?= $this->renderSection('content') ?>
    </main>

    <?= view('partials/footer') ?>

    <script src="<?= base_url('bootstrap/bootstrap.bundle.min.js') ?>"></script>
    <script>
    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (!form || !form.hasAttribute('data-lk-submit-lock')) {
            return;
        }
        var btn = form.querySelector('button[type="submit"]');
        if (!btn || btn.disabled) {
            return;
        }
        if (!btn.hasAttribute('data-lk-orig-text')) {
            btn.setAttribute('data-lk-orig-text', btn.textContent);
        }
        btn.disabled = true;
        var label = form.getAttribute('data-lk-submit-lock');
        if (label) {
            btn.textContent = label;
        }
    });

    window.addEventListener('pageshow', function () {
        document.querySelectorAll('form[data-lk-submit-lock] button[type="submit"][data-lk-orig-text]').forEach(function (btn) {
            btn.disabled = false;
            btn.textContent = btn.getAttribute('data-lk-orig-text');
        });
    });

    document.addEventListener('click', function (event) {
        var navLink = event.target.closest('#lkNavbarMenu a.nav-link[href*="#"]');
        if (navLink) {
            var menuEl = document.getElementById('lkNavbarMenu');
            if (menuEl && menuEl.classList.contains('show') && window.bootstrap && window.bootstrap.Collapse) {
                window.bootstrap.Collapse.getOrCreateInstance(menuEl).hide();
            }
        }

        var btn = event.target.closest('[data-lk-toggle-password]');
        if (!btn) {
            return;
        }
        var targetId = btn.getAttribute('data-lk-toggle-password');
        var input = targetId ? document.getElementById(targetId) : null;
        if (!input) {
            return;
        }
        var tampil = input.type === 'password';
        input.type = tampil ? 'text' : 'password';
        btn.textContent = tampil ? 'Sembunyikan' : 'Tampilkan';
        btn.setAttribute('aria-pressed', tampil ? 'true' : 'false');
    });
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>

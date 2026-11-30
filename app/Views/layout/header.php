<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title><?= esc($title ?? 'Halaman') ?> | <?= esc($appName ?? 'Admin') ?></title>

    <!-- Init tema: harus inline agar tema gelap/terang tidak berkedip saat dimuat -->
    <script>
        (() => {
            'use strict';
            const root = document.documentElement;
            if (root.getAttribute('data-lte-color-mode') === 'off') { return; }
            const KEY = 'lte-theme';
            let stored = null;
            try { stored = localStorage.getItem(KEY); } catch { /* localStorage tidak tersedia */ }
            const authored = root.getAttribute('data-bs-theme');
            let resolved = 'light';
            if (stored === 'dark' || stored === 'light') {
                resolved = stored;
            } else if (authored === 'dark' || authored === 'light') {
                resolved = authored;
            } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
                resolved = 'dark';
            }
            root.setAttribute('data-bs-theme', resolved);
            root.style.colorScheme = resolved;
            if (resolved !== authored) { root.setAttribute('data-lte-theme-resolved', ''); }
        })();
    </script>

    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="color-scheme" content="light dark">

    <!-- Aset lokal: public/assets (tanpa CDN, berjalan offline) -->
    <link rel="stylesheet" href="<?= base_url('assets/vendor/source-sans-3/source-sans-3.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/overlayscrollbars/css/overlayscrollbars.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap-icons/font/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css') ?>">

    <?= $this->renderSection('styles') ?>
</head>

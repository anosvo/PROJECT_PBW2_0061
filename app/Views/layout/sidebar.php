<?php
// Menu didefinisikan sebagai data: tambah halaman baru cukup menambah satu baris.
$menu = [
    ['label' => 'Dashboard',        'url' => 'dashboard', 'icon' => 'bi-speedometer2', 'match' => ['', 'dashboard']],
    ['label' => 'Profil Mahasiswa', 'url' => 'profil',    'icon' => 'bi-person-badge', 'match' => ['profil']],
];
?>
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="<?= base_url('/') ?>" class="brand-link">
            <img src="<?= base_url('assets/img/AdminLTELogo.png') ?>" alt="Logo" class="brand-image opacity-75 shadow">
            <span class="brand-text fw-light"><?= esc($appName ?? 'Admin') ?></span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2" aria-label="Menu utama">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
                <?php foreach ($menu as $item): ?>
                    <li class="nav-item">
                        <a href="<?= base_url($item['url']) ?>"
                           class="nav-link <?= in_array($segment ?? '', $item['match'], true) ? 'active' : '' ?>">
                            <i class="nav-icon bi <?= esc($item['icon'], 'attr') ?>"></i>
                            <p><?= esc($item['label']) ?></p>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </div>
</aside>

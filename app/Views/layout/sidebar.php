<?php

$menu = $menu ?? '';
?>
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <!-- Logo / nama aplikasi -->
    <div class="sidebar-brand">
        <a href="<?= base_url('dashboard') ?>" class="brand-link">
            <img src="<?= base_url('assets/adminlte/img/AdminLTELogo.png') ?>" alt="Logo"
                 class="brand-image opacity-75 shadow">
            <span class="brand-text fw-light">CI4 + AdminLTE</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <!-- Identitas singkat mahasiswa -->
        <div class="d-flex align-items-center px-3 py-3 border-bottom border-secondary-subtle">
            <img src="<?= base_url('assets/adminlte/img/potoku.jpeg') ?>"
                 class="rounded-circle shadow-sm me-2" width="40" height="40" alt="Foto">
            <div class="lh-sm overflow-hidden">
                <div class="fw-semibold text-truncate text-white"><?= esc($mahasiswa['nama']) ?></div>
                <small class="text-white-50"><?= esc($mahasiswa['nim']) ?></small>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" role="navigation" aria-label="Menu utama">
                <li class="nav-item">
                    <a href="<?= base_url('dashboard') ?>"
                       class="nav-link <?= $menu === 'dashboard' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('profil-mahasiswa') ?>"
                       class="nav-link <?= $menu === 'profil' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-person-badge"></i>
                        <p>Profil Mahasiswa</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>

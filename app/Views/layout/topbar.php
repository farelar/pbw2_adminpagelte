<?php

?>
<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <!-- Kiri: tombol buka/tutup sidebar (berfungsi juga di HP) -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Buka/tutup sidebar">
                    <i class="bi bi-list"></i>
                </a>
            </li>
            <li class="nav-item d-none d-md-block">
                <a href="<?= base_url('dashboard') ?>" class="nav-link fw-semibold">Tugas Pemrograman Web</a>
            </li>
        </ul>

        <!-- Kanan: info pengguna sederhana -->
        <ul class="navbar-nav ms-auto">
            <li class="nav-item d-none d-md-block">
                <a class="nav-link" href="#" data-lte-toggle="fullscreen" aria-label="Layar penuh">
                    <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                    <i data-lte-icon="minimize" class="bi bi-fullscreen-exit" style="display: none"></i>
                </a>
            </li>
            <li class="nav-item dropdown user-menu">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                    <img src="<?= base_url('assets/adminlte/img/potoku.jpeg') ?>"
                         class="user-image rounded-circle shadow" alt="Foto profil">
                    <span class="d-none d-md-inline"><?= esc($mahasiswa['nama']) ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                    <li class="user-header text-bg-primary">
                        <img src="<?= base_url('assets/adminlte/img/placeholder-foto.svg') ?>"
                             class="rounded-circle shadow" alt="Foto profil">
                        <p>
                            <?= esc($mahasiswa['nama']) ?>
                            <small><?= esc($mahasiswa['nim']) ?> &middot; <?= esc($mahasiswa['prodi']) ?></small>
                        </p>
                    </li>
                    <li class="user-footer">
                        <a href="<?= base_url('profil-mahasiswa') ?>" class="btn btn-outline-secondary w-100">Lihat Profil</a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>

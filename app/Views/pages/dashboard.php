<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<!-- Judul halaman + breadcrumb -->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Dashboard</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        <!-- Small box: informasi ringkas (data dari Controller) -->
        <div class="row">
            <?php foreach ($ringkasan as $item): ?>
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="small-box <?= esc($item['warna'], 'attr') ?>">
                        <div class="inner">
                            <h3><?= esc($item['nilai']) ?></h3>
                            <p><?= esc($item['judul']) ?></p>
                        </div>
                        <i class="small-box-icon bi <?= esc($item['ikon'], 'attr') ?>"></i>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="row">
            <!-- Tentang aplikasi -->
            <div class="col-lg-7 mb-3">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title"><i class="bi bi-info-circle me-1"></i> Tentang Aplikasi</h3>
                    </div>
                    <div class="card-body">
                        <p><?= esc($tentang) ?></p>
                        <ul class="mb-0">
                            <li>Framework: CodeIgniter 4</li>
                            <li>Template: AdminLTE (Bootstrap 5)</li>
                            <li>Halaman: Dashboard dan Profil Mahasiswa</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Ringkasan mahasiswa -->
            <div class="col-lg-5 mb-3">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title"><i class="bi bi-person-circle me-1"></i> Mahasiswa</h3>
                    </div>
                    <div class="card-body">
                        <p class="mb-1 fw-semibold"><?= esc($mahasiswa['nama']) ?></p>
                        <p class="mb-1 text-secondary"><?= esc($mahasiswa['nim']) ?></p>
                        <p class="mb-3"><?= esc($mahasiswa['prodi']) ?></p>
                        <a href="<?= base_url('profil-mahasiswa') ?>" class="btn btn-primary btn-sm">
                            Lihat Profil Lengkap
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>

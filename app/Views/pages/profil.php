<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Profil Mahasiswa</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Profil Mahasiswa</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="row">

            <div class="col-md-4 mb-3">
                <div class="card card-primary card-outline h-100">
                    <div class="card-body text-center">
                        <img src="<?= base_url('assets/adminlte/img/potoku.jpeg') ?>"
                             class="rounded-circle shadow mb-3" width="128" height="128" alt="Foto profil">
                        <h4 class="mb-1"><?= esc($mahasiswa['nama']) ?></h4>
                        <p class="text-secondary mb-1"><?= esc($mahasiswa['nim']) ?></p>
                        <p class="mb-0"><?= esc($mahasiswa['prodi']) ?></p>
                    </div>
                </div>
            </div>

            <div class="col-md-8 mb-3">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title"><i class="bi bi-person-lines-fill me-1"></i> Data Mahasiswa</h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <tbody>
                                    <tr><th style="width: 35%">Nama</th><td><?= esc($mahasiswa['nama']) ?></td></tr>
                                    <tr><th>NIM</th><td><?= esc($mahasiswa['nim']) ?></td></tr>
                                    <tr><th>Program Studi</th><td><?= esc($mahasiswa['prodi']) ?></td></tr>
                                    <tr><th>Fakultas</th><td><?= esc($mahasiswa['fakultas']) ?></td></tr>
                                    <tr><th>Perguruan Tinggi</th><td><?= esc($mahasiswa['universitas']) ?></td></tr>
                                    <tr><th>Angkatan</th><td><?= esc($mahasiswa['angkatan']) ?></td></tr>
                                    <tr><th>Semester</th><td><?= esc($mahasiswa['semester']) ?></td></tr>
                                    <tr><th>Mata Kuliah</th><td><?= esc($mahasiswa['mata_kuliah']) ?></td></tr>
                                    <tr>
                                        <th>Status</th>
                                        <td><span class="badge text-bg-success"><?= esc($mahasiswa['status']) ?></span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>

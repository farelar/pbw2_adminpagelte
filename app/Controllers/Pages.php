<?php

namespace App\Controllers;

class Pages extends BaseController
{
    private function dataMahasiswa(): array
    {
        return [
            'nama'         => 'M. Farel Ar-Rizieq',
            'nim'          => '25.230.0030',
            'prodi'        => 'Sistem Informasi (SI)',
            'fakultas'     => 'Teknologi Informasi',
            'universitas'  => 'Institut Widya Pratama',
            'semester'     => '3',
            'angkatan'     => '2025',
            'status'       => 'Aktif',
            'mata_kuliah'  => 'Pemrograman Web 2',
        ];
    }

    public function dashboard(): string
    {
        $data = [
            'title'     => 'Dashboard',
            'menu'      => 'dashboard',      
            'mahasiswa' => $this->dataMahasiswa(),
            'ringkasan' => [
                ['judul' => 'Total Halaman',   'nilai' => 2,           'ikon' => 'bi-file-earmark-text', 'warna' => 'text-bg-primary'],
                ['judul' => 'Layout Modular',  'nilai' => 5,           'ikon' => 'bi-layout-sidebar',    'warna' => 'text-bg-success'],
                ['judul' => 'Framework',       'nilai' => 'CI4',       'ikon' => 'bi-code-slash',        'warna' => 'text-bg-warning'],
                ['judul' => 'Template',        'nilai' => 'AdminLTE',  'ikon' => 'bi-palette',           'warna' => 'text-bg-danger'],
            ],
            'tentang'   => 'Aplikasi ini adalah tugas mata kuliah Pemrograman Web. '
                         . 'Dibuat dengan CodeIgniter 4 dan template AdminLTE, '
                         . 'menggunakan View Layouts agar header, sidebar, topbar, dan footer '
                         . 'cukup ditulis satu kali dan dipakai oleh semua halaman.',
        ];

        return view('pages/dashboard', $data);
    }
    public function profil(): string
    {
        $data = [
            'title'     => 'Profil Mahasiswa',
            'menu'      => 'profil',
            'mahasiswa' => $this->dataMahasiswa(),
        ];

        return view('pages/profil', $data);
    }
}

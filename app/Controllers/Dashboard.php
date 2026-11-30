<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index(): string
    {
        $user = config(\Config\Mahasiswa::class);

        return $this->render('dashboard/index', [
            'title' => 'Dashboard',
            'boxes' => [
                ['color' => 'primary', 'value' => 'Semester ' . $user->semester, 'label' => 'Semester berjalan',   'icon' => 'chart',     'href' => null],
                ['color' => 'success', 'value' => $user->kelas,                  'label' => 'Kelas',               'icon' => 'user-plus', 'href' => null],
                ['color' => 'warning', 'value' => '2',                           'label' => 'Halaman tersedia',    'icon' => 'cart',      'href' => base_url('profil')],
                ['color' => 'danger',  'value' => date('d/m/Y'),                 'label' => 'Tanggal hari ini',    'icon' => 'pie',       'href' => null],
            ],
        ]);
    }
}

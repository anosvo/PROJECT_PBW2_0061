<?php

namespace App\Controllers;

class Profil extends BaseController
{
    public function index(): string
    {
        return $this->render('profil/index', [
            'title' => 'Profil Mahasiswa',
            'mhs'   => config(\Config\Mahasiswa::class),
        ]);
    }
}

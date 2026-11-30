<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Data profil mahasiswa (sumber tunggal).
 *
 * Ubah nilai di sini, atau timpa lewat file .env tanpa menyentuh kode:
 *   mahasiswa.nama = "Nama Anda"
 *   mahasiswa.nim  = "00.000.0000"
 *
 * Kelak cukup ganti sumbernya ke Model/database, view tidak perlu diubah.
 */
class Mahasiswa extends BaseConfig
{
    public string $nama     = 'Fadhlan Eri Hafizhan';
    public string $nim      = '25.240.0061';
    public string $prodi    = 'Teknik Informatika';
    public string $kelas    = '3P41';
    public int $semester    = 3;
    public string $foto     = 'assets/img/user2-160x160.jpg';
}

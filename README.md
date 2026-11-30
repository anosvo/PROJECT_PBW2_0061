# CodeIgniter 4 + AdminLTE 4

Dashboard dan Profil Mahasiswa dengan layout modular (CodeIgniter 4.7.6, AdminLTE 4, Bootstrap 5).
Semua aset berjalan lokal di `public/assets/`, tanpa CDN.

## Syarat

- PHP 8.2 atau lebih baru, dengan ekstensi `intl`, `mbstring`, `curl` aktif.
- Cek di terminal: `php -v` dan `php -m`.
- XAMPP: buka `php.ini`, hapus tanda `;` di depan `extension=intl`, lalu restart Apache.
- Composer tidak diperlukan. Folder `system/` (inti CodeIgniter) sudah termasuk.

## Cara 1: Paling cepat (disarankan)

```bash
cd path/ke/ci4-adminlte
php spark serve
```

Buka:

- http://localhost:8080/          (Dashboard)
- http://localhost:8080/dashboard (Dashboard)
- http://localhost:8080/profil    (Profil Mahasiswa)

## Cara 2: XAMPP (Apache)

1. Ekstrak zip ke `C:\xampp\htdocs\ci4-adminlte`.
2. Aktifkan virtual host. Edit `C:\xampp\apache\conf\extra\httpd-vhosts.conf`:

```apache
<VirtualHost *:80>
    ServerName ci4.test
    DocumentRoot "C:/xampp/htdocs/ci4-adminlte/public"
    <Directory "C:/xampp/htdocs/ci4-adminlte/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

3. Edit `C:\Windows\System32\drivers\etc\hosts` (Run as Administrator), tambahkan:

```
127.0.0.1  ci4.test
```

4. Pastikan `mod_rewrite` aktif di `httpd.conf` (baris `LoadModule rewrite_module` tanpa `#`).
5. Ubah `app.baseURL` di file `.env`:

```
app.baseURL = 'http://ci4.test/'
```

6. Restart Apache, lalu buka http://ci4.test/profil

DocumentRoot wajib mengarah ke folder `public/`, bukan ke root project.

## Struktur

```
app/
  Config/
    App.php           indexPage dikosongkan, timezone Asia/Jakarta
    Mahasiswa.php     data profil (ubah di sini atau lewat .env)
    Routes.php        3 route: /, /dashboard, /profil
  Controllers/
    BaseController.php   method render(): data bersama untuk layout
    Dashboard.php
    Profil.php
  Views/
    layout/
      header.php   <head>, CSS
      topbar.php   navbar atas, profil user, mode gelap/terang
      sidebar.php  menu samping (didefinisikan sebagai array)
      footer.php   copyright, JS, penutup app-wrapper
      main.php     kerangka utama, renderSection('content')
    components/small_box.php   widget kecil yang dipakai ulang
    dashboard/index.php        extend layout/main
    profil/index.php           extend layout/main
public/
  assets/
    css/  js/  img/   AdminLTE 4 (dari zip anda)
    vendor/           Bootstrap bundle, Bootstrap Icons, OverlayScrollbars, font Source Sans 3
```

## Mengubah data profil

Edit `app/Config/Mahasiswa.php`, atau tanpa menyentuh kode, tambahkan di `.env`:

```
mahasiswa.nama = "Nama Anda"
mahasiswa.nim  = "00.000.0000"
mahasiswa.kelas = "3P41"
```

## Menambah halaman baru

1. Route di `app/Config/Routes.php`:
   `$routes->get('jadwal', 'Jadwal::index');`
2. Controller `app/Controllers/Jadwal.php` (extends `BaseController`), kembalikan
   `$this->render('jadwal/index', ['title' => 'Jadwal']);`
3. View `app/Views/jadwal/index.php`:
   `<?= $this->extend('layout/main') ?>` lalu isi di `section('content')`.
4. Menu: tambah satu baris di array `$menu` pada `layout/sidebar.php`.

CSS atau JS khusus halaman dimasukkan lewat `section('styles')` dan `section('scripts')`.

## Troubleshooting

| Gejala | Penyebab | Perbaikan |
|---|---|---|
| Tampilan polos, tanpa style | `app.baseURL` tidak cocok dengan alamat browser | Samakan `baseURL` di `.env` atau `app/Config/App.php` |
| `/profil` 404 di Apache | `mod_rewrite` mati atau DocumentRoot bukan `public/` | Aktifkan `mod_rewrite`, arahkan DocumentRoot ke `public/` |
| Error `intl` saat `php spark serve` | Ekstensi `intl` belum aktif | Aktifkan di `php.ini`, restart |
| Port 8080 terpakai | Aplikasi lain memakai port | `php spark serve --port 8081` lalu samakan `baseURL` |
| Halaman error kuning dengan debug toolbar | Mode development aktif | Normal saat belajar. Untuk produksi set `CI_ENVIRONMENT = production` di `.env` |

## Catatan keamanan (produksi)

- `CI_ENVIRONMENT = production` dan matikan debug toolbar.
- Hanya folder `public/` yang boleh terekspos ke web.
- Semua output dinamis memakai `esc()` untuk mencegah XSS.
- Aktifkan filter CSRF saat menambahkan form.
"# PROJECT_PBW2_0061" 
"# PROJECT_PBW2_0061" 

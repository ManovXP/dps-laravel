# Website DPS SMAIT Nurul Fikri — Laravel

Project ini dibuat berdasarkan SRS Website Organisasi DPS SMAIT Nurul Fikri dan layar prototype yang diberikan. UI menggunakan identitas biru DPS, tipografi Inter, komponen sederhana, dan layout responsif untuk laptop/Chromebook/tablet/ponsel.

## Kebutuhan
- PHP 8.3 atau lebih baru (disarankan PHP 8.4)
- Composer 2
- MySQL 8 / MariaDB dengan ekstensi `pdo_mysql`
- Ekstensi PHP: OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, BCMath, Fileinfo

## Cara menjalankan di Windows (XAMPP)
1. Extract ZIP ke folder kerja, misalnya `C:\xampp\htdocs\dps-laravel` atau `C:\Users\Nama\Downloads\dps-laravel`.
2. Buka folder tersebut di VS Code. Buka terminal pada folder project.
3. Buat database kosong bernama `dps_nurulfikri` melalui phpMyAdmin.
4. Jalankan:

```bash
composer install
copy .env.example .env
php artisan key:generate
```

5. Buka `.env`, pastikan konfigurasi MySQL sesuai XAMPP:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=dps_nurulfikri
DB_USERNAME=root
DB_PASSWORD=
```

6. Jalankan migrasi dan data awal:

```bash
php artisan migrate --seed
php artisan storage:link
```

7. Jalankan server:

```bash
php artisan serve
```

8. Buka `http://127.0.0.1:8000`.

## Akun demo (ganti password sebelum dipakai sungguhan)
| Peran | Username | Password |
|---|---|---|
| Admin | `admin` | `password` |
| Pengurus | `pengurus` | `password` |
| Pembina | `pembina` | `password` |

Semua password di database disimpan dalam bentuk hash. Admin dapat menambah akun baru dari menu Akun Pengguna.

## Fitur yang sudah disediakan
- Halaman publik Beranda, Program Kerja, Galeri & Mading, Lapor DPS, Status Aspirasi, Kesan & Pesan Event.
- Lapor DPS tanpa login, tanpa nama/email; hanya kelas, kategori, dan isi aspirasi. Sistem memberi kode pelacakan sekali tampil dan menyimpan hash kode, bukan kode aslinya.
- Status aspirasi: Diterima, Diproses, Disampaikan.
- Pengurus memproses aspirasi dan mengajukan rekap kepada Pembina.
- Pembina dapat ACC atau menolak rekap dengan catatan revisi.
- Admin dapat mempublikasikan hasil akhir setelah rekap mendapat ACC Pembina.
- Pengurus mengajukan mading; Admin menyetujui/menolak dan menetapkan masa tayang.
- Manajemen program kerja dengan pemisahan informasi publik dan data internal.
- Upload dokumentasi galeri, manajemen akun, kategori, serta backup manual SQL.
- Role-based access untuk Pengurus, Admin, dan Pembina.

## Catatan implementasi
- Source menggunakan Laravel 13 (`laravel/framework ^13.0`) dan PHP >= 8.3. Composer akan mengunduh dependency ketika `composer install` dijalankan.
- Folder `vendor` sengaja tidak disertakan agar ukuran ZIP tetap ringan dan dependency terpasang sesuai lingkungan komputermu.
- Daftar kelas pada formulir merupakan pilihan awal yang dapat disesuaikan dengan pembagian kelas aktif sekolah.
- Kategori aspirasi awal mengikuti kategori yang tertulis di SRS.
- Batas upload awal: gambar 5 MB; file galeri hingga 25 MB.
- Untuk deployment Railway, pasang persistent volume pada `/app/storage/app/public` agar upload tidak hilang saat container diganti. Symlink `public/storage` dibuat ulang saat startup dan tidak perlu disimpan di Git.
- Backup manual menghasilkan file SQL di `storage/app/backups`. Penjadwalan backup otomatis perlu diaktifkan sesuai kemampuan hosting/server dan diuji pada lingkungan deployment.
- Pengiriman notifikasi email/SMS belum diaktifkan karena SRS tidak menentukan kanal notifikasi atau kredensial pengirim.
- Konten profil, struktur pengurus, agenda, dokumentasi, dan data program kerja awal perlu diisi oleh Admin/Pengurus sesuai data resmi sekolah.
- Sebelum deployment publik, ganti seluruh password demo, set `APP_ENV=production`, `APP_DEBUG=false`, konfigurasi HTTPS, backup di luar web root, dan lakukan pengujian keamanan.

## Struktur penting
- `app/Http/Controllers/WebController.php` — alur halaman dan proses utama.
- `app/Http/Middleware/RoleMiddleware.php` — pembatasan hak akses.
- `app/Models/` — model data.
- `database/migrations/` — struktur database.
- `database/seeders/DatabaseSeeder.php` — akun demo dan kategori awal.
- `resources/views/` — halaman publik dan dashboard.
- `public/css/app.css` — tampilan responsif.
- `routes/web.php` — daftar URL aplikasi.

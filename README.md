# Latihan CodeIgniter 4 — CRUD Data Mahasiswa

Aplikasi web sederhana untuk mengelola data mahasiswa (tambah, lihat, ubah, hapus)
menggunakan **CodeIgniter 4.7** dengan pola **MVC** dan database **MySQL 8**.

## Fitur
- Daftar mahasiswa dengan **pencarian** (NIM / nama / jurusan) dan **pagination** (5 data per halaman)
- Tambah, detail, edit, dan hapus data
- **Validasi** di Model (NIM wajib angka, minimal 8 digit, unik; email valid; angkatan 2000–2100) dengan pesan bahasa Indonesia
- **Migration** untuk membuat tabel dan **Seeder** untuk data awal
- Proteksi **CSRF** aktif dan method spoofing (`PUT` / `DELETE`) untuk update dan hapus
- Tampilan Bootstrap 5

## Struktur penting
```
app/
├── Config/Routes.php                      # rute CRUD /mahasiswa
├── Config/Database.php                    # baca DB_HOST saat jalan di Docker
├── Controllers/Mahasiswa.php              # index, show, new, create, edit, update, delete
├── Models/MahasiswaModel.php              # tabel, allowedFields, aturan validasi, pencarian
├── Database/Migrations/..._CreateMahasiswaTable.php
├── Database/Seeds/MahasiswaSeeder.php
└── Views/
    ├── layouts/main.php                   # layout utama (navbar, flash message)
    └── mahasiswa/index.php, form.php, show.php
.env                                       # konfigurasi database
docker-compose.yml, Dockerfile             # MySQL + PHP dalam Docker
```

## Rute
| Method | URL | Aksi |
|---|---|---|
| GET | /mahasiswa | Daftar + cari |
| GET | /mahasiswa/new | Form tambah |
| POST | /mahasiswa | Simpan data baru |
| GET | /mahasiswa/{id} | Detail |
| GET | /mahasiswa/{id}/edit | Form edit |
| PUT | /mahasiswa/{id} | Simpan perubahan |
| DELETE | /mahasiswa/{id} | Hapus |

## Cara menjalankan

Setelah clone dari GitHub, buat dulu file konfigurasi: `cp env.example .env`, lalu `composer install`
(atau biarkan container Docker yang menjalankan `composer install` otomatis).

### Cara A — semuanya lewat Docker (paling mudah, tidak perlu pasang PHP)
```bash
cd ~/"KULIAH/SEMESTER 7/PBKK/LatihanCodeIgniter"
docker compose up -d --build                  # jalankan MySQL + aplikasi
docker compose exec app php spark migrate     # buat tabel mahasiswa
docker compose exec app php spark db:seed MahasiswaSeeder   # isi 5 data contoh
```
Buka http://localhost:8080. Hentikan dengan `docker compose down`.

### Cara B — PHP di Mac (Homebrew) + MySQL di Docker
```bash
brew install php composer                     # sekali saja
cd ~/"KULIAH/SEMESTER 7/PBKK/LatihanCodeIgniter"
docker compose up -d db                       # hanya MySQL
php spark migrate
php spark db:seed MahasiswaSeeder
php spark serve                               # http://localhost:8080
```
Kalau folder `vendor` belum ada, jalankan `composer install` dulu.

Koneksi database (lihat `.env`): host `127.0.0.1`, port `3306`, user `root`, password `root`,
database `db_mahasiswa`. Bisa dibuka juga dengan TablePlus / DBeaver / phpMyAdmin.

## Perintah spark yang dipakai
- `php spark make:migration CreateMahasiswaTable` — membuat file migration
- `php spark make:model MahasiswaModel` — membuat model
- `php spark make:controller Mahasiswa` — membuat controller
- `php spark make:seeder MahasiswaSeeder` — membuat seeder
- `php spark migrate` / `php spark migrate:rollback` — jalankan / batalkan migration
- `php spark routes` — melihat daftar rute

# AETHER Inventory (Final Project Web Framework, PBKK)

Aplikasi web Laravel yang menggabungkan **AETHER** (tindak lanjut insiden manufaktur) dengan **INVENTORYKU** (inventaris dan stok). Setiap insiden dapat dihubungkan dengan suku cadang yang dipakai, sehingga stok dan tindak lanjut terlihat dalam satu sistem.

| Keterangan | Isi |
|---|---|
| Mata kuliah | Pemrograman Berbasis Kerangka Kerja (PBKK), Final Project Web Framework |
| Anggota | Kemas Muhammad Athariq (5025241102), Erlangga Rizqi Dwi Raswanto (5025241179) |
| Framework | Laravel 13 (PHP 8.3 atau lebih baru) |
| Frontend | HTML, CSS, Bootstrap 5.3, JavaScript (Chart.js), responsif desktop dan mobile |
| Database | PostgreSQL di Supabase (lihat catatan di bawah) |
| Hosting | Vercel (runtime komunitas `vercel-php`), https://aether-inventory-pbkk.vercel.app |
| Kode sumber | `01_SOURCE_CODE/aplikasi-web/` |

> **Catatan jujur tentang database.** Poster tugas menulis MySQL. Tim memilih Supabase, yang menjalankan PostgreSQL. Laravel mendukung keduanya dengan kode yang sama, tetapi pilihan ini perlu disetujui dosen. Jika dosen mewajibkan MySQL, ganti `DB_CONNECTION=mysql` dan isi kredensial MySQL, lalu jalankan `php artisan migrate --seed`. Migrasi ditulis dengan Schema Builder Laravel sehingga tidak bergantung pada satu DBMS.

## Tautan

| Keterangan | Tautan |
|---|---|
| Aplikasi (produksi, Vercel) | https://aether-inventory-pbkk.vercel.app |
| Halaman login | https://aether-inventory-pbkk.vercel.app/login |
| Repositori GitHub | https://github.com/kemasathariq/AETHER-Desktop-PBKK |
| Folder pengumpulan di GitHub | https://github.com/kemasathariq/AETHER-Desktop-PBKK/tree/main/FINAL_PROJECT_WEB_FRAMEWORK |
| Kode aplikasi Laravel | https://github.com/kemasathariq/AETHER-Desktop-PBKK/tree/main/FINAL_PROJECT_WEB_FRAMEWORK/01_SOURCE_CODE/aplikasi-web |
| Dashboard Vercel (perlu login pemilik) | https://vercel.com/kemasathariqs-projects/aether-inventory-pbkk |
| Dashboard Supabase (perlu login pemilik) | https://supabase.com/dashboard/project/rilrjhtcdwxhpfjgsrfp |
| Proyek Supabase | `aether-inventory-pbkk`, ref `rilrjhtcdwxhpfjgsrfp`, region ap-southeast-1 |
| Video demo | (diisi tim setelah diunggah) |

Akun demo (admin, staff, viewer) menggunakan email `admin@aether.test`, `staff@aether.test` dan `viewer@aether.test`. Password akun di situs produksi tidak dicantumkan di repositori dan diberikan tim secara terpisah.

## Fitur

| Modul | Fungsi |
|---|---|
| Autentikasi | Register, login, logout, throttle login. Register membuat akun Viewer. |
| Role | `admin` (semua, termasuk kelola pengguna), `staff` (tambah, ubah, hapus data), `viewer` (hanya baca). Dijaga middleware `role`. |
| Dashboard | Kartu statistik, grafik status, plant dan bulan, insiden terbaru, stok menipis, mutasi stok terbaru. |
| Insiden (CRUD) | Cari dan filter, validasi, prioritas berbasis aturan (bukan AI), hapus insiden ikut menghapus aksi. |
| Aksi tindak lanjut (CRUD) | Owner, tanggal target, status Open, In Progress, Closed. |
| Aset (CRUD) | Aset yang dipantau, tertaut ke insiden. |
| Barang dan Kategori (CRUD) | SKU, stok, stok minimum, harga, lokasi. |
| Transaksi stok | Stok masuk dan keluar, dapat dikaitkan ke insiden. Stok tidak boleh negatif. Menghapus transaksi membalik stok. |
| Laporan | Ringkasan per status dan plant dengan filter tanggal, cetak, ekspor CSV. |

Data awal: 380 insiden, 5 aset dan 20 aksi berasal dari data kasus AETHER yang sama dengan aplikasi desktop (`src/Aether.Infrastructure/Seed/aether_seed.json`). Data suku cadang (14 barang) adalah **contoh demo yang ditulis untuk proyek ini**, bukan data kasus. Angka dalam sistem adalah catatan historis, bukan klaim penghematan.

## Menjalankan di komputer sendiri

Kebutuhan: PHP 8.3+, Composer 2, ekstensi `pdo_sqlite` (atau `pdo_pgsql` untuk Supabase). Node tidak diperlukan karena Bootstrap dan Chart.js sudah disertakan di `public/lib`.

```bash
cd 01_SOURCE_CODE/aplikasi-web
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Buka http://127.0.0.1:8000. Akun demo hasil seeder (password diatur lewat `SEED_PASSWORD` di `.env`, bawaan `password`, **hanya untuk lokal**):

| Role | Email |
|---|---|
| admin | admin@aether.test |
| staff | staff@aether.test |
| viewer | viewer@aether.test |

Menjalankan pengujian otomatis:

```bash
php artisan test
```

## Memakai Supabase (PostgreSQL)

1. Buat project di https://supabase.com/dashboard.
2. Buka SQL Editor, jalankan `02_DATABASE/database_schema.sql`, lalu `02_DATABASE/database_seed.sql`.
3. Buat akun pengguna dengan password kuat. Cara termudah: isi `.env` dengan kredensial Supabase dan `SEED_PASSWORD` yang kuat, lalu jalankan `php artisan db:seed` pada database yang masih kosong, atau tambahkan baris `users` sendiri dengan hash bcrypt.
4. Isi `.env` (nilai ada di Supabase, Project Settings, Database, Connection string). Untuk Vercel gunakan **Transaction pooler** (port 6543) karena Vercel adalah serverless:

```
DB_CONNECTION=pgsql
DB_HOST=aws-<n>-<region>.pooler.supabase.com   # salin persis dari Supabase, tombol Connect
DB_PORT=6543
DB_DATABASE=postgres
DB_USERNAME=postgres.<project-ref>
DB_PASSWORD=<password database>
DB_SSLMODE=require
DB_EMULATE_PREPARES=true
```

Tabel Supabase memakai Row Level Security tanpa policy, sehingga REST API Supabase (kunci anon) tidak dapat membaca data. Aplikasi terhubung langsung ke database sebagai pemilik, jadi tidak terpengaruh.

## Deploy ke Vercel

Konfigurasi ada di `01_SOURCE_CODE/aplikasi-web/vercel.json` dan `api/index.php`.

1. Import repositori GitHub di Vercel, set **Root Directory** ke `FINAL_PROJECT_WEB_FRAMEWORK/01_SOURCE_CODE/aplikasi-web`, framework preset **Other**.
2. Di Settings, General, isi:
   - **Build Command**: `npm run build && rm -rf static_out && mkdir static_out && cp -r public/. static_out/ && rm -f static_out/index.php static_out/.htaccess`
   - **Output Directory**: `static_out`

   Alasannya: jika Output Directory diisi `public`, Vercel menyajikan `public/index.php` sebagai file statis sehingga alamat `/` terunduh sebagai file. Folder `static_out` berisi aset (CSS, JS, gambar) tanpa `index.php`, sehingga `/` diteruskan ke Laravel lewat `api/index.php`.
3. Tambahkan Environment Variables (Production dan Preview): `APP_KEY` (hasil `php artisan key:generate --show`), `APP_URL` (https://aether-inventory-pbkk.vercel.app), `DB_HOST`, `DB_PORT` (6543), `DB_DATABASE` (postgres), `DB_USERNAME` (`postgres.<project-ref>`), `DB_PASSWORD`. Variabel lain sudah ada di `vercel.json`. Tandai `APP_KEY` dan `DB_PASSWORD` sebagai Sensitive.
4. Deploy. Setiap push ke branch `main` memperbarui situs.

Batasan: runtime `vercel-php` dikelola komunitas (https://github.com/vercel-community/php), bukan produk resmi Vercel. File sistem Vercel hanya dapat ditulis di `/tmp`, jadi sesi memakai cookie dan cache memakai memori.

## Struktur folder pengumpulan

```
FINAL_PROJECT_WEB_FRAMEWORK/
  01_SOURCE_CODE/aplikasi-web/   aplikasi Laravel
  02_DATABASE/                   database_schema.sql, database_seed.sql, ERD.png
  03_DOKUMENTASI/                DOKUMENTASI.md, UseCase.png, ActivityDiagram.png, Screenshot/
  04_LAPORAN/                    Laporan_Final_Project.pdf
  05_VIDEO_DEMO/                 naskah video (video diunggah tim)
  README.md
```

## Status pengumpulan

Lihat `CHECKLIST.md`. Bagian yang harus dikerjakan manusia: video demo 5 sampai 10 menit, presentasi langsung, isi pembagian kontribusi anggota, dan persetujuan dosen untuk Supabase.

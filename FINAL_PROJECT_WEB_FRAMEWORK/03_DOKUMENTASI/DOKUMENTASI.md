# Dokumentasi AETHER Inventory

## 1. Deskripsi aplikasi

AETHER Inventory adalah aplikasi web Laravel untuk meninjau insiden manufaktur, mengelola tindak lanjutnya, dan mengelola stok suku cadang yang dipakai saat perbaikan. Tema ini menggabungkan dua ide dari poster, INVENTORYKU (barang, kategori, transaksi masuk dan keluar, laporan) dan konsep AETHER dari aplikasi desktop tim (insiden, aset, prioritas, aksi).

Batasan: data insiden adalah catatan historis dari data kasus. Data suku cadang adalah contoh demo. Sistem tidak memakai AI, tidak terhubung ke DCS atau CMMS, dan tidak mengklaim penghematan.

## 2. Analisis kebutuhan

Kebutuhan fungsional:

| Kode | Kebutuhan |
|---|---|
| F1 | Pengguna dapat register, login dan logout. |
| F2 | Sistem membedakan role admin, staff dan viewer. |
| F3 | Staff dan admin dapat menambah, melihat, mengubah dan menghapus insiden, aksi, aset, barang dan kategori. |
| F4 | Staff dan admin dapat mencatat stok masuk dan keluar, opsional terkait insiden. Stok tidak boleh negatif. |
| F5 | Semua pengguna login dapat melihat dashboard, daftar, detail, dan laporan. |
| F6 | Laporan dapat difilter tanggal, dicetak dan diekspor CSV. |
| F7 | Admin dapat mengelola pengguna dan role. |
| F8 | Insiden menampilkan prioritas berbasis aturan beserta alasan skornya. |

Kebutuhan non fungsional: tampilan responsif (desktop dan mobile), semua input divalidasi di server, kata sandi di-hash (bcrypt), perlindungan CSRF, CSV aman dari formula injection, minimal 5 tabel yang saling berelasi (ada 7).

## 3. Pembagian kontribusi anggota

Poster mewajibkan kontribusi yang jelas untuk setiap anggota. Bagian ini harus diisi oleh tim karena tidak dapat disimpulkan dari repositori.

| Anggota | NRP | Kontribusi |
|---|---|---|
| Kemas Muhammad Athariq | 5025241102 | (isi oleh tim) |
| Erlangga Rizqi Dwi Raswanto | 5025241179 | (isi oleh tim) |

## 4. Use case

![Use case](UseCase.png)

## 5. Activity diagram (stok keluar untuk insiden)

![Activity diagram](ActivityDiagram.png)

## 6. ERD

![ERD](ERD.png)

Relasi utama: `categories` 1 ke N `items`; `items` 1 ke N `stock_transactions`; `assets` 1 ke N `incidents`; `incidents` 1 ke N `actions` (hapus insiden menghapus aksi); `incidents` 1 ke N `stock_transactions` (hapus insiden mengosongkan tautan); `users` 1 ke N `incidents` dan `stock_transactions`.

## 7. Aturan prioritas insiden

Skor 0 sampai 6 dari dua faktor, mengikuti aplikasi desktop (`src/Aether.Core/Services/PriorityService.cs`):

| Faktor | 0 poin | 1 poin | 2 poin | 3 poin |
|---|---|---|---|---|
| Downtime | 0 jam | di atas 0 sampai di bawah 8 jam | 8 sampai di bawah 24 jam | 24 jam atau lebih |
| Kerugian aktual (k USD) | 0 | di atas 0 sampai di bawah 250 | 250 sampai di bawah 1000 | 1000 atau lebih |

Kategori: Critical 6, High 4 sampai 5, Medium 2 sampai 3, Low 0 sampai 1. Nilai yang kosong tidak dihitung sebagai nol. Jika keduanya kosong hasilnya "Not rated". Ambang adalah angka bulat pilihan tim, bukan dari data kasus. Kelas Pre-Risk dari sumber hanya ditampilkan sebagai referensi.

## 8. Screenshot

Semua gambar ada di folder `Screenshot/`: login, dashboard, daftar dan detail insiden, form, barang, transaksi stok, aksi, aset, laporan, pengguna, pesan validasi stok, tampilan mobile, dan akses viewer yang ditolak (403).

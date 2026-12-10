# SiKlinik – Sistem Informasi Klinik

SiKlinik merupakan aplikasi berbasis web yang dibuat untuk membantu pengelolaan data pasien, dokter, dan kunjungan klinik. Project ini dibuat untuk memenuhi tugas Mini Project mata kuliah Basis Data Lanjut, Studi Kasus 4.

## Identitas Kelompok

**Kelompok 9 – Kelas 2025B**

| No. | Nama | NIM |
|---|---|---|
| 1 | A’isyah Tri Harfani | 25091397047 |
| 2 | Farid Ahmad Santoso | 25091397050 |
| 3 | Viandra Firzy Darmayu | 25091397073 |

## Teknologi

- PHP Native
- MySQL/MariaDB
- HTML, CSS, JavaScript
- Chart.js

## Fitur Aplikasi

Aplikasi SiKlinik memiliki beberapa fitur utama, yaitu:

- Dashboard untuk melihat ringkasan data klinik.
- Pengelolaan data pasien.
- Pengelolaan data dokter.
- Pendaftaran dan pengelolaan kunjungan pasien.
- Pencetakan bukti kunjungan.
- Koreksi data kunjungan.
- Laporan berdasarkan kebutuhan Studi Kasus 4.

## Penerapan Query SQL

| Kode | Fitur | Query SQL |
|---|---|---|
| 4a | Daftar dokter berdasarkan spesialisasi | WHERE |
| 4b | Riwayat kunjungan pasien | JOIN, ORDER BY |
| 4c | Kinerja dokter per bulan | COUNT, SUM |
| 4d | Perhitungan usia dan filter lansia | TIMESTAMPDIFF |
| 4e | Dokter yang menangani lebih dari dua pasien berbeda | COUNT DISTINCT, HAVING |
| 4f | Komposisi pasien berdasarkan jenis kelamin | GROUP BY |
| 4g | Lima diagnosis terbanyak (seluruh data, ditampilkan dengan Chart.js) | ORDER BY, LIMIT |
| 4h | Rata-rata biaya berdasarkan spesialisasi | AVG, ROUND |
| 4i | Dokter yang belum pernah menangani pasien | LEFT JOIN |
| 4j | Pasien dengan lebih dari tiga kunjungan dalam setahun | HAVING |

## Cara Menjalankan Aplikasi

### Persiapan
- PHP 8.1 atau lebih baru
- Apache
- MySQL/MariaDB
- XAMPP atau Laragon

### Instalasi

1. Download repository ini melalui tombol **Code → Download ZIP**.
2. Ekstrak folder `siklinik`.
3. Letakkan folder aplikasi pada direktori web server:
   - XAMPP: `htdocs/siklinik`
   - Laragon: `www/siklinik`
4. Jalankan Apache dan MySQL.
5. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
6. Buat database dengan nama `db_klinik`.
7. Import file SQL dari folder `database` dengan urutan:
   - `schema.sql`
   - `sample_data.sql` (data contoh; aman diimpor ulang karena memakai `INSERT IGNORE`)
   - `02_tambahan.sql`
8. Sesuaikan koneksi database pada file `config/database.php`.
9. Buka aplikasi melalui browser:

   `http://localhost/siklinik/`

**Catatan:** Jika database sebelumnya bernama `db_siklinik`, hapus dahulu lalu impor ulang ke `db_klinik`.

## Konfigurasi Database

Pengaturan koneksi database bawaan:

- Host: `127.0.0.1`
- Database: `db_klinik`
- Username: `root`
- Password: kosong

Sesuaikan pengaturan apabila konfigurasi MySQL pada perangkat berbeda.

## Tanggal Acuan

Tanggal acuan untuk kebutuhan demonstrasi menggunakan `2026-11-13`. Pengaturan terdapat pada `config/app.php`.

Untuk menggunakan tanggal aktual dari server, ubah nilai `MODE_DEMO` menjadi `false`.

## Repository

Source code aplikasi dan file pendukung tersedia di repository ini:

https://github.com/FaridAhmadS/siklinik

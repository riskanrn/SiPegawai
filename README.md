# SiPegawai — Sistem Informasi Kepegawaian dan Proyek

**Mini Project Mata Kuliah Basis Data Lanjut – Kasus 5**

SiPegawai merupakan aplikasi berbasis web untuk mengelola data kepegawaian dan proyek perusahaan. Aplikasi ini menyediakan fitur pengelolaan pegawai, struktur organisasi, departemen, proyek, penugasan, penggajian, serta laporan SQL.

Aplikasi dikembangkan menggunakan PHP Native, MySQL/MariaDB, Bootstrap 5, CSS, dan JavaScript.

## Fitur Utama

1. **Dashboard:** Menampilkan ringkasan jumlah pegawai, departemen, proyek, penugasan, grafik gaji per departemen, dan ringkasan keuangan.
2. **Struktur Organisasi:** Menampilkan hubungan hierarki antara atasan dan bawahan.
3. **Data Pegawai:** Mengelola informasi pegawai, jabatan, departemen, gaji, dan atasan.
4. **Departemen:** Mengelola data departemen beserta informasi jumlah pegawai.
5. **Proyek:** Mengelola data proyek, departemen, anggaran, dan anggota.
6. **Penugasan:** Mengelola hubungan pegawai dengan proyek serta jumlah jam kerja.
7. **Penggajian:** Menampilkan pratinjau dan melakukan penyesuaian gaji secara massal.
8. **Laporan SQL:** Menampilkan hasil pengolahan data berdasarkan soal latihan SQL 5a–5j.

## Tema Antarmuka

Aplikasi menggunakan tema **Midnight Blue + Electric Blue Gradient** dengan tampilan modern dan minimalis.

File CSS utama:
`public/assets/css/style-midnight.css`

Karakteristik desain:
- Sidebar berwarna Midnight Blue dengan gradasi.
- Navigasi aktif menggunakan latar putih, teks Midnight Blue, dan ikon Electric Blue.
- Area konten menggunakan latar terang dengan kartu berwarna putih.
- Aksen gradasi biru pada banner dan elemen visual.
- Grafik menggunakan Chart.js.
- Tampilan responsif untuk desktop, tablet, dan ponsel.
- Sidebar Toggle untuk mengecilkan dan melebarkan sidebar pada desktop serta membuka dan menutup drawer pada perangkat mobile.

## Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP 8.0+ | Pemrosesan aplikasi sisi server |
| MySQL 5.7+ / MariaDB 10.4+ | Pengelolaan basis data |
| Apache | Web server |
| HTML5 | Struktur halaman |
| CSS3 | Desain antarmuka |
| Bootstrap 5 | Komponen dan layout |
| Bootstrap Icons | Ikon aplikasi |
| JavaScript | Interaksi antarmuka |
| Chart.js | Visualisasi grafik |
| PDO | Koneksi dan pengolahan query database |

Aplikasi menggunakan PHP Native tanpa framework PHP tambahan.

## Persyaratan Sistem

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

- PHP versi 8.0 atau lebih baru.
- MySQL 5.7+ atau MariaDB 10.4+.
- Apache Web Server.
- Browser modern.
- Ekstensi PHP PDO dan PDO MySQL dalam keadaan aktif.

Bootstrap, Bootstrap Icons, Chart.js, dan Google Fonts dimuat melalui CDN sehingga koneksi internet diperlukan untuk memuat seluruh elemen tersebut.

## Instalasi dan Konfigurasi

### A. Menggunakan XAMPP

1. Pastikan XAMPP telah terpasang pada komputer.
2. Ekstrak folder `SiPegawai` ke direktori:

   `C:\xampp\htdocs\SiPegawai`

3. Pastikan file `index.php` berada langsung di dalam folder `SiPegawai`, bukan di dalam folder bertingkat.
4. Buka XAMPP Control Panel.
5. Jalankan Apache dan MySQL.
6. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
7. Jika database belum tersedia, impor file SQL dengan urutan:
   - `database/01_schema_dan_data.sql`
   - `database/02_tambahan.sql`
8. Buka aplikasi melalui browser:

   `http://localhost/SiPegawai/`

### B. Menggunakan Laragon

1. Pastikan Laragon telah terpasang.
2. Ekstrak folder `SiPegawai` ke direktori:

   `C:\laragon\www\SiPegawai`

3. Pastikan file `index.php` berada langsung di dalam folder `SiPegawai`.
4. Buka Laragon dan klik **Start All**.
5. Pastikan Apache dan MySQL/MariaDB berjalan.
6. Buka phpMyAdmin atau HeidiSQL untuk mengelola database.
7. Jika database belum tersedia, impor file SQL dengan urutan:
   - `database/01_schema_dan_data.sql`
   - `database/02_tambahan.sql`
8. Buka aplikasi melalui:

   `http://localhost/SiPegawai/`

### C. Konfigurasi Database

Nama database yang digunakan:

`db_kepegawaian`

Konfigurasi bawaan aplikasi pada `config/config.php`:

| Parameter | Nilai bawaan |
|---|---|
| Host | 127.0.0.1 |
| Database | db_kepegawaian |
| Username | root |
| Password | Kosong |
| Charset | utf8mb4 |

Apabila konfigurasi MySQL berbeda, buat file `config/local.php` secara manual di dalam folder `config/`.

Contoh isi file:

```php
<?php
return [
    'host' => '127.0.0.1',
    'database' => 'db_kepegawaian',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
];
```

Sesuaikan username dan password dengan konfigurasi MySQL pada komputer masing-masing.

**Catatan:**
- File `config/local.php` bersifat lokal dan tidak boleh diunggah ke repositori GitHub.
- File tersebut sudah dimasukkan ke dalam `.gitignore`.
- Tidak terdapat proses login atau autentikasi pengguna pada versi mini project ini.
- Jika database sudah tersedia dan berisi data yang diperlukan, impor ulang tidak perlu dilakukan.

**Peringatan:** File `01_schema_dan_data.sql` menjalankan perintah `DROP DATABASE IF EXISTS`. Mengimpor file tersebut akan menghapus dan membuat ulang database `db_kepegawaian` beserta seluruh datanya. Lakukan pencadangan terlebih dahulu sebelum menjalankan impor ulang.

## Struktur Direktori

```text
SiPegawai/
│
├── app/
│   ├── core/
│   │   └── Database.php
│   │
│   ├── helpers.php
│   │
│   ├── models/
│   │   └── SiPegawaiModel.php
│   │
│   └── views/
│       ├── layout.php
│       │
│       └── pages/
│           ├── dashboard.php
│           ├── struktur.php
│           ├── pegawai.php
│           ├── pegawai-form.php
│           ├── departemen.php
│           ├── departemen-form.php
│           ├── proyek.php
│           ├── proyek-form.php
│           ├── penugasan.php
│           ├── penugasan-form.php
│           ├── penggajian.php
│           └── laporan.php
│
├── config/
│   └── config.php
│
├── database/
│   ├── 01_schema_dan_data.sql
│   └── 02_tambahan.sql
│
├── public/
│   ├── assets/
│   │   ├── css/
│   │   │   └── style-midnight.css
│   │   │
│   │   └── js/
│   │       └── app.js
│   │
│   └── index.php
│
├── .gitignore
├── index.php
└── README.md
```

## Perancangan Basis Data

Database `db_kepegawaian` memiliki empat tabel utama:

1. **departemen:** Menyimpan informasi departemen perusahaan.
2. **pegawai:** Menyimpan data pegawai, jabatan, gaji, departemen, dan relasi atasan.
3. **proyek:** Menyimpan informasi proyek dan anggaran.
4. **penugasan:** Menyimpan hubungan pegawai dengan proyek beserta jumlah jam kerja.

Objek tambahan pada database:

- `v_pegawai_dept`: View untuk menampilkan informasi pegawai beserta nama departemennya.
- `log_penyesuaian_gaji`: Tabel untuk mencatat riwayat penyesuaian gaji setiap departemen.

## Pemetaan Soal 5a–5j

| Soal | Fitur pada Aplikasi | Konsep SQL |
|---|---|---|
| 5a | Nama atasan pada daftar pegawai dan bagan organisasi | LEFT SELF JOIN, IFNULL |
| 5b | Statistik gaji setiap departemen | AVG, MAX, MIN, GROUP BY, HAVING |
| 5c | Departemen tanpa pegawai | LEFT JOIN, IS NULL |
| 5d | Jumlah anggota tim dan total jam kerja proyek | COUNT, SUM |
| 5e | Penyesuaian gaji massal dan daftar pegawai dari view | UPDATE JOIN, CREATE VIEW |
| 5f | Atasan dengan minimal tiga bawahan | SELF JOIN, HAVING |
| 5g | Pegawai yang tidak memiliki proyek | LEFT JOIN |
| 5h | Jumlah proyek dan total anggaran setiap departemen, termasuk nol | LEFT JOIN, IFNULL |
| 5i | Pegawai yang terlibat dalam lebih dari dua proyek | COUNT, SUM, HAVING |
| 5j | Anomali gaji pegawai yang lebih tinggi daripada atasannya | SELF JOIN, perbandingan kolom |

Query latihan Soal 5a–5j ditulis secara eksplisit di dalam file `app/models/SiPegawaiModel.php` dan diberi komentar sesuai nomor soal. Implementasi query latihan tersebut tidak menggunakan subquery.

## Urutan Demonstrasi Aplikasi

Hasil beberapa soal, khususnya Soal 5j, bergantung pada perubahan gaji yang dilakukan melalui Soal 5e. Oleh karena itu, demonstrasi aplikasi dilakukan dengan urutan berikut:

1. Siapkan database dalam kondisi awal melalui impor skrip `01_schema_dan_data.sql`, kemudian `02_tambahan.sql`.
2. Buka aplikasi SiPegawai melalui browser.
3. Masuk ke menu **Penggajian**.
4. Pilih departemen **Teknologi Informasi**.
5. Masukkan persentase kenaikan gaji sebesar **10%**.
6. Klik **Pratinjau** untuk melihat daftar pegawai beserta perubahan gajinya.
7. Periksa lima pegawai yang akan menerima penyesuaian.
8. Klik **Ya, Proses Kenaikan** untuk menjalankan penyesuaian gaji.
9. Pastikan notifikasi menunjukkan bahwa UPDATE mengubah lima baris.
10. Buka menu **Struktur Organisasi**, **Pegawai**, dan **Laporan SQL** untuk memeriksa hasil pengolahan data.

Penyesuaian gaji dicatat berdasarkan departemen melalui tabel `log_penyesuaian_gaji` agar proses kenaikan tidak diterapkan berulang kali pada departemen yang sama.

Untuk mengulangi demonstrasi dari kondisi awal, lakukan pencadangan data yang diperlukan, kemudian impor ulang kedua skrip SQL sesuai urutannya. Perlu diperhatikan bahwa skrip pertama akan menghapus database yang sudah ada.

## Validasi, Keamanan, dan Integritas Data

Aplikasi menerapkan beberapa mekanisme untuk menjaga validitas dan integritas data, yaitu:

- Pengolahan input menggunakan PDO prepared statement.
- Formulir POST menggunakan token CSRF.
- Validasi input dilakukan pada sisi server.
- Pegawai tidak dapat ditetapkan sebagai atasannya sendiri.
- Pegawai yang masih memiliki bawahan atau penugasan tidak dapat dihapus.
- Departemen yang masih digunakan oleh pegawai atau proyek tidak dapat dihapus.
- Proyek yang masih memiliki penugasan tidak dapat dihapus.
- Penyesuaian gaji massal menggunakan transaksi database melalui `beginTransaction`, `commit`, dan `rollBack`.
- Relasi antartabel menggunakan foreign key.
- Fitur pencarian dan paginasi tersedia pada daftar pegawai, departemen, proyek, dan penugasan.

## Kolaborasi dan Penggunaan GitHub

Repositori GitHub digunakan sebagai tempat penyimpanan source code dan dokumentasi proyek secara bersama-sama.

Setiap anggota kelompok bertanggung jawab terhadap bagian pekerjaan masing-masing dan diwajibkan melakukan commit menggunakan akun GitHub pribadi.

Contoh alur penggunaan Git:

```bash
# Mengambil perubahan terbaru dari repositori
git pull origin main

# Memeriksa perubahan
git status

# Menambahkan file yang telah dikerjakan
git add .

# Membuat commit
git commit -m "feat: memperbarui modul data pegawai"

# Mengirim perubahan ke repositori
git push origin main
```

Contoh pesan commit:

```text
chore: menyiapkan struktur awal aplikasi
feat: menambahkan pengelolaan database
feat: membuat dashboard dan modul pegawai
feat: menambahkan modul proyek dan penugasan
feat: mengimplementasikan penyesuaian gaji
docs: memperbarui dokumentasi proyek
```

Setiap anggota perlu melakukan commit secara berkala sesuai ketentuan tugas. Aktivitas melihat atau mengunduh repositori tidak dihitung sebagai commit.

Sebelum melakukan push, pastikan perubahan terbaru dari anggota lain sudah diperoleh agar tidak terjadi konflik pada file yang sama.

## Luaran Proyek

Luaran Mini Project SiPegawai meliputi:

1. Source code aplikasi berbasis web.
2. Database beserta skrip SQL.
3. Laporan akhir dalam format PDF yang memuat analisis, perancangan, implementasi, dan pengujian.
4. Lembar pengujian sistem yang telah diisi berdasarkan hasil pengujian aktual.
5. Video demonstrasi aplikasi berdurasi 5–10 menit.
6. Tautan repositori GitHub yang memuat source code dan riwayat kontribusi setiap anggota kelompok.

---

**SiPegawai – Sistem Informasi Kepegawaian dan Proyek**

Mini Project Mata Kuliah Basis Data Lanjut.

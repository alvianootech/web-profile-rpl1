# Website Profil Kelas XII RPL 1

## Deployment

**Live:** https://rploneofficial.freedev.app

## Ringkasan Proyek

Website profil kelas XII RPL 1. Menampilkan informasi kelas, profil siswa, dan dokumentasi foto kegiatan.

-   **Teknologi:** PHP native (tanpa framework), HTML, CSS, JavaScript
-   **Database:** MySQL (`web_profile_rpl1`)
-   **Desain:** Putih/soft blue dengan primary biru academic (`#2563EB`) dan aksen amber (`#F59E0B`)
-   **Konten awal:** Foto contoh dan data contoh
-   **Halaman:** Beranda, Tentang, Anggota, Galeri

## Struktur Folder

``` text
web_profil_kelas_rpl1/
├── index.php
├── tentang.php
├── anggota.php
├── galeri.php
├── .htaccess            Aturan server (mis. proteksi folder assets/uploads/)
├── admin/               Panel admin (dashboard, siswa, pengurus, perjalanan, galeri, profil, kontak, pembuat, akun)
├── database/            Dump SQL resmi, mis. web_profile_rpl1-v8.sql; schema.sql (struktur tanpa data)
├── tests/               Cek otomatis, mis. migration_check.php
├── assets/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── script.js
│   ├── images/
│   │   ├── hero/
│   │   ├── siswa/
│   │   ├── guru/
│   │   └── galeri/
│   └── uploads/      Foto unggahan panel admin
└── includes/
    ├── bootstrap.php   Koneksi DB, migrasi skema berversi, seed, helper admin
    ├── public-data.php Loader konten publik dengan fallback statis
    ├── header.php
    └── footer.php
```

## Isi Halaman

### Beranda (`index.php`)

-   Hero dengan foto utama, nama kelas, angkatan, dan pengantar singkat
-   Ringkasan statistik kelas
-   Beberapa foto pilihan
-   Tautan menuju halaman Tentang, Anggota, dan Galeri

### Tentang (`tentang.php`)

-   Cerita dan deskripsi kelas
-   Informasi wali kelas
-   Pengurus kelas
-   Informasi atau perjalanan kelas

### Anggota (`anggota.php`)

-   Daftar siswa dalam kartu foto
-   Nama dan informasi singkat siswa
-   Pencarian anggota jika diperlukan

### Galeri (`galeri.php`)

-   Foto kegiatan dalam susunan album atau grid
-   Kategori foto berdasarkan kegiatan
-   Foto dapat dibuka dalam tampilan lebih besar

## Pengaturan Koneksi Database

Default koneksi: host `127.0.0.1`, port `3306`, database `web_profile_rpl1`, user `root`, dan password kosong (default Laragon). Sesuaikan variabel lingkungan `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, dan `DB_PORT` bila konfigurasi MySQL berbeda.

### Instalasi database baru

Skema dibuat otomatis pada request pertama: `includes/bootstrap.php` membuat database dan seluruh tabel, lalu menyimpan `schema_version = 2` di tabel `settings`. Tidak ada langkah SQL wajib.

Bila ingin mengisi contoh data atau mengimpor struktur manual, gunakan file di `database/`:

-   `web_profile_rpl1-v8.sql` — dump resmi, struktur + data contoh (termasuk pengaturan kelas dan akun admin yang perlu diganti).
-   `schema.sql` — struktur tabel tanpa data. Setelah diimport, buka halaman sekali supaya migrasi melengkapi `schema_version` dan tabel `login_attempts`.

### Upgrade database lama

Jangan import ulang dump dan jangan menghapus database. Cukup buka halaman (halaman publik atau login admin): `bootstrap.php` membaca `schema_version` di tabel `settings`, menjalankan langkah migrasi yang belum selesai, lalu menaikkannya ke `2`. Perubahan bersifat menambah (`CREATE TABLE IF NOT EXISTS`), jadi data pengguna yang sudah ada tidak diubah atau dihapus. Langkah v2 menambahkan tabel `login_attempts` (rate limit login). Untuk memastikan versi sebelum menghapus/backup, jalankan: `SELECT v FROM settings WHERE k = 'schema_version';`

Skema juga disimpan dan ditingkatkan otomatis oleh panel admin melalui `schema_version` di tabel `settings`. Halaman publik membaca data anggota dari database dan perubahan pada panel admin langsung ditampilkan di halaman publik. Profil anggota (biodata dan tautan media sosial) serta kontak footer juga dikelola melalui panel admin. Akun admin pertama dibuat otomatis hanya bila environment variable `ADMIN_USER` dan `ADMIN_PASS` diisi (panel hosting atau `SetEnv` di `.htaccess`); tanpa keduanya, halaman login menampilkan instruksi setup dan tidak ada akun yang dibuat. Di production gunakan pengguna database khusus non-root melalui `DB_USER` dan `DB_PASS`; default `root` tanpa password hanya untuk Laragon lokal.

Penyemaian (seed) dari file statis `data/kelas.php` dan `data/siswa.php` sudah tidak dipakai karena folder `data/` tidak tersedia; jalur seed resmi adalah dump SQL di `database/`.

### Pengujian migrasi

Cek migrasi skema (membuat dan menghapus database sementara sendiri):

``` bash
php tests/migration_check.php
```

Header dan footer dibuat sebagai komponen bersama di folder `includes/`, lalu dipanggil dengan `include` atau `require` pada setiap halaman agar navigasi dan tampilan tetap konsisten.

## Catatan

-   Ganti foto contoh dengan foto asli beresolusi baik sebelum website
    dipublikasikan.
-   Pastikan ada izin untuk memublikasikan foto dan informasi siswa
    maupun guru.
-   Gunakan layout responsif agar nyaman diakses dari ponsel dan
    desktop.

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
profil-kelas/
├── index.php
├── tentang.php
├── anggota.php
├── galeri.php
├── admin/            Panel admin (dashboard, siswa, pengurus, perjalanan, galeri, profil, kontak, pembuat, akun)
├── database/         Dump SQL resmi, mis. web_profile_rpl1-v8.sql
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

Default koneksi: host `127.0.0.1`, port `3306`, database `web_profile_rpl1`, user `root`, dan password kosong (default Laragon). Sesuaikan variabel lingkungan `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, dan `DB_PORT` bila konfigurasi MySQL berbeda. Database disiapkan dengan mengimpor dump terbaru di folder `database/` (saat ini `web_profile_rpl1-v8.sql`), yang berisi seluruh tabel dan data awal. Skema juga dibuat dan ditingkatkan otomatis oleh panel admin melalui `schema_version` di tabel `settings`. Halaman publik membaca data anggota dari database dan perubahan pada panel admin langsung ditampilkan di halaman publik. Profil anggota (biodata dan tautan media sosial) serta kontak footer juga dikelola melalui panel admin. Akun admin pertama dibuat otomatis hanya bila environment variable `ADMIN_USER` dan `ADMIN_PASS` diisi (panel hosting atau `SetEnv` di `.htaccess`); tanpa keduanya, halaman login menampilkan instruksi setup dan tidak ada akun yang dibuat. Di production gunakan pengguna database khusus non-root melalui `DB_USER` dan `DB_PASS`; default `root` tanpa password hanya untuk Laragon lokal.

Header dan footer dibuat sebagai komponen bersama di folder `includes/`, lalu dipanggil dengan `include` atau `require` pada setiap halaman agar navigasi dan tampilan tetap konsisten.

## Catatan

-   Ganti foto contoh dengan foto asli beresolusi baik sebelum website
    dipublikasikan.
-   Pastikan ada izin untuk memublikasikan foto dan informasi siswa
    maupun guru.
-   Gunakan layout responsif agar nyaman diakses dari ponsel dan
    desktop.

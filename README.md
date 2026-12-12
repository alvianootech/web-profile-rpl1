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
│   └── uploads/
└── includes/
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

Default koneksi: host `127.0.0.1`, port `3306`, database `web_profile_rpl1`, user `root`, dan password kosong (default Laragon). Sesuaikan variabel lingkungan `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, dan `DB_PORT` bila konfigurasi MySQL berbeda. Database dapat disiapkan dengan mengimpor dump `database/web_profile_rpl1-v3.sql`; dump tersebut berisi tabel `siswa`, sedangkan tabel lain dibuat otomatis saat panel admin dibuka. Halaman publik membaca data anggota dari database dan perubahan pada panel admin langsung ditampilkan di halaman publik. Profil anggota (biodata dan tautan media sosial) serta kontak footer juga dikelola melalui panel admin. Akun admin pertama dibuat otomatis hanya bila environment variable `ADMIN_USER` dan `ADMIN_PASS` diisi (panel hosting atau `SetEnv` di `.htaccess`); tanpa keduanya, halaman login menampilkan instruksi setup dan tidak ada akun yang dibuat.

Header dan footer dibuat sebagai komponen bersama di folder `includes/`, lalu dipanggil dengan `include` atau `require` pada setiap halaman agar navigasi dan tampilan tetap konsisten.

## Catatan

-   Ganti foto contoh dengan foto asli beresolusi baik sebelum website
    dipublikasikan.
-   Pastikan ada izin untuk memublikasikan foto dan informasi siswa
    maupun guru.
-   Gunakan layout responsif agar nyaman diakses dari ponsel dan
    desktop.

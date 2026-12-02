# Website Profil Kelas --- XII RPL 1

## Ringkasan Proyek

Website profil kelas untuk memperkenalkan kelas XII RPL 1 melalui
informasi kelas, profil siswa, dan dokumentasi foto kegiatan.

-   **Teknologi:** PHP native (tanpa framework), HTML, CSS, dan
    JavaScript
-   **Database:** MySQL (`web_profile_rpl1`) untuk panel admin dan halaman
    publik; data PHP statis menjadi cadangan bila tersedia dan database
    belum terisi
-   **Desain:** Terang bersih --- putih/soft blue dengan primary biru
    academic (`#2563EB`) dan aksen amber (`#F59E0B`)
-   **Konten awal:** Foto contoh dan data contoh
-   **Halaman:** Beranda, Tentang, Anggota, Galeri
-   **Kenangan Kita:** Tidak termasuk untuk saat ini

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
│   └── images/
│       ├── hero/
│       ├── siswa/
│       ├── guru/
│       └── galeri/
├── includes/
│   ├── header.php
│   └── footer.php
└── data/
    ├── kelas.php
    └── siswa.php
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

## Panel Admin

Buka `http://localhost/web_profil_kelas_rpl1/admin/login.php` (Laragon:
nyalakan Apache dan MySQL). Aplikasi menggunakan database
`web_profile_rpl1`. Tabel yang belum ada dibuat saat halaman admin pertama
kali dibuka; konten dari `data/kelas.php` dan `data/siswa.php` diisi satu
kali jika file tersebut tersedia.

-   **Login awal:** `admin` / `admin123`. Segera ganti di menu **Akun Admin**.
-   **Profil Kelas:** nama, sekolah, angkatan, foto utama, pengantar,
    deskripsi, wali kelas (+ foto), angka statistik beranda.
-   **Anggota:** tambah, ubah, hapus, cari, atur urutan, unggah foto.
-   **Pengurus** dan **Jejak Kelas:** daftar di halaman Tentang.
-   **Galeri:** unggah foto per kategori; kategori baru = album baru.
-   **Kompetensi, Kegiatan & Project, Kontak:** bagian tambahan di
    beranda dan footer.

Foto unggahan disimpan di `assets/uploads/` (JPG/PNG/WebP, maks. 5 MB).
Jumlah siswa di beranda dihitung otomatis dari daftar Anggota.

## Pengaturan Koneksi Database

Default koneksi: host `127.0.0.1`, port `3306`, database
`web_profile_rpl1`, user `root`, dan password kosong (default Laragon).
Sesuaikan variabel lingkungan `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`,
dan `DB_PORT` bila konfigurasi MySQL berbeda. Database dapat disiapkan
dengan mengimpor dump `database/web_profile_rpl1-v3.sql`; dump tersebut
berisi tabel `siswa`, sedangkan tabel lain dibuat otomatis saat panel admin
dibuka. Halaman publik membaca data anggota dari database dan
perubahan pada panel admin langsung ditampilkan di halaman publik.
Profil anggota (biodata dan tautan media sosial) serta kontak footer juga
dikelola melalui panel admin.

Jika koneksi database tidak tersedia, halaman publik menggunakan data
cadangan PHP di folder `data/` bila folder tersebut tersedia.

Header dan footer dibuat sebagai komponen bersama di folder `includes/`,
lalu dipanggil dengan `include` atau `require` pada setiap halaman agar
navigasi dan tampilan tetap konsisten.

## Catatan

-   Ganti foto contoh dengan foto asli beresolusi baik sebelum website
    dipublikasikan.
-   Pastikan ada izin untuk memublikasikan foto dan informasi siswa
    maupun guru.
-   Gunakan layout responsif agar nyaman diakses dari ponsel dan
    desktop.

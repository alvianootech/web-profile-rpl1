# PRD - Migrasi Web Profil Kelas XII RPL 1 dari Data Statis (Non-Database) ke Database SQL (MySQL)

## 1. Ringkasan
Website profil kelas XII RPL 1 saat ini menyimpan konten di array PHP statis (`data/kelas.php`, `data/siswa.php`) dan admin panel sudah sebagian memakai MySQL. PRD ini merumuskan migrasi penuh dari sumber data statis ke database SQL, sehingga seluruh konten publik (beranda, tentang, anggota, galeri) dan admin panel terhubung ke satu sumber data tunggal (MySQL), dengan fallback statis opsional.

## 2. Tujuan
- Menjadikan database SQL sebagai sumber data tunggal (single source of truth) untuk seluruh konten website.
- Menghilangkan ketergantungan pada file PHP statis untuk konten publik.
- Memastikan data awal (seed) terisi otomatis dari `data/kelas.php` dan `data/siswa.php` satu kali.
- Menjaga kompatibilitas: halaman publik tetap render bila database tidak tersedia (fallback statis).

## 3. Ruang Lingkup
### In Scope
- Tabel: `admins`, `profile`, `contacts`, `settings`, `siswa`, `pengurus`, `perjalanan`, `galeri`.
- Halaman publik: `index.php`, `tentang.php`, `anggota.php`, `galeri.php`.
- Panel admin: CRUD untuk siswa, pengurus, perjalanan, galeri, profil, contacts, settings.
- Seeding otomatis dari data statis.
- Fallback ke data statis jika DB tidak aktif.

### Out of Scope
- Multi-kelas / multi-tenant.
- Migrasi ke DBMS lain (PostgreSQL, SQLite).
- Cache layer (Redis, file cache).

## 4. Kondisi Saat Ini (As-Is)
- Data konten dapat dibaca dari MySQL; data PHP statis hanya menjadi seed/fallback jika tersedia.
- `includes/public-data.php`: loader halaman publik memakai MySQL lalu fallback statis.
- `includes/bootstrap.php`: membuat DB & tabel otomatis + seed.
- Admin panel (`admin/*`) mengelola konten MySQL, termasuk biodata dan media sosial siswa.
- Halaman anggota, tentang, dan footer menggunakan data siswa/kontak dari MySQL.

## 5. Target (To-Be)
- Semua halaman publik membaca dari MySQL (via `rpl_public_*`).
- Data statis hanya dipakai sebagai seed awal dan fallback.
- Tabel `siswa` menyimpan `tentang_saya` (biodata lengkap) dan `sosmed` (JSON).
- Settings menyimpan seluruh konfigurasi kelas (sekolah, angkatan, wali kelas, statistik).

## 6. Skema Database (SQL)
Lihat `includes/bootstrap.php` (auto-create). Ringkasan:

```sql
CREATE TABLE admins (id, username UNIQUE, password_hash, created_at);
CREATE TABLE profile (id TINYINT PK, full_name, display_name, role, tagline, hero_desc, about, photo);
CREATE TABLE contacts (id, platform, label, value, url, sort_order);
CREATE TABLE settings (k PK, v TEXT);
CREATE TABLE siswa (id, nama, jabatan, deskripsi_singkat, tentang_saya, foto, sosmed, sort_order);
CREATE TABLE pengurus (id, nama, jabatan, sort_order);
CREATE TABLE perjalanan (id, tahun, judul, deskripsi, sort_order);
CREATE TABLE galeri (id, kategori, judul, foto, sort_order);
```

### Integrasi yang sudah dilengkapi
- Tabel `siswa` menyimpan `tentang_saya TEXT` dan `sosmed JSON`, dan form admin mengelolanya.
- Loader anggota membaca data dari database termasuk sebelum flag `seeded` ada, selama tabel memiliki data.
- Data kontak yang dikelola admin ditampilkan di footer.
- Field `profile.display_name` dipakai sebagai nama kelas.

## 7. Penerapan Integrasi
1. Field `siswa.tentang_saya` dan `siswa.sosmed` disimpan melalui admin dan dibaca loader publik.
2. Halaman anggota dan tentang memakai data siswa dari database.
3. Halaman beranda, tentang, dan galeri memakai profil serta konten yang dimuat dari database.
4. Kontak database ditampilkan di footer; URL dibatasi ke HTTP, HTTPS, atau alamat email.
5. Fallback statis tetap digunakan jika koneksi database tidak tersedia.

## 8. Migrasi Data (Seed)
- Seed dijalankan sekali (flag `seeded` di `settings`).
- Sumber: `data/kelas.php`, `data/siswa.php`.
- Setelah seed, admin mengelola data via panel; data statis tidak lagi dipakai (kecuali fallback).

## 9. Risiko & Mitigasi
| Risiko | Mitigasi |
|---|---|
| Data hilang saat re-seed | Seed hanya jalan jika `seeded` belum ada; jangan reset tanpa konfirmasi. |
| Tautan kontak tidak valid | Validasi URL di panel admin dan hanya tampilkan skema HTTP, HTTPS, atau mailto di publik. |
| DB tidak aktif di production | Fallback statis tetap aktif. |
| Upload foto path rusak | Validasi path; simpan relatif `assets/uploads/`. |

## 10. Kriteria Sukses (Acceptance)
- Halaman publik menampilkan data dari DB (verifikasi via ubah data di admin → tampil di publik).
- Seed berjalan otomatis saat admin pertama dibuka.
- Fallback statis berfungsi bila MySQL dimatikan.
- Admin CRUD berfungsi untuk semua entitas.
- Field `tentang_saya` & `sosmed` tersimpan dan ditampilkan.

## 11. Estimasi
- Skema + seed: 1 hari
- Loader & halaman publik: 1 hari
- Admin form: 1 hari
- Testing & fallback: 0.5 hari
- Total: ~3.5 hari

## 12. Lampiran
- `includes/bootstrap.php` - auto-create & seed.
- `includes/public-data.php` - loader publik.
- `data/kelas.php`, `data/siswa.php` - sumber seed.

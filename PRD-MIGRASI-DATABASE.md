# PRD — Migrasi Web Profil Kelas XII RPL 1 dari Data Statis (Non-Database) ke Database SQL (MySQL)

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
- `data/kelas.php` & `data/siswa.php`: array PHP statis berisi kelas, wali kelas, pengurus, perjalanan, galeri, siswa (26 orang).
- `includes/public-data.php`: fungsi loader yang mencoba MySQL lalu fallback statis.
- `includes/bootstrap.php`: membuat DB & tabel otomatis + seed.
- Admin panel (`admin/*`) sudah CRUD ke MySQL.

## 5. Target (To-Be)
- Semua halaman publik membaca dari MySQL (via `rpl_public_*`).
- Data statis hanya dipakai sebagai seed awal dan fallback.
- Tabel `siswa` menyimpan `tentang_saya` (biodata lengkap) dan `sosmed` (JSON) — saat ini hanya `deskripsi_singkat` & `foto`.
- Settings menyimpan seluruh konfigurasi kelas (sekolah, angkatan, wali kelas, statistik).

## 6. Skema Database (SQL)
Lihat `includes/bootstrap.php` (auto-create). Ringkasan:

```sql
CREATE TABLE admins (id, username UNIQUE, password_hash, created_at);
CREATE TABLE profile (id TINYINT PK, full_name, display_name, role, tagline, hero_desc, about, photo);
CREATE TABLE contacts (id, platform, label, value, url, sort_order);
CREATE TABLE settings (k PK, v TEXT);
CREATE TABLE siswa (id, nama, jabatan, deskripsi_singkat, foto, sort_order);
CREATE TABLE pengurus (id, nama, jabatan, sort_order);
CREATE TABLE perjalanan (id, tahun, judul, deskripsi, sort_order);
CREATE TABLE galeri (id, kategori, judul, foto, sort_order);
```

### Gap yang harus dilengkapi
- Tabel `siswa`: tambah kolom `tentang_saya TEXT` dan `sosmed JSON` (saat ini tidak disimpan).
- Tabel `profile`: pastikan field `display_name` dipakai untuk nama kelas.

## 7. Rencana Migrasi
1. **Audit**: petakan semua field di `data/*.php` ke kolom tabel.
2. **Skema**: tambah kolom yang kurang (`siswa.tentang_saya`, `siswa.sosmed`).
3. **Seed**: perbarui `seed_class_content()` agar menyimpan field baru.
4. **Loader publik**: perbarui `rpl_public_siswa()` agar mengambil `tentang_saya` & `sosmed`.
5. **Halaman publik**: pastikan `anggota.php` menampilkan biodata lengkap dari DB.
6. **Admin**: tambah form input untuk `tentang_saya` & `sosmed`.
7. **Fallback**: pertahankan fallback statis bila DB tidak aktif.
8. **Cleanup**: hapus ketergantungan statis dari halaman publik setelah verifikasi.

## 8. Migrasi Data (Seed)
- Seed dijalankan sekali (flag `seeded` di `settings`).
- Sumber: `data/kelas.php`, `data/siswa.php`.
- Setelah seed, admin mengelola data via panel; data statis tidak lagi dipakai (kecuali fallback).

## 9. Risiko & Mitigasi
| Risiko | Mitigasi |
|---|---|
| Data hilang saat re-seed | Seed hanya jalan jika `seeded` belum ada; jangan reset tanpa konfirmasi. |
| Field tidak tersimpan (tentang_saya, sosmed) | Tambah kolom + update seed & CRUD. |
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
- `includes/bootstrap.php` — auto-create & seed.
- `includes/public-data.php` — loader publik.
- `data/kelas.php`, `data/siswa.php` — sumber seed.

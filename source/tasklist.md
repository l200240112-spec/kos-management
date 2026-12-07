# Tasklist: Sistem Manajemen Kos Berbasis Web

Sumber: `source/SRS Sistem Manajemen Kos Berbasis Web.md` dan `source/desain.md`.
Target: Laravel 13.44, PHP 8.3, Tailwind CSS v4, Vite 8.

Dokumen ringkas. Catat keputusan, status, dan penghalang saja. `source/desain.md` adalah acuan visual, jangan disalin penuh ke sini.

## 1. Aturan

1. Pakai antislop mode `during` dan ikuti `source/desain.md`. Jangan mengarang token, warna, ukuran, atau layout baru.
2. Jangan commit atau push otomatis. Pemilik repo commit manual.
3. Jobdesk saya: kamar dan dashboard (terbatas data kamar). Jangan implementasikan penghuni, pembayaran, atau form publik, itu milik rekan tim.
4. Satu task satu commit, pesan memakai ID task, contoh `T-021 kamar: filter status`.
5. Task selesai hanya jika kriteria lulus dan halaman benar-benar dibuka. Jangan centang karena kode sudah ditulis.
6. Jangan menambah paket tanpa persetujuan.
7. Teks antarmuka bahasa Indonesia. Format uang `Rp` + `number_format($nilai, 0, ',', '.')`.

## 2. Status per 7 Desember 2026

Sudah jalan:

- `/login` dan `/dashboard` (wajib auth), tujuh route `kamar.*` di grup auth.
- `/kamar` daftar dan filter (200), form tambah dan ubah (200), detail kamar (200).
- Token warna, font Inter, sidebar ikon 768 sampai 1199px, dan `.tabel-responsif`.
- Komponen `status-badge`, `empty-state`, `stat-card`, `list-row`.
- Migration dan model `Kamar`.
- `php artisan test`: 4 lulus, 1 error.

Belum:

- Modul penghuni dan pembayaran, termasuk relasi `Kamar::penghuniAktif()` dan `Kamar::pembayaran()` yang masih dikomentari.
- Test `KamarDipakaiUlangTest` masih gagal karena model `Penghuni` dan `Pembayaran` belum ada.

## 3. Kontrak penting

| Hal | Nilai |
| --- | --- |
| Database dev | MySQL `kos_management`, `127.0.0.1:3306`, root tanpa kata sandi |
| Database test | SQLite `:memory:` dari `phpunit.xml` |
| Auth | `Auth::attempt`, throttle 5 percobaan per menit, tanpa route register |
| Status kamar | `tersedia`, `terisi` lewat enum `StatusKamar` |
| Status pembayaran | `menunggu_validasi`, `lunas`, `belum_lunas` |
| Tipe kolom | `string`, `integer`, `decimal(12,2)`, `date`, `timestamp`, tanpa enum DB |
| Zona waktu | `Asia/Jakarta`, locale `id` |
| Bukti bayar | Disk `local`, disajikan lewat route admin |

## 4. Desain wajib mengikuti `source/desain.md`

- Warna: `--primary #0B6664`, `--accent #FFCB45`, `--bg #F2F1ED`, `--surface #FFFFFF`, `--text #141414`, `--muted #6B6F72`, `--border #E8E8E5`, `--danger #B42318`.
- Font Inter, cadangan `system-ui`. Angka statistik 32/500, judul halaman 20/700, judul panel 16/700, isi 14/400 dan 600, keterangan 12/400.
- Jarak 4, 8, 12, 16, 24, 32px. Radius kartu 12, tombol dan input 8, avatar 10, label 6. Bayangan `0 1px 2px rgba(0,0,0,.04)`.
- Sidebar putih 220px, menu aktif `--accent`, konten `--bg` dengan padding 24px.
- Badge status selalu memuat teks dan ikon. Kamar: Tersedia `#E0F0EF` / `#0B6664` ikon pintu, Terisi `#E3E9FB` / `#2F4396` ikon orang.
- Tabel: header `--muted` 12px, baris 56px, garis pemisah tipis. Di bawah 768px tabel menjadi kartu dan sidebar menjadi menu geser. Pada 768 sampai 1199px sidebar menjadi ikon.
- Keadaan: kosong (ikon, pesan, tombol bila relevan), memuat ("Menyimpan..." atau "Mengirim..."), galat `--danger`, fokus keyboard 2px `--primary`.

## 5. Jobdesk saya

### Kamar

- [x] T-004 Migration `kamar`: `no_kamar` unik, `tipe`, `harga` decimal, `status` default `tersedia`.
- [x] T-021 Daftar kamar dengan filter Semua, Tersedia, Terisi. Kolom No. Kamar, Tipe, Harga, Status, Aksi, sesuai desain 5.4.
- [x] T-022 Form tambah dan ubah dengan validasi bahasa Indonesia.
- [x] T-024 Badge status memakai ikon pintu dan ikon orang.
- [x] T-020 Tujuh route kamar berada di `middleware('auth')`, login manual memakai `LoginController`.
- [ ] T-023 Hapus kamar. Pengecekan relasi tetap ada, verifikasi penolakan setelah T-008. Tombol hapus memakai konfirmasi.
- [x] Detail kamar: menampilkan data kamar saja tanpa memuat relasi rekan.

### Dashboard (batas jobdesk)

- [x] `DashboardController` dan route `dashboard` di grup auth.
- [x] Tata letak mengikuti desain 3: sidebar 220px, tiga kartu statistik dan satu tombol utama, lalu panel dengan rasio 1 : 1 : 0,9.
- [x] Kartu dan panel yang hanya butuh data kamar: Kamar Tersedia.
- [x] Kartu Menunggu Validasi, Total Penghuni, panel Penghuni, dan panel Pembayaran diganti catatan "menunggu modul rekan", tanpa angka palsu.
- [x] Tombol "Tambah Penghuni" tidak dipasang selama modul penghuni belum ada.
- [x] Sidebar hanya menautkan route yang ada. Menu rekan tetap berlabel "Segera".
- [x] Tanggal Indonesia.

### Layout dan komponen bersama

- [x] T-012 Token warna dari bagian 4 di `@theme`, plus radius, jarak, bayangan, dan font Inter.
- [x] `.tabel-responsif`: header 12px `--muted`, baris 56px, berubah jadi kartu di bawah 768px.
- [x] Sidebar ikon pada 768 sampai 1199px, menu geser di bawah 768px.
- [x] Komponen yang dibutuhkan dashboard: `stat-card` dan `list-row`, mengikuti desain bagian 4.

## 6. Dependensi rekan

- T-005 dan T-006: migration `penghuni` dan `pembayaran`.
- T-008: model dan relasi kamar.
- T-025 sampai T-030: controller penghuni.
- T-031 sampai T-041: pembayaran dan form publik.
- Tanpa bagian ini, detail kamar, hapus kamar, dashboard penuh, dan test T-045 sampai T-049 tetap gagal.

## 7. Risiko penting

- Test feature baru `AksesDanKamarTest` memakai `RefreshDatabase`. `KamarDipakaiUlangTest` tetap gagal sampai model rekan ada.
- `.env` dev MySQL, `.env.example` masih SQLite. Jangan timpa `.env`.
- Relasi kamar masih dikomentari. `bisaDihapus()` memakai `method_exists` supaya tidak error, dan pengecekan aktif lagi setelah T-008.
- Angka dashboard tanpa sumber nyata melanggar antislop R-17 dan R-38.

## 8. Keputusan terbuka

- Kamar dengan riwayat pembayaran: tolak hapus seperti T-023, atau tambah kolom `aktif` dan izinkan hapus permanen.

# Tasklist: Sistem Manajemen Kos Berbasis Web

Sumber: `source/SRS Sistem Manajemen Kos Berbasis Web.md` dan `source/desain.md`.
Target: Laravel 13.44.1, PHP 8.3.36, Tailwind CSS v4, Vite 8.

Dokumen ini disusun agar setiap task bisa dikerjakan tanpa keputusan tersisa. Kontrak teknis di bagian 3 sudah dikunci. Kalau ada task yang tidak cocok dengan kontrak, ubah kontraknya dulu, jangan langsung mengerjakan task.

## 1. Aturan eksekusi

1. Kerjakan berurutan sesuai kolom `Setelah`. Task dengan `Setelah` kosong hanya T-001.
2. Satu task satu commit. Pesan commit memakai ID task, contoh `T-021 kamar: tabel dan filter status`.
3. Task selesai hanya jika semua isi kolom `Selesai bila` lulus. Jangan menandai selesai karena kode sudah ditulis.
4. Jalankan `php artisan test` di akhir setiap fase. Fase yang gagal tidak boleh dilanjutkan.
5. Kalau satu task gagal, perbaiki task itu. Jangan menambal task lain supaya lulus.
6. Jangan menambah paket di luar yang tercantum di kontrak teknis tanpa persetujuan.
7. Semua teks antarmuka memakai bahasa Indonesia.

## 1a. Status eksekusi

### Fase 0: fondasi

- [x] T-001 Periksa lingkungan dan koneksi database
- [x] T-002 Siapkan database dev dan jalankan migration bawaan
- [x] T-003 Set `APP_NAME="Kos Management"`, `APP_LOCALE=id`, timezone `Asia/Jakarta`
- [x] T-004 Migration `kamar`
- [x] T-005 Migration `penghuni`
- [x] T-006 Migration `pembayaran`
- [x] T-007 Enum `StatusKamar` dan `StatusPembayaran`
- [x] T-008 Model `Kamar`, `Penghuni`, `Pembayaran`
- [x] T-009 Seeder akun admin dan hapus route register
- [x] T-010 Login manual dengan throttle dan logout
- [x] T-011 Halaman login sesuai desain 5.2

### Fase 1: layout dan komponen

- [x] T-012 Token desain di `resources/css/app.css` lewat `@theme`, font Inter aktif
- [x] T-013 `layouts/admin.blade.php` dengan sidebar 220px dan topbar tanggal Indonesia
- [x] T-014 `layouts/public.blade.php` satu kartu maksimal 440px
- [x] T-015 Komponen `stat-card`, `status-badge`, `list-row`, `button`
- [x] T-016 Komponen modal Cek Bukti dengan `<dialog>` native
- [x] T-017 Komponen `empty-state` dan perilaku memuat serta galat
- [x] T-018 Responsif sidebar, panel, dan tabel
- [x] T-019 Audit aksesibilitas dasar

### Fase 2: kamar

- [x] T-020 `KamarController` resource dan tujuh route di grup auth
- [x] T-021 Halaman daftar kamar dengan filter Semua, Tersedia, Terisi
- [x] T-022 Form tambah dan ubah kamar dengan validasi bahasa Indonesia
- [x] T-023 Hapus kamar dengan aturan FR-13
- [x] T-024 Tampilan status kamar dengan ikon pintu dan ikon orang

### Fase 3: penghuni

- [x] T-025 `PenghuniController` resource dan route model binding `{penghuni}`
- [x] T-026 Daftar penghuni dengan pencarian nama, nomor HP, atau kamar
- [x] T-027 Tambah penghuni dalam transaksi, kamar wajib tersedia dan jadi terisi
- [x] T-028 Ubah penghuni dan pindah kamar dengan status kamar yang konsisten
- [x] T-029 Hapus penghuni, kamar kembali tersedia, pembayaran tetap tersimpan
- [x] T-030 Form penghuni dengan pilihan kamar tersedia dan kamar sekarang

### Fase 4: form publik dan pembayaran

- [x] T-031 Route publik `/bayar`, `PembayaranPublikController`, dan layout publik tanpa sidebar
- [x] T-032 Halaman kirim bukti dengan pratinjau foto dan tombol selebar kartu
- [x] T-033 Validasi form publik lewat `SimpanPembayaranPublikRequest`
- [x] T-034 Simpan kiriman dalam transaksi, file privat per tahun, status Menunggu Validasi
- [x] T-035 Penyajian bukti hanya lewat route admin di grup auth
- [x] T-036 Daftar pembayaran dengan filter status dan prioritas Menunggu Validasi
- [x] T-037 Form tambah dan ubah pembayaran dengan penghuni mengikuti kamar
- [x] T-038 Tombol Lunas dan Belum Lunas mengisi waktu validasi
- [x] T-039 Hapus pembayaran beserta file buktinya
- [x] T-040 Modal Cek Bukti dengan foto, data, dan aksi validasi
- [x] T-041 Uji manual form publik: lengkap, tanpa foto, PDF, 3 MB, dan kamar kosong

### Fase 5: dashboard

- [x] T-042 `DashboardController` dan tiga kartu ringkasan
- [x] T-043 Tiga panel dashboard dengan data nyata dan state kosong
- [x] T-044 Aksi dashboard: tambah penghuni, cek bukti, dan tanggal Indonesia

### Fase 6: pengujian

- [x] T-045 Factory `Kamar`, `Penghuni`, `Pembayaran` dan `RefreshDatabase`
- [x] T-046 Test T-01 dan T-02 (form publik valid dan file tidak valid)
- [x] T-047 Test T-03 dan T-04 (akses dashboard dan nomor kamar ganda)
- [x] T-048 Test T-05 dan T-06 (penghuni menempati kamar dan status lunas tampil)
- [x] T-049 Test nomor kamar dipakai ulang dengan riwayat pembayaran tetap ada
- [x] T-050 Gerbang kualitas: pint, test, build, dan log tanpa error baru

### Fase 7: rilis

- [x] T-051 Arahkan `/` ke `/bayar` dan rapikan `welcome.blade.php`
- [x] T-052 README dan `.env.example` untuk setup Kos Management
- [x] T-053 Pemeriksaan akhir 360px, 768px, 1280px, menu, logout, dan data

### Status akhir

- [x] Semua fase selesai (T-001..T-053)

## 2. Prasyarat lingkungan (T-001)

Periksa sebelum menulis kode. Hasil pemeriksaan di mesin ini: PHP 8.3.36, Laravel 13.44.1, `upload_max_filesize` 2G, `post_max_size` 2G. Batas unggah server bukan hambatan.

Yang harus dipastikan:

- `php artisan --version` mengembalikan `13.44.1`.
- `php artisan migrate:status` berjalan tanpa error koneksi.
- Database `kos_management` ada di MySQL `127.0.0.1:3306`, user `root` tanpa kata sandi sesuai `.env`.
- `npm run build` berhasil sekali sebelum task desain dimulai.
- `database/database.sqlite` tidak dipakai di dev karena `.env` memakai MySQL. File ini hanya relevan kalau T-002 jatuh ke rencana cadangan.

Rencana cadangan: jika MySQL tidak tersedia, buat `database/database.sqlite`, ubah `DB_CONNECTION=sqlite` dan kosongkan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env`, lalu catat perubahan itu di README. Migration tetap harus portable (lihat bagian 3) supaya test SQLite tidak berbeda perilaku.

## 3. Kontrak teknis

| Hal | Nilai yang dipakai | Alasan |
| --- | --- | --- |
| Database dev | MySQL `kos_management` | Sesuai `.env` yang sudah ada |
| Database test | SQLite `:memory:` | Sudah diatur `phpunit.xml` |
| Tipe kolom | `string`, `integer`, `decimal(12,2)`, `date`, `timestamp`, tanpa `enum` DB | `decimal` menghindari galat pembulatan uang, `string` portable di MySQL dan SQLite |
| Status | PHP enum di `app/Enums` + cast model | Mencegah salah ketik status di controller dan view |
| Auth | Controller login manual dengan `Auth::attempt` dan `RateLimiter` | Breeze/UI belum tentu cocok dengan Laravel 13, sedangkan `Auth` sudah tersedia di framework |
| Register | Tidak ada route | FR-08 |
| Judul | "Management" | Jawaban SRS 9.2 |
| Nomor kamar | Satu record kamar permanen per nomor, unik, dipakai ulang penghuni berikutnya | Jawaban Anda |
| Form publik | Dropdown berisi semua kamar, termasuk yang kosong | Jawaban Anda |
| Pembayaran | `periode_bulan` 1-12, `periode_tahun`, `nominal` nullable | Jawaban SRS 9.2, publik tidak mengisi periode |
| Bukti bayar | Disk `local` (privat), path di DB, disajikan route admin | NFR-04 |
| Modal | Elemen `<dialog>` native | Escape dan pengelolaan fokus tanpa JavaScript tambahan |
| Ikon | SVG inline per aksi, tanpa library ikon borongan | desain.md mengusulkan Lucide, tapi tiap ikon harus relevan dengan aksinya |
| Font | Inter lewat `@fontsource-variable/inter`, cadangan `system-ui` | desain.md 2.3, di-host lokal agar tidak memblokir render |
| Zona waktu | `Asia/Jakarta`, locale `id` | Tanggal dashboard dan label hari harus WIB |
| Format uang | `Rp` + `number_format($nilai, 0, ',', '.')` | Konsisten di semua tabel |
| Status kamar | `tersedia`, `terisi` | FR-12 |
| Status pembayaran | `menunggu_validasi`, `lunas`, `belum_lunas` | FR-21, desain.md 2.2 |

## 4. Peta fase

| Fase | Task | Isi | Gerbang |
| --- | --- | --- | --- |
| 0 | T-001..T-011 | Lingkungan, database, model, auth | Login manual berhasil, `migrate:fresh` bersih |
| 1 | T-012..T-019 | Token desain, layout, komponen, responsif | Halaman kosong tampil benar di 360px dan 1280px |
| 2 | T-020..T-024 | Kamar | CRUD kamar dan aturan hapus berjalan |
| 3 | T-025..T-030 | Penghuni | Status kamar berubah otomatis dan konsisten |
| 4 | T-031..T-041 | Form publik dan pembayaran | Bukti masuk, tampil, dan bisa divalidasi |
| 5 | T-042..T-044 | Dashboard | Tiga kartu statistik dan tiga panel terisi data nyata |
| 6 | T-045..T-050 | Pengujian | `php artisan test` dan pint bersih |
| 7 | T-051..T-053 | Rilis | Build produksi dan README siap |

## 5. Fase 0: fondasi

| ID | Task | Pemilik | Setelah | Selesai bila |
| --- | --- | --- | --- | --- |
| T-001 | Periksa lingkungan dan koneksi database | Bersama | | `php artisan --version` 13.44.1, `php artisan migrate:status` sukses, `npm run build` sukses |
| T-002 | Siapkan database dev dan jalankan migration bawaan | Bersama | T-001 | Tabel `users`, `cache`, `jobs` ada, `php artisan db:show` menampilkan koneksi MySQL |
| T-003 | Set `APP_NAME="Kos Management"`, `APP_LOCALE=id`, `timezone` `Asia/Jakarta` di `config/app.php` | Bersama | T-002 | `php artisan tinker --execute="echo now();"` menampilkan waktu WIB, judul halaman memakai "Management" |
| T-004 | Migration `kamar` | Ardiana | T-002 | Kolom `no_kamar` string unik, `tipe` string, `harga` decimal(12,2), `status` string default `tersedia`, timestamps; `migrate:fresh` sukses |
| T-005 | Migration `penghuni` | Fadil | T-004 | `kamar_id` FK `restrictOnDelete`, `nama`, `no_hp`, `alamat_asal` nullable, `tanggal_masuk` date nullable, timestamps |
| T-006 | Migration `pembayaran` | Fauzi | T-005 | `kamar_id` FK `restrictOnDelete`, `penghuni_id` FK nullable `nullOnDelete`, `nama_pengirim`, `bukti_bayar`, `status` default `menunggu_validasi`, `periode_bulan` integer nullable, `periode_tahun` integer nullable, `nominal` decimal(12,2) nullable, `divalidasi_pada` timestamp nullable |
| T-007 | Enum `StatusKamar` dan `StatusPembayaran` di `app/Enums` | Bersama | T-004, T-006 | Enum punya label Indonesia dan ikon, dipakai cast di model |
| T-008 | Model `Kamar`, `Penghuni`, `Pembayaran` dengan atribut dan relasi | Bersama | T-007 | Gaya Laravel 13 (`#[Fillable]`, `casts()`), `Kamar::penghuniAktif()`, `Kamar::pembayaran()`, `Penghuni::pembayaranTerbaru()` memakai `latestOfMany()`, `Penghuni::pembayaran()` |
| T-009 | Seeder akun admin dan hapus route register | Bersama | T-002 | `php artisan db:seed` membuat satu admin, `php artisan route:list` tidak memuat route register |
| T-010 | Login manual: `LoginController` dengan `Auth::attempt`, throttle 5 percobaan per menit, logout, grup route `middleware('auth')` | Bersama | T-009 | Pengunjung `/dashboard` diarahkan ke `/login`, login benar masuk dashboard, logout mengakhiri sesi |
| T-011 | Halaman login Blade sesuai desain 5.2 | Bersama | T-010 | Kartu di tengah, email, kata sandi, tombol Masuk, tanpa tautan daftar, `@csrf`, label terlihat, pesan galat di bawah isian |

## 6. Fase 1: layout dan komponen

| ID | Task | Pemilik | Setelah | Selesai bila |
| --- | --- | --- | --- | --- |
| T-012 | Token desain di `resources/css/app.css` lewat `@theme` | Bersama | T-001 | Warna, radius 12/8/10/6, skala jarak 4 sampai 32, garis fokus 2px `--primary`, font Inter aktif, `npm run build` sukses |
| T-013 | `layouts/admin.blade.php` | Bersama | T-012 | Sidebar putih 220px, menu Dashboard, Kamar, Penghuni, Pembayaran, Logout, menu aktif berlatar `--accent`, konten berlatar `--bg` padding 24px, topbar judul dan tanggal Indonesia |
| T-014 | `layouts/public.blade.php` | Fauzi | T-012 | Tanpa sidebar, satu kartu maksimal 440px di tengah, latar `--bg` |
| T-015 | Komponen `stat-card`, `status-badge`, `list-row`, `button` | Bersama | T-012 | Badge selalu memuat ikon dan teks, kartu pertama teal, tombol utama kuning tinggi 40px (44px di ponsel), tombol sekunder bergaris |
| T-016 | Komponen modal Cek Bukti dengan `<dialog>` | Fauzi | T-015 | Foto besar, data pengirim, tombol Lunas dan Belum Lunas, tertutup dengan Escape dan tombol tutup |
| T-017 | Komponen `empty-state` dan perilaku memuat serta galat | Bersama | T-015 | Daftar kosong menampilkan ikon dan pesan, tombol berubah "Menyimpan..." dan nonaktif saat submit, galat tampil di bawah isian |
| T-018 | Responsif sidebar, panel, dan tabel | Bersama | T-013, T-015 | Di bawah 768px sidebar jadi menu geser, panel satu kolom, tabel jadi kartu, tidak ada gulir horizontal di 360px |
| T-019 | Audit aksesibilitas dasar | Bersama | T-018 | Kontras teks minimal 4,5:1, fokus keyboard terlihat, `cursor: pointer` pada kontrol aktif, setiap isian punya label, target sentuh 44px di ponsel, satu `h1` per halaman |

## 7. Fase 2: kamar

| ID | Task | Pemilik | Setelah | Selesai bila |
| --- | --- | --- | --- | --- |
| T-020 | `KamarController` resource dan route admin | Ardiana | T-013 | `php artisan route:list` menampilkan tujuh route kamar di grup auth |
| T-021 | Halaman daftar kamar dengan filter | Ardiana | T-020 | Kolom No. Kamar, Tipe, Harga, Status, Aksi, filter Semua, Tersedia, Terisi, jumlah sesuai data |
| T-022 | Form tambah dan ubah kamar | Ardiana | T-021 | `no_kamar` wajib dan unik (mengabaikan id sendiri saat ubah), `tipe` wajib, `harga` numerik minimal 0, pesan galat bahasa Indonesia |
| T-023 | Hapus kamar dengan aturan FR-13 | Ardiana | T-022 | Kamar berpenghuni atau berpembayaran ditolak dengan pesan jelas, kamar kosong terhapus, data terkait tidak ikut hilang |
| T-024 | Tampilan status kamar | Ardiana | T-021 | Badge Tersedia memakai ikon pintu, Terisi memakai ikon orang, sesuai warna desain.md 2.2 |

## 8. Fase 3: penghuni

| ID | Task | Pemilik | Setelah | Selesai bila |
| --- | --- | --- | --- | --- |
| T-025 | `PenghuniController` resource dan route admin | Fadil | T-020 | Route penghuni berada di grup auth, memakai route model binding `{penghuni}` |
| T-026 | Halaman daftar penghuni | Fadil | T-025 | Kolom Nama, No. HP, Kamar, Status Pembayaran, Aksi, pencarian berdasarkan nama atau nomor kamar, status diambil dari pembayaran terbaru |
| T-027 | Tambah penghuni dan ubah status kamar | Fadil | T-026 | Dibungkus `DB::transaction`, kamar harus `tersedia`, kamar jadi `terisi`, satu kamar tidak bisa punya dua penghuni aktif |
| T-028 | Ubah penghuni dan pindah kamar | Fadil | T-027 | Kamar lama kembali `tersedia`, kamar baru jadi `terisi`, riwayat pembayaran lama tetap menunjuk penghuni yang sama |
| T-029 | Hapus penghuni | Fadil | T-027 | Kamar kembali `tersedia`, `penghuni_id` pada pembayaran menjadi null, `nama_pengirim` tetap tersimpan |
| T-030 | Form penghuni | Fadil | T-027 | Nama dan No. HP wajib, pilihan kamar hanya kamar tersedia (saat ubah, kamar sekarang tetap muncul), alamat asal dan tanggal masuk opsional |

## 9. Fase 4: form publik dan pembayaran

| ID | Task | Pemilik | Setelah | Selesai bila |
| --- | --- | --- | --- | --- |
| T-031 | Route publik `/bayar` dan `PembayaranPublikController` | Fauzi | T-014 | Dapat dibuka tanpa login, `throttle:10,1`, tidak memakai layout admin |
| T-032 | Halaman `public/bayar.blade.php` sesuai desain 5.1 | Fauzi | T-031 | Logo teks, judul "Kirim Bukti Pembayaran", input nama, pilihan semua nomor kamar, area unggah dengan pratinjau, keterangan JPG/PNG maksimal 2 MB, tombol selebar kartu |
| T-033 | Validasi form publik | Fauzi | T-032 | Nama wajib maksimal 100, `kamar_id` harus ada, bukti wajib `image` mime `jpg,jpeg,png` maksimal 2048 KB, pesan galat per isian |
| T-034 | Simpan kiriman publik | Fauzi | T-033 | `DB::transaction`, file disimpan di disk `local` folder `bukti-bayar/{tahun}`, path masuk DB, status `menunggu_validasi`, `penghuni_id` diisi penghuni aktif kamar terpilih atau null bila kamar kosong, sukses menampilkan "Bukti terkirim. Status: Menunggu Validasi." |
| T-035 | Penyajian bukti hanya untuk admin | Fauzi | T-034 | Route `GET /pembayaran/{pembayaran}/bukti` di grup auth memakai `Storage::disk('local')->response()`, tanpa login menghasilkan redirect ke login, file tidak berada di `public/` |
| T-036 | Daftar pembayaran admin | Fauzi | T-035 | Kolom Tanggal Kirim, Nama, Kamar, Bukti, Status, Aksi, filter tiga status, data Menunggu Validasi di atas, urutan memakai `ORDER BY CASE` yang jalan di MySQL dan SQLite |
| T-037 | Form tambah dan ubah pembayaran admin | Fauzi | T-036 | Kamar wajib, penghuni opsional dan hanya berisi penghuni kamar terpilih, periode bulan 1-12, periode tahun 4 digit, nominal numerik minimal 0, bukti opsional saat ubah |
| T-038 | Validasi bukti dan ubah status | Fauzi | T-037 | Tombol Lunas dan Belum Lunas mengubah status dan mengisi `divalidasi_pada`, status tampil di daftar pembayaran dan daftar penghuni |
| T-039 | Hapus pembayaran | Fauzi | T-037 | Baris terhapus, file bukti ikut dihapus dari disk, konfirmasi muncul sebelum hapus |
| T-040 | Modal Cek Bukti di daftar pembayaran | Fauzi | T-016, T-038 | Tombol Cek Bukti membuka modal berisi foto dan data, tombol Lunas dan Belum Lunas langsung menyimpan, modal tertutup setelah simpan |
| T-041 | Uji manual form publik | Fauzi | T-034 | Kiriman lengkap masuk dengan status Menunggu Validasi, tanpa foto ditolak, file PDF ditolak, file 3 MB ditolak, kamar kosong tersimpan dengan `penghuni_id` null |

## 10. Fase 5: dashboard

| ID | Task | Pemilik | Setelah | Selesai bila |
| --- | --- | --- | --- | --- |
| T-042 | `DashboardController` dan tiga angka ringkasan | Bersama | T-036 | Menghitung pembayaran menunggu validasi, total penghuni, kamar tersedia dengan `count()` tanpa N+1 |
| T-043 | Tiga panel dashboard | Bersama | T-042 | Daftar Penghuni dengan status, Validasi Pembayaran (maksimal 5 terbaru) dengan tombol Cek Bukti, Kamar Tersedia dengan harga, state kosong muncul saat data belum ada |
| T-044 | Aksi dashboard | Bersama | T-043 | Tombol Tambah Penghuni menuju form penghuni, Cek Bukti membuka modal T-040, tanggal tampil dalam bahasa Indonesia |

## 11. Fase 6: pengujian

| ID | Task | Pemilik | Setelah | Selesai bila |
| --- | --- | --- | --- | --- |
| T-045 | Factory `Kamar`, `Penghuni`, `Pembayaran` dan `RefreshDatabase` | Bersama | T-008 | `php artisan test` menjalankan test contoh tanpa error migration di SQLite |
| T-046 | Test T-01 dan T-02 | Fauzi | T-045 | Kiriman lengkap tersimpan dengan status Menunggu Validasi, kiriman tanpa foto dan file tidak valid ditolak dengan pesan galat |
| T-047 | Test T-03 dan T-04 | Bersama | T-045 | Pengunjung `/dashboard` diarahkan ke `/login`, nomor kamar ganda ditolak |
| T-048 | Test T-05 dan T-06 | Fadil | T-045 | Menempatkan penghuni mengubah kamar jadi Terisi, status Lunas tampil di pembayaran dan di daftar penghuni |
| T-049 | Test nomor kamar dipakai ulang | Fadil | T-048 | Setelah penghuni dihapus kamar jadi Tersedia, penghuni baru memakai kamar yang sama, pembayaran lama tetap ada dengan `penghuni_id` null |
| T-050 | Gerbang kualitas | Bersama | T-046..T-049 | `vendor/bin/pint` tanpa perubahan tertunda, `php artisan test` semua lulus, `npm run build` sukses, `storage/logs/laravel.log` tidak memuat error baru |

## 12. Fase 7: rilis

| ID | Task | Pemilik | Setelah | Selesai bila |
| --- | --- | --- | --- | --- |
| T-051 | Arahkan `/` ke `/bayar` dan rapikan `welcome.blade.php` | Fauzi | T-032 | Membuka `/` langsung menampilkan form pembayaran, tidak ada halaman contoh Laravel |
| T-052 | README dan `.env.example` | Bersama | T-050 | README memuat cara setup, akun admin seed, tautan `/bayar`, catatan DB, dan `APP_NAME` memakai "Management" |
| T-053 | Pemeriksaan akhir | Bersama | T-051, T-052 | Cek 360px, 768px, 1280px tanpa gulir horizontal, semua menu punya tujuan nyata, logout berfungsi, tidak ada teks placeholder yang dikira data asli |

## 13. Risiko eksekusi dan pencegahannya

| Gejala | Penyebab | Pencegahan yang sudah masuk task |
| --- | --- | --- |
| `migrate` gagal koneksi | Database `kos_management` belum ada | T-001 dan T-002 sebelum task lain |
| Migration jalan di MySQL, gagal di test | Kolom khusus MySQL | Kontrak tipe kolom di bagian 3, tanpa `enum` DB |
| Login tidak bisa dipasang | Breeze belum tentu cocok Laravel 13 | Auth manual dengan `Auth::attempt` di T-010 |
| Status kamar tidak konsisten | Ubah penghuni dan kamar tidak satu transaksi | `DB::transaction` di T-027, T-028, T-034 |
| Status pembayaran penghuni salah | Mengambil pembayaran pertama atau semua | `latestOfMany()` di T-008 |
| Nomor kamar bentrok saat ubah | Aturan unik menabrak record sendiri | `Rule::unique(...)->ignore($kamar->id)` di T-022 |
| Kamar terhapus padahal ada riwayat | Hapus tanpa cek relasi | Cek relasi di T-023 dan FK `restrictOnDelete` |
| Bukti bayar bisa dibuka publik | File di `public/` | Disk privat dan route auth di T-035 |
| Modal tidak bisa ditutup | JavaScript kustom | `<dialog>` native di T-016 |
| Kelas Tailwind tidak dikenali | Token tidak terdaftar | Token lewat `@theme` di T-012, build ulang setelah ubah CSS |
| Tanggal bergeser | Zona waktu bawaan UTC | `Asia/Jakarta` di T-003 |
| Form publik gagal unggah | Batas PHP lebih kecil dari 2 MB | Server 2G, validasi 2048 KB di T-033 |
| Data tersimpan setengah | Gagal di tengah proses | Transaksi dan validasi sebelum simpan |
| Test mengubah data dev | Basis data test salah | SQLite `:memory:` dari `phpunit.xml` |

## 14. Keputusan yang masih terbuka

- Apakah kamar dengan riwayat pembayaran boleh dihapus permanen. FR-10 menyebut hapus, FR-13 melarang hapus kamar berpenghuni. Tasklist memakai larangan hapus jika ada penghuni atau pembayaran. Kalau pemilik ingin hapus permanen, tambahkan kolom `aktif` dan ganti T-023.

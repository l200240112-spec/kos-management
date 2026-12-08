# Tasklist: Modul Pembayaran dan Form Publik

Sumber: `source/tasklist.md` bagian 6, `source/SRS Sistem Manajemen Kos Berbasis Web.md` (FR-01–FR-05, FR-18–FR-21), dan `source/desain.md` (5.1, 5.6).
Target: Laravel 13.44, PHP 8.3, Tailwind CSS v4, Vite 8.

Dokumen ini khusus modul pembayaran, form publik, integrasi dashboard, dan verifikasi akhir. Modul penghuni dipisah ke `source/tasklist2.md`. Status: **belum dikerjakan**.

## 1. Aturan yang tetap berlaku

1. Antislop `during`; ikuti `source/desain.md`, jangan mengarang token, warna, ukuran, atau layout.
2. Jangan commit atau push otomatis. Satu task satu commit dengan ID, contoh `T-031 pembayaran: route form publik`.
3. Task selesai hanya jika kriteria lulus, `php artisan test` hijau, dan halaman benar-benar dibuka di browser.
4. Jangan menambah paket tanpa persetujuan.
5. Teks antarmuka bahasa Indonesia. Uang `Rp` + `number_format($nilai, 0, ',', '.')`.
6. Jangan menimpa `.env`. Database dev MySQL `kos_management`, test SQLite `:memory:`.
7. Bukti bayar tidak boleh dapat diakses tanpa login.

## 2. Status per 8 Desember 2026

Sudah ada:

- Login, dashboard, dan CRUD kamar beserta komponen `status-badge`, `list-row`, `stat-card`, `empty-state`.
- Migration dan model `Kamar`, enum `StatusKamar`.
- Relasi `Kamar::pembayaran()` masih dikomentari.
- Dashboard masih memakai catatan "menunggu modul rekan" untuk pembayaran dan penghuni.

Belum ada:

- Enum `StatusPembayaran`, migration/model/factory/controller/route/view pembayaran.
- Form publik `/bayar`.
- Integrasi dashboard dan test pembayaran.

## 3. Kontrak

### 3.1 Tabel `pembayaran`

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| `id` | bigint | primary |
| `kamar_id` | FK `kamar` | wajib, `restrictOnDelete` |
| `penghuni_id` | FK `penghuni` | opsional, `nullOnDelete` |
| `nama_pengirim` | string | wajib |
| `bukti_bayar` | string | path disk `local`, wajib |
| `status` | string | default `menunggu_validasi` |
| `nominal` | decimal(12,2) | opsional, terisi dari `kamar.harga` saat kirim |
| `periode` | string | opsional, format `Desember 2026` |
| `divalidasi_pada` | timestamp | opsional |
| `timestamps` | timestamp | — |

Index tambahan: `pembayaran.status` untuk filter dan urutan dashboard.

### 3.2 Enum `StatusPembayaran`

| Case | Nilai | Label | Latar / teks | Ikon |
| --- | --- | --- | --- | --- |
| `MenungguValidasi` | `menunggu_validasi` | Menunggu Validasi | `#FFF0C2` / `#7A5200` | jam |
| `Lunas` | `lunas` | Lunas | `#D5F5E3` / `#0A6B3D` | centang |
| `BelumLunas` | `belum_lunas` | Belum Lunas | `#FDE2E1` / `#B42318` | tanda seru |

`x-status-badge` harus menerima `StatusKamar` maupun `StatusPembayaran`. Jangan menulis if-else status di view; enum menyediakan `label()`, `icon()`, `warna()` seperti `StatusKamar`.

### 3.3 Route

| Method | URI | Nama | Middleware |
| --- | --- | --- | --- |
| GET/POST | `/bayar` | `bayar.create`, `bayar.store` | publik, POST `throttle:5,1` |
| — | `/pembayaran` | `pembayaran.*` | `auth`, resource |
| PATCH | `/pembayaran/{pembayaran}/status` | `pembayaran.status` | `auth` |
| GET | `/pembayaran/{pembayaran}/bukti` | `pembayaran.bukti` | `auth` |

### 3.4 Berkas dan validasi

- Bukti disimpan `Storage::disk('local')->store('bukti-bayar', 'local')`; nama acak dari Laravel.
- Validasi unggah: `required|image|mimes:jpg,jpeg,png|max:2048` dengan pesan Indonesia.
- Bukti hanya disajikan lewat `pembayaran.bukti` setelah login (NFR-04). Jangan taruh di disk `public` dan jangan `storage:link` untuk folder ini.
- Hapus berkas saat pembayaran dihapus atau bukti diganti.
- Form publik menampilkan **semua kamar** (SRS 9.2), bukan hanya yang terisi.
- Setelah kirim: pesan "Bukti terkirim. Status: Menunggu Validasi."

## 4. Prasyarat dari `tasklist2.md`

Task berikut harus selesai sebelum pembayaran bisa dihubungkan ke penghuni:

- **T-005** migration `penghuni`.
- **T-008a** model `Penghuni`, factory, dan relasi `Kamar::penghuniAktif()`.

`pembayaran.penghuni_id` opsional, jadi form publik tetap bisa dipakai untuk kamar tanpa penghuni.

## 5. Task pembayaran

### Data (T-006, T-007, T-008b)

- [ ] **T-006 Migration `pembayaran`.** Kolom sesuai 3.1, `penghuni_id` nullable `nullOnDelete`, `kamar_id` `restrictOnDelete`, index status. Acceptance: migrate sukses; menghapus penghuni membuat `penghuni_id` lama menjadi `null` tanpa menghapus baris pembayaran.
- [ ] **T-007 Enum `StatusPembayaran` + badge.** Tiga case, label/ikon/warna desain 2.2. Ubah `x-status-badge` agar menerima kedua enum. Acceptance: badge Lunas, Menunggu Validasi, Belum Lunas tampil dengan teks dan ikon; badge kamar tidak berubah.
- [ ] **T-008b Model `Pembayaran` dan relasi kamar.** `belongsTo` kamar/penghuni, cast enum/date/decimal, factory `PembayaranFactory`, buka kembali `Kamar::pembayaran()`. Acceptance: relasi mengembalikan tipe benar; `KamarDipakaiUlangTest` tidak error kelas.

### Form publik dan daftar admin (T-031–T-041)

Rujukan desain 5.1 dan 5.6.

- [ ] **T-031 Route dan layout form publik.** Dua route `/bayar` di luar grup auth; view memakai `layouts.public` (kartu maksimal 440px, tanpa sidebar). Acceptance: pengunjung tanpa login membuka `/bayar` 200.
- [ ] **T-032 Form publik dan validasi.** Input Nama, pilihan Nomor Kamar (semua kamar), unggah foto dengan pratinjau, keterangan JPG/PNG maks. 2 MB, tombol kuning selebar kartu. Pesan galat tepat di bawah isian. Acceptance: isian kosong dan berkas salah ditolak dengan pesan Indonesia; data lama terisi ulang setelah gagal.
- [ ] **T-033 Simpan kiriman publik.** Simpan berkas ke disk `local`, status `menunggu_validasi`, `nama_pengirim` dari input, `nominal` dari `kamar.harga`, `periode` bulan berjalan (`translatedFormat('F Y')`), `penghuni_id` dari penghuni aktif kamar bila ada. Acceptance: baris pembayaran dan berkas ada; kamar tanpa penghuni tetap bisa mengirim; bukti tidak dapat diakses lewat URL publik.
- [ ] **T-034 Rate limit dan pesan berhasil.** POST `/bayar` dibatasi 5 percobaan per menit; setelah sukses tampilkan "Bukti terkirim. Status: Menunggu Validasi." dan form bersih. Acceptance: percobaan ke-6 mendapat 429; pesan sukses muncul sekali (flash).
- [ ] **T-035 Daftar pembayaran admin.** Kolom Tanggal Kirim, Nama, Kamar, Bukti, Status, Aksi. Urutan: `menunggu_validasi` paling atas, lalu terbaru. Tautan "Lihat" ke detail. Acceptance: `/pembayaran` 200; urutan benar; tabel responsif.
- [ ] **T-036 Filter dan pencarian pembayaran.** Filter Semua, Menunggu Validasi, Lunas, Belum Lunas dengan jumlah; pencarian nama pengirim atau nomor kamar. Acceptance: filter dan pencarian bisa digabung; jumlah pada filter benar.
- [ ] **T-037 Detail dan pratinjau bukti.** Halaman detail menampilkan foto besar, data pengirim, kamar, periode, nominal, status, dan waktu validasi. Acceptance: foto tampil dari route admin; data sesuai.
- [ ] **T-038 Penyaji berkas bukti.** `GET /pembayaran/{pembayaran}/bukti` di grup auth mengembalikan berkas disk `local` (inline, `Cache-Control: private, no-store`). Acceptance: tamu diarahkan ke login; admin mendapat gambar; path asli tidak pernah muncul di HTML publik.
- [ ] **T-039 Validasi pembayaran.** Tombol Lunas dan Belum Lunas; `PATCH pembayaran.status` hanya menerima dua status itu, isi `divalidasi_pada = now()`, redirect dengan notifikasi. Acceptance: status dan waktu validasi berubah; status tampil di daftar pembayaran dan penghuni; mengubah lagi memperbarui waktu validasi.
- [ ] **T-040 CRUD pembayaran admin.** Tambah (kamar, nama pengirim, nominal, periode, berkas wajib), ubah (berkas opsional; berkas lama dihapus bila diganti), hapus (konfirmasi + hapus berkas). Status baru selalu `menunggu_validasi`. Acceptance: FR-18 terpenuhi; tidak ada berkas yatim setelah hapus/ganti; validasi Indonesia.
- [ ] **T-041 Keadaan antarmuka pembayaran.** Empty state, tombol nonaktif "Mengirim..." / "Menyimpan..." saat submit, fokus keyboard, notifikasi sukses/galat. Acceptance: semua keadaan desain 6 muncul; tidak ada tombol aktif ganda saat submit.

## 6. Integrasi dashboard (T-042–T-044)

- [ ] **T-042 Statistik nyata dan tombol utama.** Tiga kartu sesuai desain 3: Menunggu Validasi (teal), Total Penghuni, Kamar Tersedia; tombol kuning **Tambah Penghuni** ke `penghuni.create`. Hapus catatan "menunggu modul rekan". Acceptance: angka berasal dari query, bukan hardcode; angka berubah setelah kiriman publik/penghuni baru.
- [ ] **T-043 Tiga panel dashboard.** Rasio 1 : 1 : 0,9: Daftar Penghuni (pencarian + badge status), Validasi Pembayaran (lima kiriman teratas + tombol Cek Bukti), Kamar Tersedia dan daftar Penghuni Belum Lunas. Eager load relasi. Acceptance: dashboard 200 untuk admin; urutan dan isi benar; empty state per panel; layout 768–1199px dua kolom dan 1200px+ tiga kolom.
- [ ] **T-044 Modal Cek Bukti.** Modal dari panel dashboard memuat foto, nama, kamar, periode, nominal, serta tombol Lunas dan Belum Lunas; tutup dengan Esc/tombol, fokus kembali ke pemicu. Acceptance: validasi dari modal langsung memperbarui dashboard; modal bisa dipakai keyboard; tidak ada foto yang bocor ke pengguna tanpa login.

## 7. Test dan verifikasi (T-046, T-047b, T-049, T-050)

- [ ] **T-046 Test form publik.** `Storage::fake('local')`; kirim valid (berkas tersimpan, status `menunggu_validasi`, nominal/periode terisi); tanpa foto, tipe salah, dan lebih dari 2 MB ditolak; rate limit 429 setelah lima percobaan (`RateLimiter::clear` di setUp).
- [ ] **T-047b Test akses pembayaran.** Tamu diarahkan ke login untuk seluruh route pembayaran dan bukti; tamu tetap bisa membuka `/bayar`; route bukti tidak membocorkan berkas. Acceptance: NFR-04 terbukti.
- [ ] **T-049 Test pembayaran admin.** Urutan menunggu di atas; filter/pencarian; ubah status Lunas mengisi `divalidasi_pada` dan tampil di daftar penghuni; hapus pembayaran menghapus berkas; bukti hanya untuk admin.
- [ ] **T-050 Verifikasi akhir.** `php artisan test` seluruhnya hijau; buka manual `/login`, `/dashboard`, `/kamar`, `/kamar/{id}`, `/penghuni`, `/pembayaran`, `/bayar` di lebar 360px, 768px, dan 1280px; unggah berkas nyata; cek modal dan notifikasi.

Test penghuni ada di `tasklist2.md` (T-045, T-047a, T-048).

## 8. Urutan pengerjaan

1. Prasyarat dari `tasklist2.md`: T-005 → T-008a.
2. T-006 → T-007 → T-008b.
3. T-031 → T-041 (publik dulu, lalu admin).
4. T-042 → T-044.
5. T-046 → T-050.
6. Setelah T-008b, verifikasi T-023 di tasklist kamar: kamar yang punya penghuni atau pembayaran harus ditolak saat dihapus.

## 9. Risiko

- FK `penghuni_id` harus `nullOnDelete`; kalau tidak, hapus penghuni akan menghapus riwayat atau error.
- `status-badge` saat ini khusus `StatusKamar`; perluas lewat enum, jangan menambah if-else string status di view.
- Uji unggah memerlukan `Storage::fake('local')`; jangan menulis ke storage asli saat test.
- Dashboard rawan N+1; wajib eager load `kamar`, `pembayaranTerakhir`, dan relasi pembayaran.
- Jangan reset database dev untuk menjalankan migration baru; jalankan `php artisan migrate` biasa.
- Menghapus pembayaran menghapus bukti permanen; pastikan konfirmasi jelas.

## 10. Keputusan

Sudah dikonfirmasi:

1. **Periode sewa:** kolom `periode` string, format `Desember 2026`, diisi otomatis dari bulan kirim dan boleh diubah admin. Tidak memakai kolom `date`.
2. **Hapus pembayaran:** admin boleh menghapus permanen dengan konfirmasi; berkas bukti ikut dihapus dari disk `local`.
3. **Kamar dengan riwayat pembayaran:** tetap tolak hapus, sesuai `bisaDihapus()`. Tidak menambah kolom `aktif`.

Asumsi yang dipakai sampai ada koreksi:

4. **Nominal:** otomatis dari `kamar.harga` saat kirim publik; admin boleh mengubah pada form tambah/ubah manual.

## 11. Checklist manual sebelum menandai selesai

- [ ] Buka `/bayar` tanpa login di ponsel 360px; form tampil satu kartu tanpa sidebar.
- [ ] Kirim bukti dengan foto JPG asli; pesan "Bukti terkirim. Status: Menunggu Validasi." muncul dan form bersih.
- [ ] Kirim tanpa foto, tipe salah, dan berkas lebih dari 2 MB; semuanya ditolak dengan pesan di bawah isian.
- [ ] Data baru muncul paling atas di `/pembayaran` dengan status Menunggu Validasi.
- [ ] Filter dan pencarian pembayaran bekerja; tanggal, nama, kamar, bukti, dan status benar.
- [ ] Buka bukti dari daftar dan dashboard; tamu tidak bisa membuka route bukti.
- [ ] Validasi Lunas/Belum Lunas mengisi waktu validasi dan mengubah badge di pembayaran serta penghuni.
- [ ] Dashboard menampilkan tiga angka nyata, tiga panel, dan modal Cek Bukti yang bisa dipakai keyboard.
- [ ] Hapus pembayaran menghapus berkas; tidak ada berkas yatim.
- [ ] `php artisan test` hijau tanpa test yang dilewati.

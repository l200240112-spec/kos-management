# Tasklist: Modul Penghuni

Sumber: `source/tasklist.md` bagian 6, `source/SRS Sistem Manajemen Kos Berbasis Web.md` (FR-14–FR-17), dan `source/desain.md` (5.5).
Target: Laravel 13.44, PHP 8.3, Tailwind CSS v4, Vite 8.

Dokumen ini khusus modul penghuni. Modul pembayaran, form publik, integrasi dashboard, dan test akhir dipisah ke `source/tasklist3.md`. Status: **belum dikerjakan**.

## 1. Aturan yang tetap berlaku

1. Antislop `during`; ikuti `source/desain.md`, jangan mengarang token, warna, ukuran, atau layout.
2. Jangan commit atau push otomatis. Satu task satu commit dengan ID, contoh `T-025 penghuni: daftar dan pencarian`.
3. Task selesai hanya jika kriteria lulus, `php artisan test` hijau, dan halaman benar-benar dibuka di browser.
4. Jangan menambah paket tanpa persetujuan.
5. Teks antarmuka bahasa Indonesia. Uang `Rp` + `number_format($nilai, 0, ',', '.')`.
6. Jangan menimpa `.env`. Database dev MySQL `kos_management`, test SQLite `:memory:`.
7. Jangan mengubah modul kamar kecuali membuka relasi yang sudah disiapkan.

## 2. Status per 8 Desember 2026

Sudah ada:

- Login, dashboard, dan CRUD kamar beserta komponen `status-badge`, `list-row`, `stat-card`, `empty-state`.
- Migration dan model `Kamar`, enum `StatusKamar`.
- Relasi `Kamar::penghuniAktif()` masih dikomentari.
- `KamarDipakaiUlangTest` sudah ditulis tetapi gagal: tabel `penghuni` belum ada, dan test belum memakai `RefreshDatabase`.

Belum ada:

- Migration, model, factory, controller, route, dan view penghuni.
- Status pembayaran di daftar penghuni (bergantung pada modul pembayaran).

## 3. Kontrak

### 3.1 Tabel `penghuni`

| Kolom | Tipe | Aturan |
| --- | --- | --- |
| `id` | bigint | primary |
| `kamar_id` | FK `kamar` | wajib, **unik**, `restrictOnDelete` |
| `nama` | string | wajib |
| `no_hp` | string | wajib, maksimal 20 |
| `alamat_asal` | string | opsional |
| `tanggal_masuk` | date | opsional |
| `timestamps` | timestamp | — |

`kamar_id` unik menegakkan satu kamar satu penghuni. Nomor kamar boleh dipakai ulang setelah penghuni lama dihapus.

### 3.2 Route

| Method | URI | Nama | Middleware |
| --- | --- | --- | --- |
| — | `/penghuni` | `penghuni.*` | `auth`, resource |

### 3.3 Status pembayaran

- Sumbernya pembayaran terakhir milik penghuni (`pembayaranTerakhir`, `latestOfMany`).
- Belum ada pembayaran berarti **Belum Lunas**.
- Badge memakai `x-status-badge` yang menerima `StatusPembayaran` (dibuat di `tasklist3.md` T-007).
- Nama pengirim pada pembayaran tetap ada saat penghuni dihapus (`nullOnDelete`), sesuai `KamarDipakaiUlangTest`.

## 4. Prasyarat dari `tasklist3.md`

Task berikut harus selesai sebelum T-025–T-030 bisa menampilkan status pembayaran:

- **T-006** migration `pembayaran`.
- **T-007** enum `StatusPembayaran` dan badge dua enum.
- **T-008b** model `Pembayaran`, factory, dan relasi `Kamar::pembayaran()`.

Jangan menduplikasi task tersebut di dokumen ini.

## 5. Task

### Data (T-005, T-008a)

- [ ] **T-005 Migration `penghuni`.** Kolom sesuai 3.1, `kamar_id` unik. Acceptance: `php artisan migrate` sukses di MySQL; insert kamar_id ganda ditolak.
- [ ] **T-008a Model `Penghuni` dan relasi kamar.** `belongsTo Kamar`, `hasMany Pembayaran`, `pembayaranTerakhir` = `latestOfMany('id')`, aksesori `statusPembayaran` = status terakhir atau `BelumLunas`; factory `PenghuniFactory`; buka kembali `Kamar::penghuniAktif()`. Acceptance: `KamarDipakaiUlangTest` bisa dijalankan tanpa error kelas; relasi mengembalikan tipe benar.

### Halaman (T-025–T-030)

Rujukan desain 5.5: tabel Nama, No. HP, Kamar, Status Pembayaran, Aksi; pencarian nama atau kamar.

- [ ] **T-025 Daftar penghuni.** `PenghuniController@index`: pencarian `nama`, `no_hp`, atau nomor kamar; eager load `kamar` dan `pembayaranTerakhir`; urut nama. Tampilkan status pembayaran lewat badge, tombol tambah, empty state. Acceptance: `/penghuni` 200; pencarian bekerja; data kosong menampilkan empty state; tabel menjadi kartu di bawah 768px.
- [ ] **T-026 Tambah penghuni.** Form nama, no. HP, alamat asal (opsional), tanggal masuk (opsional), pilihan kamar **tersedia**. `store`: transaksi, cek kamar masih tersedia, simpan, ubah kamar menjadi `terisi`. Pesan validasi Indonesia. Acceptance: kamar berubah Terisi; kamar terisi tidak muncul di pilihan; kamar_id ganda ditolak dengan pesan, bukan error 500; data tidak tersimpan sebagian bila gagal.
- [ ] **T-027 Ubah penghuni dan pindah kamar.** Form memuat kamar saat ini plus kamar tersedia lain. `update`: transaksi; jika kamar berubah, kamar lama kembali `tersedia` dan kamar baru `terisi`; jika tetap, status tidak berubah. Acceptance: pindah kamar benar; tidak bisa memilih kamar yang sudah dihuni; validasi tetap Indonesia.
- [ ] **T-028 Hapus penghuni.** Konfirmasi; transaksi; kamar kembali `tersedia`; hapus penghuni; riwayat pembayaran tetap ada dengan `penghuni_id` null (sesuai `KamarDipakaiUlangTest`). Acceptance: kamar bisa ditempati penghuni baru; jumlah pembayaran tidak berubah; bukti lama tetap bisa dibuka admin.
- [ ] **T-029 Detail penghuni.** Data diri, kamar, dan riwayat pembayaran (tanggal, periode, nominal, status, tautan bukti). Acceptance: `/penghuni/{id}` 200; penghuni tanpa pembayaran menampilkan empty state.
- [ ] **T-030 Status pembayaran di daftar dan detail.** Pakai aksesori `statusPembayaran`; belum ada pembayaran berarti Belum Lunas. Setelah admin menetapkan Lunas, daftar penghuni ikut berubah tanpa cache. Acceptance: skenario SRS T-06 lulus.

## 6. Test (T-045, T-047a, T-048)

- [ ] **T-045 Perbaiki `KamarDipakaiUlangTest`.** Tambahkan `RefreshDatabase`; pastikan factory `Penghuni` dan `Pembayaran` tersedia (T-008a + T-008b). Acceptance: test lulus, termasuk `pembayaran->penghuni_id` menjadi null dan kamar kembali Terisi setelah penghuni baru.
- [ ] **T-047a Test akses penghuni.** Tamu diarahkan ke login untuk seluruh route `penghuni.*`; admin mendapat 200. Acceptance: semua route resource terlindungi.
- [ ] **T-048 Test penghuni dan transisi kamar.** Tambah penghuni → kamar Terisi; kamar terisi tidak bisa dipakai penghuni kedua; pindah kamar menukar status; hapus → kamar Tersedia dan pembayaran tetap; validasi pesan Indonesia.

## 7. Urutan pengerjaan

1. T-005 → T-008a.
2. Selesaikan prasyarat `tasklist3.md`: T-006 → T-007 → T-008b.
3. T-045 supaya baseline hijau.
4. T-025 → T-030.
5. T-047a → T-048.
6. Lanjut ke integrasi dashboard dan verifikasi akhir di `tasklist3.md` (T-042–T-044, T-050).

## 8. Risiko

- `KamarDipakaiUlangTest` gagal bukan hanya karena model hilang, tetapi juga karena tidak memakai `RefreshDatabase` (error `no such table: users`). Perbaiki di T-045.
- FK `pembayaran.penghuni_id` harus `nullOnDelete` (dibuat di T-006); kalau tidak, hapus penghuni akan menghapus riwayat atau error.
- `kamar_id` unik bisa memunculkan error 500 jika validasi tidak menangkap kamar yang sudah dihuni. Tangani di FormRequest/controller.
- `status-badge` saat ini khusus `StatusKamar`; perluas lewat enum, jangan menambah if-else string status di view.
- Dashboard rawan N+1 saat memuat daftar penghuni; eager load `kamar` dan `pembayaranTerakhir`.
- Menghapus penghuni bersifat permanen (data diri hilang) sementara nama pengirim di pembayaran tetap tersimpan.

## 9. Keputusan

1. **Data diri penghuni:** hapus permanen saat penghuni keluar, sesuai `KamarDipakaiUlangTest`; nama pengirim di pembayaran tetap tersimpan.
2. **Satu kamar satu penghuni:** ditegakkan lewat `kamar_id` unik dan validasi kamar tersedia.
3. **Status tanpa pembayaran:** Belum Lunas.
4. **Kamar yang masih dihuni:** tidak boleh dihapus; `bisaDihapus()` aktif setelah relasi dibuka.

## 10. Checklist manual sebelum menandai selesai

- [ ] Login admin, buka `/penghuni`; tabel dan pencarian bekerja.
- [ ] Tambah penghuni ke kamar tersedia; kamar menjadi Terisi di `/kamar`.
- [ ] Coba tambah penghuni kedua di kamar yang sama; ditolak dengan pesan jelas, bukan error 500.
- [ ] Pindah penghuni ke kamar lain; kamar lama Tersedia, kamar baru Terisi.
- [ ] Hapus penghuni; kamar kembali Tersedia; pembayaran lama tetap ada dan bukti masih bisa dibuka admin.
- [ ] Status pembayaran tampil Belum Lunas saat belum ada pembayaran, lalu ikut berubah setelah admin memvalidasi pembayaran.
- [ ] Halaman detail penghuni menampilkan data diri dan riwayat pembayaran.
- [ ] Tabel menjadi kartu di 360px dan sidebar berfungsi.

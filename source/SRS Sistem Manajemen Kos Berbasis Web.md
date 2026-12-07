# Software Requirements Specification (SRS): Sistem Manajemen Kos Berbasis Web (Laravel)

Fauzi Radya Destian (L200240127) · Mohammad Ardiana Muchlisin (L200240112) · Muh. Fadil Rizkiawan (L200240144)

Teknik Informatika, Fakultas Komunikasi dan Informatika, Universitas Muhammadiyah Surakarta, 2025/2026 · Dec 4, 2026

## 1. Pendahuluan

### 1.1 Tujuan Dokumen

Dokumen ini menetapkan kebutuhan perangkat lunak Sistem Manajemen Kos Berbasis Web sebagai acuan pengembangan dan pengujian. Pembacanya adalah tim pengembang, dosen, dan pemilik kos.

### 1.2 Ruang Lingkup

Sistem membantu pemilik kos mengelola data kamar, penghuni, dan pembayaran sewa secara terpusat. Penghuni mengirim bukti pembayaran lewat form publik yang tautannya ditaruh di deskripsi grup WhatsApp kos. Data masuk otomatis tampil di dashboard admin, lalu pemilik memvalidasi dan menentukan status pembayarannya.

Tujuan sistem:

- Menggantikan pencatatan manual (buku atau chat WhatsApp) dengan sistem yang rapi.
- Mempermudah penghuni mengirim bukti pembayaran tanpa login.
- Mempermudah pemilik memantau ketersediaan kamar dan status pembayaran penghuni.

### 1.3 Definisi dan Istilah

| Istilah | Arti |
| --- | --- |
| Admin | Pemilik kos, satu-satunya pengguna yang login |
| Penghuni | Penyewa kamar, mengirim bukti bayar tanpa login |
| Form publik | Halaman pembayaran yang dapat dibuka siapa saja lewat tautan |
| CRUD | Create, Read, Update, Delete |
| Menunggu Validasi | Status awal pembayaran yang belum diperiksa admin |
| Lunas / Belum Lunas | Status pembayaran yang ditetapkan admin |

### 1.4 Referensi

- Dokumen konsep Sistem Management Kos Berbasis Web (Laravel), 2025/2026.
- [Repositori GitHub proyek](https://github.com/l200240112-spec/kos-management).
- Berkas desain.md sebagai panduan antarmuka.

## 2. Deskripsi Umum

### 2.1 Perspektif Produk

Aplikasi web mandiri berbasis Laravel dengan dua area: form pembayaran publik dan dashboard admin. WhatsApp hanya menjadi tempat menaruh tautan form; tidak ada integrasi API.

### 2.2 Karakteristik Pengguna

| Pengguna | Akses | Aktivitas |
| --- | --- | --- |
| Admin (pemilik kos) | Login | Mengelola kamar, penghuni, dan pembayaran; memvalidasi bukti bayar |
| Penghuni | Tanpa login | Mengisi nama, memilih nomor kamar, mengunggah foto bukti bayar |

### 2.3 Lingkungan Operasi

- Server: PHP, framework Laravel, dan database relasional (usulan: MySQL).
- Klien: browser modern di ponsel dan komputer.
- Autentikasi: Laravel Breeze atau Laravel UI.

### 2.4 Batasan

- Login hanya untuk pemilik kos.
- Penghuni tidak memiliki akun.
- Pembayaran dibuktikan dengan unggahan foto dan divalidasi manual oleh pemilik.
- Payment gateway dan notifikasi otomatis tidak termasuk dalam konsep.

## 3. Kebutuhan Fungsional

Sistem memiliki lima kelompok fungsi: form publik, login admin, kamar, penghuni, dan pembayaran. Rincian validasi di bawah adalah usulan turunan dari fitur pada dokumen konsep.

### 3.1 Form Pembayaran Publik

| ID | Kebutuhan |
| --- | --- |
| FR-01 | Form dapat dibuka tanpa login melalui tautan publik |
| FR-02 | Form berisi input nama, pilihan nomor kamar, dan unggah foto bukti pembayaran |
| FR-03 | Semua isian wajib; foto berformat JPG atau PNG, maksimal 2 MB |
| FR-04 | Data yang valid langsung masuk ke modul pembayaran dengan status Menunggu Validasi |
| FR-05 | Sistem menampilkan pesan berhasil, atau pesan kesalahan pada isian yang tidak valid |

### 3.2 Login Admin

| ID | Kebutuhan |
| --- | --- |
| FR-06 | Pemilik kos masuk dengan email dan kata sandi |
| FR-07 | Halaman dashboard hanya dapat diakses setelah login |
| FR-08 | Admin dapat logout; pendaftaran akun publik dinonaktifkan |

### 3.3 Dashboard dan Modul Kamar

| ID | Kebutuhan |
| --- | --- |
| FR-09 | Dashboard menampilkan ringkasan kamar, penghuni, dan pembayaran |
| FR-10 | Admin dapat menambah, melihat, mengubah, dan menghapus kamar |
| FR-11 | Data kamar: nomor kamar, tipe atau kategori, harga, dan status |
| FR-12 | Daftar kamar menunjukkan status Tersedia atau Terisi |
| FR-13 | Nomor kamar tidak boleh ganda; kamar yang masih dihuni tidak dapat dihapus |

### 3.4 Modul Penghuni

| ID | Kebutuhan |
| --- | --- |
| FR-14 | Admin dapat menambah, melihat, mengubah, dan menghapus data diri penghuni (nama, nomor HP, dan lainnya) |
| FR-15 | Setiap penghuni dihubungkan ke kamar yang ditempati |
| FR-16 | Status kamar menjadi Terisi saat ditempati dan Tersedia saat dikosongkan |
| FR-17 | Daftar penghuni menampilkan kamar dan status pembayaran |

### 3.5 Modul Pembayaran

| ID | Kebutuhan |
| --- | --- |
| FR-18 | Admin dapat menambah, melihat, mengubah, dan menghapus data pembayaran |
| FR-19 | Pembayaran dari form publik otomatis tampil di dashboard admin |
| FR-20 | Admin dapat membuka foto bukti pembayaran |
| FR-21 | Admin memvalidasi bukti dan mengubah status menjadi Lunas atau Belum Lunas |

## 4. Use Case dan Alur Sistem

| ID | Use case | Aktor | Prasyarat | Hasil |
| --- | --- | --- | --- | --- |
| UC-01 | Kirim bukti pembayaran | Penghuni | Punya tautan form | Pembayaran tersimpan, Menunggu Validasi |
| UC-02 | Login | Admin | Akun admin tersedia | Masuk ke dashboard |
| UC-03 | Kelola kamar | Admin | Sudah login | Data kamar diperbarui |
| UC-04 | Kelola penghuni | Admin | Sudah login, kamar terdaftar | Penghuni terhubung ke kamar |
| UC-05 | Kelola dan validasi pembayaran | Admin | Sudah login | Status Lunas atau Belum Lunas |

&#91;embedded content: alur pembayaran · 6 langkah\]

Penghuni hanya terlibat sampai pengiriman form; pemeriksaan dan penetapan status dilakukan pemilik. Jika isian tidak valid, form menampilkan pesan kesalahan dan data tidak disimpan.

## 5. Kebutuhan Data

Data inti terdiri dari empat tabel: users, kamar, penghuni, dan pembayaran. Struktur ini adalah usulan rancangan.

| Tabel | Kolom | Keterangan |
| --- | --- | --- |
| users | id, name, email (unik), password, timestamps | Akun admin |
| kamar | id, no\_kamar (unik), tipe, harga, status (tersedia, terisi), timestamps | Data kamar |
| penghuni | id, kamar\_id (FK), nama, no\_hp, alamat\_asal (opsional), tanggal\_masuk (opsional), timestamps | Data diri penghuni |
| pembayaran | id, kamar\_id (FK), penghuni\_id (FK, opsional), nama\_pengirim, bukti\_bayar (path berkas), status (menunggu\_validasi, lunas, belum\_lunas), divalidasi\_pada (opsional), timestamps | Kiriman bukti bayar |

Relasi:

- Satu kamar memiliki nol atau satu penghuni aktif (asumsi).
- Satu kamar memiliki banyak pembayaran.
- Satu penghuni memiliki banyak pembayaran; penghuni\_id diisi dari penghuni kamar yang dipilih.

Status pembayaran penghuni diambil dari pembayaran terbarunya. Jika belum ada pembayaran, statusnya Belum Lunas (usulan).

## 6. Kebutuhan Antarmuka

### 6.1 Antarmuka Pengguna

| Halaman | Rute (usulan) | Isi utama |
| --- | --- | --- |
| Form pembayaran publik | /bayar | Nama, nomor kamar, unggah foto, tombol kirim |
| Login admin | /login | Email, kata sandi |
| Dashboard | /dashboard | Ringkasan, pembayaran menunggu validasi, daftar kamar |
| Kamar | /kamar | Tabel kamar, status, form tambah dan ubah |
| Penghuni | /penghuni | Tabel penghuni, kamar, status pembayaran |
| Pembayaran | /pembayaran | Daftar kiriman, pratinjau bukti, ubah status |

Tata letak admin memakai sidebar kiri, kartu ringkasan, dan panel daftar. Aturan visual lengkap ada di desain.md.

### 6.2 Antarmuka Perangkat Lunak

- Laravel menangani routing, migration, model, controller, dan view.
- Database relasional diakses melalui Eloquent ORM.
- Foto bukti disimpan di penyimpanan berkas Laravel; database menyimpan path-nya.

### 6.3 Antarmuka Komunikasi

Pengguna mengakses sistem melalui HTTPS. Tautan form dibagikan manual di deskripsi grup WhatsApp.

## 7. Kebutuhan Non-Fungsional

Target berikut adalah usulan agar kualitas sistem dapat diuji.

| ID | Aspek | Kebutuhan |
| --- | --- | --- |
| NFR-01 | Keamanan | Kata sandi disimpan dalam bentuk hash; halaman admin dilindungi middleware auth |
| NFR-02 | Keamanan | Semua form memakai proteksi CSRF dan validasi di sisi server |
| NFR-03 | Keamanan | Form publik dan login dibatasi jumlah percobaannya (rate limit) |
| NFR-04 | Privasi | Foto bukti bayar hanya dapat dilihat admin; form publik tidak menampilkan data penghuni |
| NFR-05 | Kinerja | Halaman termuat kurang dari 3 detik pada koneksi normal |
| NFR-06 | Kemudahan pakai | Form publik nyaman dipakai di ponsel dengan lebar layar mulai 360 px |
| NFR-07 | Keandalan | Data yang gagal divalidasi tidak tersimpan sebagian |
| NFR-08 | Kompatibilitas | Berjalan di versi terbaru Chrome, Firefox, Edge, dan Safari |
| NFR-09 | Pemeliharaan | Struktur mengikuti pola MVC Laravel dan dikelola dengan Git |

## 8. Pembagian Tugas Tim

| Anggota | Modul CRUD | Tanggung jawab | Kebutuhan terkait |
| --- | --- | --- | --- |
| Mohammad Ardiana Muchlisin | Kamar | Migration, model, controller, dan view CRUD kamar (no. kamar, tipe/kategori, harga, status). Daftar kamar tersedia/tidak tersedia. | FR-10 sampai FR-13 |
| Muh. Fadil Rizkiawan | Penghuni | CRUD data diri penghuni (nama, no. HP, dll.), relasi ke kamar, dan tampilan status pembayaran. | FR-14 sampai FR-17 |
| Fauzi Radya Destian | Pembayaran | CRUD pembayaran, validasi bukti, ubah status, dan form pembayaran publik beserta upload foto. | FR-01 sampai FR-05, FR-18 sampai FR-21 |

Tugas bersama: login admin (Laravel Breeze atau UI), layout dashboard, desain database/relasi, dan testing (FR-06 sampai FR-09).

## 9. Pengujian dan Hal yang Perlu Dikonfirmasi

### 9.1 Kriteria Penerimaan

| ID | Skenario | Hasil yang diharapkan |
| --- | --- | --- |
| T-01 | Penghuni mengirim form lengkap tanpa login | Data tampil di dashboard dengan status Menunggu Validasi |
| T-02 | Form dikirim tanpa foto atau dengan berkas tidak valid | Ditolak dengan pesan kesalahan |
| T-03 | Pengunjung membuka /dashboard tanpa login | Diarahkan ke halaman login |
| T-04 | Admin menambah kamar dengan nomor yang sudah ada | Ditolak |
| T-05 | Admin menempatkan penghuni di kamar tersedia | Status kamar menjadi Terisi |
| T-06 | Admin mengubah status pembayaran menjadi Lunas | Status tampil Lunas pada pembayaran dan penghuni |

### 9.2 Asumsi dan Pertanyaan Terbuka

Usulan teknis pada dokumen ini (batas berkas, rute, struktur tabel, target kinerja) perlu disetujui tim.

Apakah satu kamar hanya boleh ditempati satu penghuni?

jawaban: satu kamar ditempati satu penghuni

Apakah periode sewa (bulan) dan nominal perlu dicatat admin pada data pembayaran?

jawaban: ya

Apakah pilihan kamar di form publik hanya menampilkan kamar yang terisi?

jawaban: tidak

Penulisan judul di sampul memakai "Management", di isi "Manajemen". Mana yang dipakai?

jawaban: management

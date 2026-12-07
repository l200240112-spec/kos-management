# desain.md: Sistem Manajemen Kos Berbasis Web (Laravel)

Panduan antarmuka berdasarkan referensi dashboard "bitepoint". Yang diadaptasi adalah gaya visual dan tata letaknya. Fitur tetap mengikuti konsep sistem kos. Logo, nama, dan foto dari referensi tidak dipakai.

## 1. Prinsip Desain

- **Bersih dan lapang:** latar abu hangat, konten dalam kartu putih.
- **Satu warna utama, satu aksen:** teal untuk identitas dan data penting, kuning untuk aksi dan menu aktif.
- **Terbaca sekilas:** angka besar, label status berwarna, daftar ringkas.
- **Bahasa Indonesia** di seluruh antarmuka.

## 2. Token Desain

Nilai warna diperkirakan secara visual dari gambar referensi.

### 2.1 Warna

| Token | Nilai | Pemakaian |
| --- | --- | --- |
| `--primary` | `#0B6664` | Kartu sorotan, avatar kamar, tautan |
| `--accent` | `#FFCB45` | Tombol utama, menu aktif |
| `--bg` | `#F2F1ED` | Latar area konten |
| `--surface` | `#FFFFFF` | Sidebar, kartu, panel |
| `--text` | `#141414` | Teks utama |
| `--muted` | `#6B6F72` | Teks sekunder |
| `--border` | `#E8E8E5` | Garis pemisah |
| `--danger` | `#B42318` | Pesan kesalahan, tombol hapus |

### 2.2 Label Status

| Status | Latar | Teks | Ikon |
| --- | --- | --- | --- |
| Lunas | `#D5F5E3` | `#0A6B3D` | centang |
| Menunggu Validasi | `#FFF0C2` | `#7A5200` | jam |
| Belum Lunas | `#FDE2E1` | `#B42318` | tanda seru |
| Tersedia (kamar) | `#E0F0EF` | `#0B6664` | pintu terbuka |
| Terisi (kamar) | `#E3E9FB` | `#2F4396` | orang |

Status selalu ditampilkan dengan teks, tidak hanya warna.

### 2.3 Tipografi

Font: `Inter`, cadangan `system-ui, sans-serif`.

| Elemen | Ukuran / tebal |
| --- | --- |
| Angka statistik | 32px / 500 |
| Judul halaman | 20px / 700 |
| Judul panel | 16px / 700 |
| Isi dan tombol | 14px / 400 dan 600 |
| Keterangan | 12px / 400 |

### 2.4 Bentuk dan Jarak

- Skala jarak: 4, 8, 12, 16, 24, 32px.
- Radius: kartu 12px, tombol dan input 8px, avatar 10px, label 6px.
- Bayangan tipis atau tanpa bayangan: `0 1px 2px rgba(0,0,0,.04)`.
- Ikon bergaya garis (usulan: Lucide), 18–20px.

## 3. Tata Letak Admin

```
+-----------+------------------------------------------------------------+
| LOGO KOS  | Judul sapaan                               Hari, tanggal   |
|           | [Menunggu Validasi] [Total Penghuni] [Kamar Tersedia] [+ Tambah Penghuni]
| Dashboard |                                                            |
| Kamar     | +------------------+ +------------------+ +--------------+ |
| Penghuni  | | Daftar Penghuni  | | Validasi         | | Kamar        | |
| Pembayaran| | [Cari...]        | | Pembayaran       | | Tersedia     | |
|           | | [A1] Nama  status| | [A2] Nama [Cek]  | | A3  Rp...    | |
|           | | [A2] Nama  status| | [B1] Nama [Cek]  | +--------------+ |
| Admin     | |                  | |                  | | Belum Lunas  | |
| Logout    | +------------------+ +------------------+ +--------------+ |
+-----------+------------------------------------------------------------+
```

- Sidebar putih, lebar 220px. Menu aktif berlatar `--accent`.
- Area konten berlatar `--bg`, padding 24px.
- Baris atas: tiga kartu statistik dan satu tombol utama.
- Bawah: dua panel daftar dan satu kolom samping (rasio 1 : 1 : 0,9).

### Pemetaan dari Referensi

| Elemen referensi | Padanan di sistem kos |
| --- | --- |
| New Orders (kartu teal) | Menunggu Validasi |
| Total Orders | Total Penghuni |
| Waiting List | Kamar Tersedia |
| Create New Order | Tambah Penghuni |
| Order List | Daftar Penghuni dan status pembayaran |
| Payment, tombol Pay Now | Validasi Pembayaran, tombol Cek Bukti |
| Popular Dishes | Daftar Kamar Tersedia |
| Out of Stock | Penghuni Belum Lunas |
| Menu sidebar | Dashboard, Kamar, Penghuni, Pembayaran |

## 4. Komponen

| Komponen | Spesifikasi |
| --- | --- |
| Kartu statistik | Label, angka besar, keterangan kecil, ikon dalam kotak 32px di kanan atas. Kartu pertama berlatar teal, teks putih |
| Baris daftar | Avatar kotak 40px berisi nomor kamar, nama, keterangan, label atau tombol di kanan |
| Tombol utama | Latar kuning, teks gelap 600, tinggi 40px (44px di ponsel) |
| Tombol sekunder | Latar putih, garis `--border` |
| Tombol hapus | Teks `--danger`, selalu dengan dialog konfirmasi |
| Input cari | Latar `--bg`, ikon kaca pembesar di kanan |
| Tabel | Header teks `--muted` 12px, baris 56px, garis pemisah tipis |
| Modal bukti bayar | Foto besar, data pengirim, tombol Lunas dan Belum Lunas |
| Notifikasi | Pesan singkat setelah simpan, ubah, atau hapus |

## 5. Desain Halaman

### 5.1 Form Pembayaran Publik (`/bayar`)

Dirancang untuk ponsel karena tautan dibuka dari WhatsApp. Tanpa sidebar. Satu kartu di tengah, lebar maksimal 440px.

1. Logo dan judul "Kirim Bukti Pembayaran".
2. Input **Nama**.
3. Pilihan **Nomor Kamar**.
4. Area unggah **Foto Bukti Pembayaran** dengan pratinjau. Keterangan: JPG/PNG, maksimal 2 MB.
5. Tombol kuning selebar kartu: **Kirim Bukti**.
6. Setelah berhasil: "Bukti terkirim. Status: Menunggu Validasi."

Pesan kesalahan muncul tepat di bawah isian terkait.

### 5.2 Login Admin

Kartu di tengah berisi logo, email, kata sandi, dan tombol **Masuk**. Tidak ada tautan daftar.

### 5.3 Dashboard

Mengikuti tata letak bagian 3. Tombol **Cek Bukti** membuka modal validasi.

### 5.4 Kamar

Tabel: No. Kamar, Tipe, Harga, Status, Aksi. Filter: Semua, Tersedia, Terisi. Tombol **Tambah Kamar**.

### 5.5 Penghuni

Tabel: Nama, No. HP, Kamar, Status Pembayaran, Aksi. Pencarian berdasarkan nama atau kamar.

### 5.6 Pembayaran

Tabel: Tanggal Kirim, Nama, Kamar, Bukti, Status, Aksi. Filter berdasarkan tiga status pembayaran. Data Menunggu Validasi tampil paling atas.

## 6. Keadaan Antarmuka

| Keadaan | Tampilan |
| --- | --- |
| Data kosong | Ikon, pesan singkat, dan tombol tambah bila relevan |
| Memuat | Tombol nonaktif dengan teks "Mengirim..." atau "Menyimpan..." |
| Kesalahan | Garis input dan pesan berwarna `--danger` |
| Fokus keyboard | Garis luar 2px `--primary` |

## 7. Responsif

| Lebar layar | Penyesuaian |
| --- | --- |
| 1200px ke atas | Tata letak penuh tiga kolom |
| 768–1199px | Sidebar ikon, panel dua kolom |
| Di bawah 768px | Sidebar menjadi menu geser, semua panel satu kolom, tabel menjadi kartu |

## 8. Implementasi di Laravel

```css
:root {
  --primary: #0B6664;
  --accent: #FFCB45;
  --bg: #F2F1ED;
  --surface: #FFFFFF;
  --text: #141414;
  --muted: #6B6F72;
  --border: #E8E8E5;
  --danger: #B42318;
}
```

Struktur Blade yang disarankan:

```
resources/views/
  layouts/        admin.blade.php, public.blade.php
  components/     stat-card, status-badge, list-row, button, modal
  public/         bayar.blade.php
  dashboard.blade.php
  kamar/          index, create, edit
  penghuni/       index, create, edit
  pembayaran/     index, create, edit, show
```

Jika memakai Laravel Breeze (Tailwind CSS), daftarkan token warna di konfigurasi tema Tailwind.

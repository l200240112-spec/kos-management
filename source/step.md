# Langkah Sinkronisasi Setelah Perbaikan Di-push ke `main`

Ditujukan untuk anggota di branch `fauzi` dan `fadil`.

1. `git fetch origin`
2. `git switch fauzi` (atau `fadil`)
3. `git merge origin/main`
4. Jika ada konflik pada migration duplikat (`2026_12_08_120000_create_penghuni_table.php`, `2026_12_08_120100_create_pembayaran_table.php`):
   - hapus kedua file duplikat tersebut;
   - pertahankan `2026_12_08_000001_create_penghuni_table.php` dan `2026_12_08_000002_create_pembayaran_table.php` versi `origin/main`;
   - ambil versi `origin/main` untuk `DashboardTest`, `PembayaranTest`, `PenghuniDanTransisiKamarTest`, `SrsAcceptanceTest`;
   - `git add -A`, lalu `git commit` (atau `git merge --continue`).
5. `php artisan test` — target 61 test hijau.
6. Database lokal: jalankan `php artisan migrate:fresh --seed` hanya jika data `kamar`/`penghuni`/`pembayaran` masih kosong; jika sudah ada data, jangan pakai `fresh`.
7. Push branch masing-masing bila perlu (`git push origin fauzi` / `git push origin fadil`).

Jika langkah 3 selesai tanpa konflik, langkah 4 dilewati.

## Anggota di `main`

```powershell
git switch main
git pull --ff-only origin main
```

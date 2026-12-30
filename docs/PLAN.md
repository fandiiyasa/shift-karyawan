# Rencana Pengembangan — Web Penyusun Jadwal Shift

Stack: Laravel 13, Blade, Livewire, Tailwind CSS, MySQL, barryvdh/laravel-dompdf.

## Tahap 1 — Setup, Auth, Data Karyawan
- [x] Install Laravel 13 + Livewire + dompdf
- [x] Migrasi semua tabel: users, employees, periods, requests, leaves, entries, gc_dates, settings
- [x] Model + relasi
- [x] Seeder: 1 SM, 5 karyawan, 7 kasir
- [x] Login SM (tanpa registrasi publik)
- [x] CRUD karyawan (NIK unik, nama, kelompok, gender, urutan, aktif)

## Tahap 2 — Periode, Request, Cuti
- [x] CRUD periode (bulan, tahun, status draf/final; unik bulan+tahun)
- [x] Input request per orang (off/m/c), maks 3 per periode, satu tanggal satu request, sisa kuota tampil
- [x] Input cuti (tidak mengurangi kuota) dan tanggal GC

## Tahap 3 — Generator & Validasi
- [x] ScheduleGenerator: cuti → request → 4 OFF (jarak ~7 hari, skip GC) → ngosek/aturan perempuan → m/c seimbang → task GC
- [x] ScheduleValidator: 4 OFF, no OFF on GC, ngosek sebelum OFF, perempuan m sebelum OFF
- [x] Generate ulang minta konfirmasi (menimpa ubahan manual)
- [x] Cuti & request tidak tertimpa

## Tahap 4 — Editor, Rekap, Publish
- [x] Grid editor per kelompok (Store Manager/Karyawan/Kasir)
- [x] Klik sel: ubah m/c/off/cuti + task ngosek/GC/limbah
- [x] Toggle tanggal GC
- [x] RecapService: M, C, OFF, CUTI, HK (HK = M+C, cuti terpisah) realtime
- [x] Peringatan pelanggaran dari validator
- [x] Finalkan / jadikan draft

## Tahap 5 — Ekspor PDF
- [x] A3 landscape, satu halaman
- [x] Judul "BULAN : <NAMA BULAN> <TAHUN>"
- [x] Kolom NO, NAMA, NIK, tanggal + nama hari, KETERANGAN MASUK
- [x] Pengelompokan baris per kelompok
- [x] Warna: off/cuti #d0421b, ngosek #ffff00, GC #92d050, REQ #00b0f0, limbah #bfbfbf; request libur = bg merah teks biru
- [x] Legenda + catatan ngosek di kiri bawah
- [x] Tabel HTML biasa (tanpa flexbox/grid)

## Tahap 6 — Testing
- [x] Akses tanpa login ditolak
- [x] Request ke-4 ditolak (uji livewire component)
- [x] Cuti dan request tidak tertimpa generate
- [x] 4 OFF per orang pada kasus normal
- [x] Rekap cocok dengan isi sel
- [x] PDF berhasil dibuat
- [x] Februari 28 hari & bulan 31 hari
- [x] Tidak ada OFF di tanggal GC
- [x] Ngosek sebelum libur (perempuan = m)
- [x] README dengan cara instalasi & menjalankan

## Catatan teknis
- Test memakai SQLite in-memory (phpunit.xml); migrasi ALTER ENUM di-skip untuk SQLite.
- Sorting kelompok memakai scope `Employee::ordered()` (CASE WHEN) agar kompatibel SQLite & MySQL.

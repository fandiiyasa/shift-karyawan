# Sistem Penjadwalan Shift Karyawan Toko

Web aplikasi untuk Store Manager menyusun jadwal shift bulanan karyawan, kasir, dan store manager.

## Stack Teknologi

- Laravel 13 (PHP 8.3+)
- Livewire 4
- Tailwind CSS
- MySQL
- DomPDF

## Fitur

- Login Store Manager
- CRUD Data Karyawan (Store Manager, Karyawan, Kasir)
- Periode Jadwal Bulanan
- Input Request (maks 3 per karyawan: libur/pagi/siang)
- Input Cuti
- Generate Jadwal Otomatis
- Editor Grid Jadwal (edit manual)
- Validasi Aturan Jadwal
- Rekap Real-time (M, C, OFF, CUTI, HK)
- Ekspor PDF A3 Landscape

## Instalasi

### 1. Install Dependencies

```bash
composer install
npm install && npm run build
```

### 2. Setup Database

**Edit file `.env`** dan ubah konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shift_karyawan
DB_USERNAME=root
DB_PASSWORD=
```

**Tambahkan kredensial Store Manager** di akhir file `.env`:

```env
SM_EMAIL=admin@toko.com
SM_PASSWORD=password123
```

### 3. Generate Key & Migrate

```bash
php artisan key:generate
php artisan config:clear
php artisan migrate
```

### 4. Seed Data

```bash
php artisan db:seed
```

Ini akan membuat:
- 1 User Store Manager (admin@toko.com / password123)
- 1 Store Manager: Budi Santoso
- 5 Karyawan: Siti Aminah, Andi Wijaya, Dewi Lestari, Rina Kartika, Joko Prasetyo
- 7 Kasir: Maya Putri, Rizky Pratama, Lina Marlina, Fajar Nugroho, Ayu Wulandari, Dimas Saputra, Nurul Hidayah

### 5. Jalankan Server

```bash
php artisan serve
```

Buka browser: http://localhost:8000

## Login

- Email: `admin@toko.com`
- Password: `password123`

## Cara Pakai

1. **Data Karyawan**: Pastikan data karyawan sudah benar (kelola di menu Data Karyawan)
2. **Buat Periode**: Pilih bulan & tahun di menu Periode Jadwal
3. **Input Request**: Klik "Kelola Request" di editor jadwal
   - Tambah request (maks 3 per orang)
   - Tambah cuti (tidak kurangi kuota)
4. **Tandai GC**: Klik "Set GC" di header kolom tanggal yang perlu Grand Cleaning
5. **Generate**: Klik tombol "Generate Jadwal"
6. **Edit Manual**: Klik sel untuk ubah shift atau task
7. **Finalkan**: Klik "Finalkan" jika sudah OK
8. **Download PDF**: Klik "Download PDF" untuk ekspor

## Aturan Jadwal

- Tiap karyawan: 4 OFF per bulan (jarak ~7 hari)
- Request libur termasuk dalam 4 OFF
- Hari sebelum OFF: diberi penanda ngosek
- Karyawan perempuan sebelum OFF: shift pagi (m)
- Tanggal GC: semua masuk (tidak ada OFF)
- M = shift pagi, C = shift siang, HK = M + C

## Format PDF

- Kertas A3 landscape
- Warna:
  - OFF/CUTI: merah (#d0421b)
  - Ngosek: kuning (#ffff00)
  - GC: hijau (#92d050)
  - REQ: biru (#00b0f0)
  - Limbah: abu-abu (#bfbfbf)
- Request libur: sel merah dengan teks biru

## Testing

```bash
php artisan test
```

## Troubleshooting

### Error "No such table: employees"

Pastikan .env menggunakan MySQL, bukan SQLite:
```bash
php artisan config:clear
php artisan migrate:fresh --seed
```

### PDF Tidak Muncul

Pastikan PHP extension `gd` atau `imagick` aktif.

### Generate Jadwal Lambat

Normal untuk 13 karyawan x 30 hari. Seharusnya < 10 detik.

## Lisensi

Proprietary - Fandi Priya Saputra © 2026

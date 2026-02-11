# SARPRAS - Sistem Manajemen Sarana Prasarana Sekolah

Aplikasi web untuk manajemen peminjaman dan pengaduan sarana prasarana sekolah berbasis Laravel.

## 🚀 Fitur Utama

### Tier 1 (Fitur Wajib)
- ✅ **Autentikasi** - Login/Logout dengan role-based access
- ✅ **Manajemen User** - CRUD user dengan 3 role (Admin, Petugas, Pengguna)
- ✅ **Manajemen Kategori & Sarpras** - CRUD data master sarpras
- ✅ **Peminjaman** - Ajukan, setujui/tolak, cetak bukti dengan QR
- ✅ **Pengembalian** - Proses pengembalian dengan pencatatan kondisi alat
- ✅ **Pengaduan** - Lapor kerusakan dengan status tracking
- ✅ **Laporan Asset Health** - Analisis kondisi aset dan trend kerusakan

## 👥 Role & Hak Akses

| Fitur | Admin | Petugas | Pengguna |
|-------|:-----:|:-------:|:--------:|
| CRUD User | ✓ | - | - |
| CRUD Kategori & Sarpras | ✓ | - | - |
| Lihat Sarpras | ✓ | ✓ | ✓ |
| Ajukan Peminjaman | ✓ | ✓ | ✓ |
| Setujui/Tolak Peminjaman | ✓ | ✓ | - |
| Proses Pengembalian | ✓ | ✓ | - |
| Kelola Pengaduan | ✓ | ✓ | Buat saja |
| Lihat Laporan | ✓ | - | - |

## 🔧 Instalasi

### Persyaratan
- PHP 8.1+
- MySQL 8.0+
- Composer
- Laragon (recommended)

### Langkah Instalasi

```bash
# 1. Clone/Copy project ke folder Laragon
# Folder: C:\laragon\www\sarpas-schol

# 2. Install dependencies
composer install

# 3. Copy file environment
cp .env.example .env

# 4. Generate key
php artisan key:generate

# 5. Buat database MySQL
# Nama database: sarpas_schol

# 6. Jalankan migrasi & seeder
php artisan migrate:fresh --seed

# 7. Buat storage link
php artisan storage:link

# 8. Jalankan server
php artisan serve
```

## 🔑 Akun Demo

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | password123 |
| Petugas | petugas | password123 |
| Guru | guru1 | password123 |
| Siswa | siswa1 | password123 |

## 📁 Struktur Folder

```
sarpas-schol/
├── app/
│   ├── Http/
│   │   ├── Controllers/     # Controller untuk setiap fitur
│   │   └── Middleware/      # Role middleware
│   └── Models/              # Eloquent models
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/             # Sample data seeder
├── public/
│   └── css/app.css          # Custom CSS modern
├── resources/
│   └── views/               # Blade templates
│       ├── layouts/         # Layout utama
│       ├── auth/            # Login page
│       ├── dashboard/       # Dashboard
│       ├── users/           # CRUD User
│       ├── kategori/        # CRUD Kategori
│       ├── sarpras/         # CRUD Sarpras
│       ├── peminjaman/      # Peminjaman
│       ├── pengembalian/    # Pengembalian
│       ├── pengaduan/       # Pengaduan
│       └── laporan/         # Laporan
└── routes/web.php           # Route definitions
```

## 📊 Database Schema

- `users` - Data pengguna dengan role
- `kategori_sarpras` - Kategori sarpras
- `sarpras` - Data sarpras/alat
- `peminjaman` - Transaksi peminjaman
- `pengembalian` - Transaksi pengembalian dengan kondisi
- `pengaduan` - Laporan pengaduan
- `catatan_pengaduan` - Catatan tindak lanjut
- `activity_log` - Log aktivitas

## 🎨 Teknologi

- **Backend**: Laravel 10
- **Frontend**: Blade Templates + Vanilla CSS
- **Database**: MySQL 8
- **Icons**: Lucide Icons
- **Charts**: Chart.js

## 📝 Lisensi

Dibuat untuk Ujian Praktik SMK - Konsentrasi Keahlian RPL

---
© 2026 SMK - Sistem Manajemen SARPRAS

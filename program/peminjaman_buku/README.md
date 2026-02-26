# 📚 Sistem Manajemen Perpustakaan Sekolah

**PinjaM Buku** - Sistem informasi manajemen perpustakaan berbasis web untuk sekolah dengan support multi-role (Admin, Petugas, Siswa).

## ✨ Fitur Utama

### 🔐 Autentikasi & Multi-Role
- Login dengan email dan password
- 3 role: Admin, Petugas, Siswa
- Role-based dashboard yang berbeda
- Session management

### 📖 Manajemen Buku
- CRUD buku dengan cover image
- Kategori buku yang terorganisir
- ISBN unique tracking
- Lokasi rak untuk manajemen fisik
- Search dan filter buku

### 🏷️ Kategori Buku
- Manajemen kategori
- Deskripsi untuk setiap kategori
- Tracking jumlah buku per kategori

### 🔄 Transaksi Peminjaman
- Catat peminjaman buku
- Track status peminjaman (Dipinjam, Dikembalikan, Hilang)
- Hitung durasi peminjaman
- Sistem denda otomatis
- Riwayat peminjaman siswa

### 👨‍🎓 Fitur Siswa
- Browse katalog buku dengan grid view
- Search dan filter buku
- Pinjam buku langsung dari katalog
- Lihat riwayat peminjaman pribadi

### 📊 Dashboard
- **Admin**: Total siswa, petugas, buku, peminjaman
- **Petugas**: Peminjaman aktif, peminjaman bulanan, stok buku
- **Siswa**: Total buku dipinjam, riwayat peminjaman

## 🛠️ Tech Stack

- **Backend**: Laravel 11
- **Frontend**: Blade templating + Bootstrap 5.3
- **Database**: MySQL
- **Styling**: Custom CSS dengan Merah Putih theme
- **Icons**: FontAwesome 6.4

## 📋 Requirements

- PHP 8.1+
- Composer
- MySQL 8.0+
- Node.js (optional, untuk Vite)

## 🚀 Instalasi & Setup

### 1. Setup Environment
```bash
cd pinjambuku
cp .env.example .env
php artisan key:generate
```

### 2. Konfigurasi Database
Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pinjambuku
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Install Dependencies & Setup Database
```bash
composer install
php artisan migrate:fresh --seed
```

### 4. Jalankan Development Server
```bash
php artisan serve
```

Akses aplikasi di `http://localhost:8000`

## 👥 Demo Credentials

| Role | Email | Password | Kelas |
|------|-------|----------|-------|
| Admin | admin@pinjambuku.com | admin123 | - |
| Petugas | petugas@pinjambuku.com | petugas123 | - |
| Siswa | siswa@pinjambuku.com | siswa123 | 6A |

## 📁 Project Structure

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

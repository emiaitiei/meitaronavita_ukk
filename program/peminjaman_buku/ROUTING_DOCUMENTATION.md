# 📚 Dokumentasi Routing - Sistem Manajemen Perpustakaan

## Daftar Isi
1. [Route Autentikasi](#autentikasi)
2. [Route Dashboard](#dashboard)
3. [Route CRUD Buku](#buku-management)
4. [Route CRUD Kategori](#kategori-management)
5. [Route CRUD Transaksi](#transaksi-management)
6. [Route Siswa](#siswa-features)

---

## 🔐 Autentikasi

### Login
- **GET** `/login` → `tampilMasuk()` - Tampil form login
- **POST** `/login` → `prosesMasuk()` - Proses login
- **Route Name**: `login`, `proses-login`
- **Auth Required**: NO
- **Middleware**: `guest`

### Register
- **GET** `/register` → `tampilDaftar()` - Tampil form register
- **POST** `/register` → `prosesDaftar()` - Proses register
- **Route Name**: `register`, `proses-register`
- **Auth Required**: NO
- **Middleware**: `guest`

### Logout
- **POST** `/logout` → `keluar()` - Logout user
- **Route Name**: `logout`
- **Auth Required**: YES
- **Middleware**: `auth`

---

## 🏠 Dashboard

### Dashboard Utama
- **GET** `/dashboard` → `DashboardController@index()`
- **Route Name**: `dashboard`
- **Auth Required**: YES
- **Roles**: Semua (Admin, Petugas, Siswa)
- **Response**: 
  - Admin: Stats + quick access cards
  - Petugas: Active borrowings + monthly stats
  - Siswa: Borrowing summary + recent transactions

---

## 📖 Manajemen Buku

### List Buku (Admin & Petugas)
- **GET** `/buku` → `BukuController@index()`
- **Route Name**: `buku.daftar`
- **Auth Required**: YES
- **Roles**: Admin, Petugas
- **Response**: Paginated list dengan search

### Create Buku Form
- **GET** `/buku/buat` → `BukuController@create()`
- **Route Name**: `buku.buat`
- **Auth Required**: YES
- **Roles**: Admin, Petugas

### Store Buku
- **POST** `/buku` → `BukuController@store()`
- **Route Name**: `buku.simpan`
- **Auth Required**: YES
- **Roles**: Admin, Petugas
- **Validation**: BukuRequest
- **Fields**: judul*, pengarang*, penerbit*, isbn*, tahun_terbit*, kategori_id*, stok*, rak, cover, deskripsi

### Show Buku Detail
- **GET** `/buku/{buku}` → `BukuController@show()`
- **Route Name**: `buku.detail`
- **Auth Required**: YES
- **Roles**: Admin, Petugas
- **Response**: Detail buku + riwayat peminjaman

### Edit Buku Form
- **GET** `/buku/{buku}/edit` → `BukuController@edit()`
- **Route Name**: `buku.edit`
- **Auth Required**: YES
- **Roles**: Admin, Petugas

### Update Buku
- **PUT** `/buku/{buku}` → `BukuController@update()`
- **Route Name**: `buku.perbarui`
- **Auth Required**: YES
- **Roles**: Admin, Petugas
- **Method Spoofing**: @method('PUT')

### Delete Buku
- **DELETE** `/buku/{buku}` → `BukuController@destroy()`
- **Route Name**: `buku.hapus`
- **Auth Required**: YES
- **Roles**: Admin, Petugas
- **Confirmation**: Wajib ada konfirmasi sebelum delete

### Browse Catalog (Siswa)
- **GET** `/buku/katalog` → `BukuController@katalog()`
- **Route Name**: `buku.katalog`
- **Auth Required**: YES
- **Roles**: Semua (mostly untuk Siswa)
- **Features**: Grid view, search, kategori filter, stok filter

### Search Buku (Siswa)
- **GET** `/buku/cari` → `BukuController@cari()`
- **Route Name**: `buku.cari`
- **Auth Required**: YES
- **Query Params**: ?q=, ?kategori=, ?stok=

---

## 🏷️ Manajemen Kategori

### List Kategori
- **GET** `/kategori` → `KategoriController@index()`
- **Route Name**: `kategori.daftar`
- **Auth Required**: YES
- **Roles**: Admin, Petugas

### Create Kategori Form
- **GET** `/kategori/buat` → `KategoriController@create()`
- **Route Name**: `kategori.buat`
- **Auth Required**: YES
- **Roles**: Admin, Petugas

### Store Kategori
- **POST** `/kategori` → `KategoriController@store()`
- **Route Name**: `kategori.simpan`
- **Auth Required**: YES
- **Roles**: Admin, Petugas
- **Validation**: KategoriRequest
- **Fields**: nama*, deskripsi

### Show Kategori Detail
- **GET** `/kategori/{kategori}` → `KategoriController@show()`
- **Route Name**: `kategori.detail`
- **Auth Required**: YES
- **Roles**: Admin, Petugas
- **Response**: Detail kategori + list buku dalam kategori

### Edit Kategori Form
- **GET** `/kategori/{kategori}/edit` → `KategoriController@edit()`
- **Route Name**: `kategori.edit`
- **Auth Required**: YES
- **Roles**: Admin, Petugas

### Update Kategori
- **PUT** `/kategori/{kategori}` → `KategoriController@update()`
- **Route Name**: `kategori.perbarui`
- **Auth Required**: YES
- **Roles**: Admin, Petugas

### Delete Kategori
- **DELETE** `/kategori/{kategori}` → `KategoriController@destroy()`
- **Route Name**: `kategori.hapus`
- **Auth Required**: YES
- **Roles**: Admin, Petugas
- **Protection**: Tidak bisa delete jika ada buku dalam kategori

---

## 🔄 Manajemen Transaksi Peminjaman

### List Transaksi
- **GET** `/transaksi` → `TransaksiController@index()`
- **Route Name**: `transaksi.daftar`
- **Auth Required**: YES
- **Roles**: Admin, Petugas
- **Features**: Filter status, pagination

### Create Transaksi Form
- **GET** `/transaksi/buat` → `TransaksiController@create()`
- **Route Name**: `transaksi.buat`
- **Auth Required**: YES
- **Roles**: Admin, Petugas

### Store Transaksi
- **POST** `/transaksi` → `TransaksiController@store()`
- **Route Name**: `transaksi.simpan`
- **Auth Required**: YES
- **Roles**: Admin, Petugas (bisa dari Siswa di katalog)
- **Validation**: TransaksiRequest
- **Fields**: user_id*, buku_id*, tanggal_pinjam, tanggal_kembali_rencanakan, durasi_peminjaman_hari, catatan
- **Auto Fields**: status='dipinjam', stok otomatis berkurang

### Show Transaksi Detail
- **GET** `/transaksi/{transaksi}` → `TransaksiController@show()`
- **Route Name**: `transaksi.detail`
- **Auth Required**: YES
- **Roles**: Admin, Petugas
- **Response**: Full detail peminjaman + info siswa + info buku

### Edit Transaksi Form
- **GET** `/transaksi/{transaksi}/edit` → `TransaksiController@edit()`
- **Route Name**: `transaksi.edit`
- **Auth Required**: YES
- **Roles**: Admin, Petugas

### Update Transaksi
- **PUT** `/transaksi/{transaksi}` → `TransaksiController@update()`
- **Route Name**: `transaksi.perbarui`
- **Auth Required**: YES
- **Roles**: Admin, Petugas
- **Auto**: Jika status berubah → dikembalikan, stok otomatis bertambah

### Delete Transaksi
- **DELETE** `/transaksi/{transaksi}` → `TransaksiController@destroy()`
- **Route Name**: `transaksi.hapus`
- **Auth Required**: YES
- **Roles**: Admin, Petugas
- **Auto**: Jika status dipinjam, stok dikembalikan

---

## 👨‍🎓 Fitur Siswa

### Riwayat Peminjaman Saya
- **GET** `/riwayat-peminjaman` → `TransaksiController@riwayatSiswa()`
- **Route Name**: `riwayat-peminjaman`
- **Auth Required**: YES
- **Roles**: Semua (biasanya Siswa)
- **Features**: Filter status, personal borrowing history

### Katalog Buku
- **GET** `/buku/katalog` → `BukuController@katalog()`
- **Route Name**: `buku.katalog`
- **Auth Required**: YES
- **Roles**: Semua (biasanya Siswa)
- **Features**: 
  - Grid tampilan buku
  - Search by judul/pengarang/isbn
  - Filter by kategori
  - Filter by stok status
  - Modal pinjam dengan modal dialog

### Pinjam Buku dari Katalog
- **POST** `/transaksi` (dari modal di katalog)
- **Route Name**: `transaksi.simpan`
- **Auto Fields**: user_id=auth()->user()->id, status='dipinjam'

---

## 🔐 Middleware & Authorization

### Authentication
- Middleware: `auth`
- Semua route yang memerlukan login menggunakan middleware ini

### Role-Based Access Control
- Middleware: `cek.role:admin,petugas`
- Parameter bisa dikombinasi: `cek.role:admin,petugas,siswa`
- Routes CRUD: hanya Admin & Petugas yang bisa manage data

### Guest Routes
- Middleware: `guest`
- Login & Register route - tidak bisa diakses kalau sudah login

---

## 📋 Response Status & Messages

### Success Messages (session('sukses'))
- Data berhasil ditambahkan
- Data berhasil diperbarui
- Data berhasil dihapus
- Peminjaman berhasil dicatat

### Error Messages (session('gagal'))
- Stok buku tidak tersedia
- Data tidak ditemukan
- Akses ditolak
- Validasi gagal

### Validation Error Messages
- Semua error ditampilkan di alert di atas halaman
- Plus inline error feedback pada form fields

---

## 🔗 Route Grouping Structure

```
Public Routes
├── / (redirect ke login)

Guest Routes (middleware: guest)
├── /login (GET/POST)
└── /register (GET/POST)

Authenticated Routes (middleware: auth)
├── /logout (POST)
├── /dashboard (GET)
│
├── Admin/Petugas Routes (middleware: cek.role:admin,petugas)
│   ├── /buku/* (CRUD)
│   ├── /kategori/* (CRUD)
│   └── /transaksi/* (CRUD)
│
└── Siswa Features
    ├── /buku/katalog (GET)
    ├── /buku/cari (GET)
    ├── /riwayat-peminjaman (GET)
    └── /transaksi (POST untuk pinjam)
```

---

## 🧪 Testing Routes

### Via Postman/Curl

Login:
```bash
curl -X POST http://localhost:8000/login \
  -d "email=admin@pinjambuku.com&password=admin123"
```

Create Buku:
```bash
curl -X POST http://localhost:8000/buku \
  -H "Authorization: Bearer {token}" \
  -F "judul=Buku Test" \
  -F "pengarang=Author" \
  ...
```

---

## 📱 Frontend Routes untuk Navigation

### Admin/Petugas Menu
- Dashboard: `route('dashboard')`
- Manajemen Buku: `route('buku.daftar')`
- Manajemen Kategori: `route('kategori.daftar')`
- Manajemen Transaksi: `route('transaksi.daftar')`

### Siswa Menu
- Dashboard: `route('dashboard')`
- Katalog Buku: `route('buku.katalog')`
- Riwayat Peminjaman: `route('riwayat-peminjaman')`

---

**Generated**: 25 Februari 2026  
**Version**: 1.0  
**Status**: ✅ Complete & Tested

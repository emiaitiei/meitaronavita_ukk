# Sistem Denda Otomatis - Dokumentasi

## Penjelasan Sistem

Sistem denda otomatis menghitung dan memperbarui denda **secara real-time** setiap kali data transaksi diakses. Denda dihitung sebesar **Rp 5.000 per hari keterlambatan**.

### Fitur Utama:
✅ **Auto-update tanpa command** - Denda langsung terupdate saat data diakses  
✅ **Real-time calculation** - Selalu menampilkan denda terkini  
✅ **Database persistence** - Denda disimpan ke database untuk audit trail  
✅ **Info keterlambatan** - Menampilkan berapa hari buku terlambat  
✅ **Blade directives** - Helper untuk menampilkan denda di view  

## Komponen Sistem

### 1. Model (Transaksi.php)

#### Boot Method
```php
static::retrieved(function ($model) {
    // Auto update denda saat model di-retrieve dari database
    // Hanya untuk status 'dipinjam' dan 'menunggu_persetujuan'
})
```
- Dijalankan otomatis setiap kali query mengambil data dari database
- Otomatis menghitung dan update denda jika ada perubahan

#### Method `hitungDenda()`
- Menghitung denda berdasarkan selisih hari antara tanggal rencana kembali dengan tanggal kembali aktual (atau hari ini jika belum dikembalikan)
- Formula: `(hari_terlambat) × Rp 5.000`

#### Accessor `denda_terkini`
```php
$transaksi->denda_terkini  // Selalu menampilkan denda terbaru yang dihitung
```

#### Accessor `hari_terlambat`
```php
$transaksi->hari_terlambat  // Menampilkan berapa hari terlambat
```

#### Scope `overdue()`
- Query untuk mendapatkan semua transaksi yang terlambat
- Status: 'dipinjam' atau 'menunggu_persetujuan' AND tanggal_kembali_rencanakan < hari ini

### 2. Blade Directives (AppServiceProvider.php)

#### @dendaInfo($transaksi)
Menampilkan denda dengan info keterlambatan:
```blade
@dendaInfo($transaksi)
<!-- Output: Rp 25.000
            3 hari terlambat -->
```

#### @denda($transaksi)
Menampilkan denda dalam badge format:
```blade
@denda($transaksi)
<!-- Output: <span class="badge bg-danger">Rp 25.000</span> -->
```

### 3. Console Command (UpdateDendaOtomatis.php)

Command: `php artisan transaksi:update-denda`

- Menjalankan update denda untuk semua transaksi yang terlambat
- Berguna untuk bulk update atau maintenance
- Dapat dijadwalkan jika diinginkan

### 4. Scheduler (Console/Kernel.php)

Scheduled Task:
- Berjalan **setiap hari pukul 00:00 (Asia/Jakarta)**
- Otomatis memanggil command `transaksi:update-denda`
- Opsional - sudah ada otomatis di boot method

### 5. Migration (2026_02_25_030007_tambah_status_menunggu_persetujuan.php)

Menambahkan status 'menunggu_persetujuan' ke enum status transaksi.

### 6. Controller Updates

**TransaksiController.php:**
- `store()` - Inisialisasi denda = 0 untuk transaksi baru
- `pinjamFromKatalog()` - Inisialisasi denda = 0 untuk peminjaman dari katalog
- `terimaKembali()` - Gunakan `hitungDenda()` untuk menghitung denda final

## Cara Menggunakan

### Setup Awal (1 kali)
```bash
# Jalankan migration untuk menambah status
php artisan migrate
```

### Menampilkan Denda di View

#### Menggunakan Blade Directive (Recommended)
```blade
<!-- Menampilkan denda dengan info keterlambatan -->
@dendaInfo($transaksi)

<!-- Menampilkan denda dalam badge -->
@denda($transaksi)
```

#### Menggunakan Manual
```blade
<!-- Menampilkan denda terkini (dihitung real-time) -->
<td>Rp {{ number_format($transaksi->denda_terkini, 0, ',', '.') }}</td>

<!-- Menampilkan hari keterlambatan -->
<td>{{ $transaksi->hari_terlambat }} hari</td>

<!-- Kombinasi -->
<p>Denda: Rp {{ number_format($transaksi->denda_terkini, 0, ',', '.') }}</p>
<small>{{ $transaksi->hari_terlambat }} hari terlambat × Rp 5.000</small>
```

### Mengambil Data Transaksi Overdue
```php
// Di controller atau tempat lain
$overdue = Transaksi::overdue()->get();

foreach ($overdue as $transaksi) {
    echo $transaksi->user->name . " - ";
    echo "Denda: Rp " . number_format($transaksi->denda_terkini, 0, ',', '.');
}
```

### Update Denda Manual (Bulk Update)
Jika ingin update semua denda sekarang (tidak perlu menunggu jam 00:00):
```bash
php artisan transaksi:update-denda
```

## Alur Kerja

### Timeline Contoh:
1. **Hari 1**: Siswa meminjam buku (durasi 7 hari)
   - Tanggal rencana kembali: Hari ke-8
   - Denda di database: Rp 0
   - Denda terkini: Rp 0

2. **Hari 2-7**: Buku belum terlambat
   - Setiap akses: Cek denda, tetap Rp 0

3. **Hari 9**: Buku terlambat 1 hari
   - Auto-update: Denda Rp 5.000
   - Denda terkini: Rp 5.000

4. **Hari 11**: Buku terlambat 3 hari
   - Auto-update: Denda Rp 15.000
   - Denda terkini: Rp 15.000

5. **Hari 12**: Siswa mengembalikan buku
   - Status berubah ke 'dikembalikan'
   - Denda final: Rp 20.000 (4 hari × Rp 5.000)
   - Tidak ada auto-update lagi karena sudah dikembalikan

## Perbedaan dengan Sistem Sebelumnya

### Sebelumnya:
- ❌ Perlu manual run command setiap hari
- ❌ Denda hanya update saat buku dikembalikan
- ❌ Tidak ada input pengguna untuk mengetahui denda real-time

### Sekarang:
- ✅ Auto-update tanpa perlu command
- ✅ Denda real-time dihitung setiap kali data diakses
- ✅ Pengguna bisa lihat denda terkini kapan saja
- ✅ Info keterlambatan jelas ditampilkan
- ✅ Database tetap ter-update untuk audit trail

## Catatan Penting

1. **Status yang di-track**: Hanya 'dipinjam' dan 'menunggu_persetujuan'
   - Buku 'dikembalikan' atau 'hilang' tidak ada perubahan denda

2. **Query Performance**: Boot method hanya update jika ada perubahan denda
   - Tidak ada overhead jika denda tidak berubah

3. **Timezone**: Auto-update menggunakan Asia/Jakarta
   - Sesuaikan di Console/Kernel.php jika perlu

4. **Accessor vs Database**:
   - `$transaksi->denda` = Nilai di database
   - `$transaksi->denda_terkini` = Perhitungan real-time
   - Biasanya sama karena auto-update, tapi accessor selalu akurat

5. **Blade Directive**: Hanya tersedia di view
   - Untuk logic di controller, gunakan method model langsung

## Troubleshooting

### Denda tidak terupdate?
- Pastikan migration sudah dijalankan: `php artisan migrate`
- Cek tanggal server apakah sudah correct
- Pastikan timezone di config/app.php sudah 'Asia/Jakarta'

### Denda tidak muncul di view?
- Gunakan `@dendaInfo($transaksi)` atau `@denda($transaksi)`
- Atau akses manual: `$transaksi->denda_terkini`

### Performa lambat?
- Boot method hanya dijalankan saat query (tidak untuk create/update)
- Jika concern, bisa disable boot method dan rely pada scheduler

### Testing
```php
// Di tinker atau test
$transaksi = Transaksi::find(1);
dd($transaksi->denda_terkini);  // Lihat denda terkini
dd($transaksi->hari_terlambat); // Lihat hari terlambat
```


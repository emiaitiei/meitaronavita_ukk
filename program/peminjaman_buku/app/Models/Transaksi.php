<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaksi extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'transaksi';

    protected $fillable = [
        'user_id',
        'buku_id',
        'tanggal_pinjam',
        'tanggal_kembali_rencanakan',
        'tanggal_kembali_aktual',
        'status',
        'denda',
        'catatan',
        'durasi_peminjaman_hari',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali_rencanakan' => 'date',
        'tanggal_kembali_aktual' => 'date',
    ];

    /**
     * Boot method - Auto update denda setiap kali model diambil dari database
     */
    public static function boot()
    {
        parent::boot();

        // Ketika model di-retrieve, auto update denda jika terlambat
        static::retrieved(function ($model) {
            // Hanya jalankan auto-update jika status masih dipinjam atau menunggu persetujuan
            if (in_array($model->status, ['dipinjam', 'menunggu_persetujuan'])) {
                $dendaBaru = $model->hitungDenda();
                
                // Update database tanpa memicu event lagi menggunakan query builder
                if ($model->denda != $dendaBaru) {
                    \Illuminate\Support\Facades\DB::table('transaksi')
                        ->where('id', $model->id)
                        ->update(['denda' => $dendaBaru, 'updated_at' => now()]);
                    
                    // Update nilai di model instance agar konsisten
                    $model->denda = $dendaBaru;
                }
            }
        });
    }

    /**
     * Accessor untuk menampilkan denda terkini
     * Menghitung denda otomatis berdasarkan hari keterlambatan
     */
    public function getDendaTerkiniAttribute()
    {
        return $this->hitungDenda();
    }

    /**
     * Accessor untuk menampilkan hari keterlambatan
     */
    public function getHariTerlambatAttribute()
    {
        // Jika sudah dikembalikan, gunakan tanggal kembali aktual
        if ($this->status === 'dikembalikan' && $this->tanggal_kembali_aktual) {
            $tanggalReferensi = $this->tanggal_kembali_aktual;
        } else {
            // Jika masih dipinjam atau menunggu persetujuan, gunakan hari ini
            $tanggalReferensi = now();
        }

        // Hitung selisih hari
        if ($tanggalReferensi > $this->tanggal_kembali_rencanakan) {
            return $tanggalReferensi->diffInDays($this->tanggal_kembali_rencanakan);
        }

        return 0;
    }

    /**
     * Relasi Many to One dengan User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi Many to One dengan Buku
     */
    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    /**
     * Hitung denda otomatis berdasarkan hari keterlambatan
     * Rp 5000 per hari
     */
    public function hitungDenda()
    {
        // Jika sudah dikembalikan, gunakan tanggal kembali aktual
        if ($this->status === 'dikembalikan' && $this->tanggal_kembali_aktual) {
            $tanggalReferensi = $this->tanggal_kembali_aktual;
        } else {
            // Jika masih dipinjam atau menunggu persetujuan, gunakan hari ini
            $tanggalReferensi = now()->toDateString();
        }

        // Jika tanggal kembali aktual/hari ini lebih lambat dari tanggal rencana
        if ($tanggalReferensi > $this->tanggal_kembali_rencanakan) {
            $hariTerlambat = \Carbon\Carbon::parse($tanggalReferensi)->diffInDays($this->tanggal_kembali_rencanakan);
            return $hariTerlambat * 5000; // Rp 5000 per hari
        }

        return 0;
    }

    /**
     * Update denda otomatis untuk buku yang overdue
     */
    public function updateDendaOtomatis()
    {
        // Hanya update denda untuk buku yang belum dikembalikan
        if (in_array($this->status, ['dipinjam', 'menunggu_persetujuan'])) {
            $dendaBaru = $this->hitungDenda();
            
            // Hanya update jika ada perubahan denda
            if ($this->denda != $dendaBaru) {
                $this->denda = $dendaBaru;
                $this->saveQuietly();
            }
        }
        
        return $this;
    }

    /**
     * Scope untuk query buku yang terlambat
     */
    public function scopeOverdue($query)
    {
        return $query->whereIn('status', ['dipinjam', 'menunggu_persetujuan'])
                     ->where('tanggal_kembali_rencanakan', '<', now()->toDateString());
    }

    /**
     * Scope untuk query hanya deleted items
     */
    public function scopeOnlyTrashed($query)
    {
        return $query->whereNotNull('deleted_at');
    }
}

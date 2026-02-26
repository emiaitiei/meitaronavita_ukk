<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class LogAktivitas extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'log_aktivitas';

    protected $fillable = [
        'user_id',
        'aksi',
        'table_name',
        'record_id',
        'deskripsi',
        'ip_address',
        'user_agent',
    ];

    /**
     * Relasi Many to One dengan User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Create log activity
     */
    public static function catat($aksi, $tableName, $recordId = null, $deskripsi = null)
    {
        return self::create([
            'user_id' => Auth::id(),
            'aksi' => $aksi,
            'table_name' => $tableName,
            'record_id' => $recordId,
            'deskripsi' => $deskripsi,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Scope untuk query hanya deleted items
     */
    public function scopeOnlyTrashed($query)
    {
        return $query->whereNotNull('deleted_at');
    }
}

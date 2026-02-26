<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengaturan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pengaturan';

    protected $fillable = [
        'kunci',
        'nilai',
    ];

    /**
     * Get pengaturan by kunci
     */
    public static function ambil($kunci, $default = null)
    {
        $pengaturan = self::where('kunci', $kunci)->first();
        return $pengaturan ? $pengaturan->nilai : $default;
    }

    /**
     * Set atau update pengaturan
     */
    public static function atur($kunci, $nilai)
    {
        return self::updateOrCreate(
            ['kunci' => $kunci],
            ['nilai' => $nilai]
        );
    }

    /**
     * Scope untuk query hanya deleted items
     */
    public function scopeOnlyTrashed($query)
    {
        return $query->whereNotNull('deleted_at');
    }
}

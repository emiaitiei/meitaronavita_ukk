<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;

class LogAktivitasController extends Controller
{
    /**
     * Tampilkan daftar log aktivitas (khusus superadmin)
     */
    public function index()
    {
        $query = LogAktivitas::with('user')->orderBy('created_at', 'desc');

        if (request('aksi')) {
            $query->where('aksi', request('aksi'));
        }

        if (request('user')) {
            $query->whereHas('user', function ($q) {
                $q->where('name', 'like', '%' . request('user') . '%')
                    ->orWhere('email', 'like', '%' . request('user') . '%');
            });
        }

        $logAktivitas = $query->paginate(20);

        return view('log_aktivitas.daftar', compact('logAktivitas'));
    }
}


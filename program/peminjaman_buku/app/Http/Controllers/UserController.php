<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display list of users
     */
    public function index()
    {
        $query = User::query();

        if (request('search')) {
            $search = request('search');
            $query->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('no_induk', 'like', "%$search%");
        }

        $users = $query->paginate(10);
        return view('user.daftar', compact('users'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $user = null;
        return view('user.form', compact('user'));
    }

    /**
     * Store new user
     */
    public function store(UserRequest $request)
    {
        try {
            $data = $request->validated();
            $data['password'] = Hash::make($data['password']);

            User::create($data);

            return redirect()->route('user.daftar')
                ->with('sukses', 'User berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('gagal', 'Gagal menambahkan user: ' . $e->getMessage());
        }
    }

    /**
     * Show user detail
     */
    public function show(User $user)
    {
        return view('user.detail', compact('user'));
    }

    /**
     * Show edit form
     */
    public function edit(User $user)
    {
        return view('user.form', compact('user'));
    }

    /**
     * Update user
     */
    public function update(UserRequest $request, User $user)
    {
        try {
            $data = $request->validated();

            // Only hash password if it's being changed
            if (!empty($data['password'])) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }

            $user->update($data);

            return redirect()->route('user.daftar')
                ->with('sukses', 'User berhasil diperbarui!');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('gagal', 'Gagal memperbarui user: ' . $e->getMessage());
        }
    }

    /**
     * Delete user
     */
    public function destroy(User $user)
    {
        try {
            // Prevent deleting currently logged-in user
            if (Auth::check() && Auth::user()->id === $user->id) {
                return redirect()->route('user.daftar')
                    ->with('peringatan', 'Anda tidak dapat menghapus akun sendiri!');
            }

            // Prevent deleting the only admin
            if ($user->role === 'admin' && User::where('role', 'admin')->count() === 1) {
                return redirect()->route('user.daftar')
                    ->with('peringatan', 'Tidak dapat menghapus satu-satunya admin!');
            }

            $user->delete();

            return redirect()->route('user.daftar')
                ->with('sukses', 'User berhasil dihapus!');
        } catch (\Exception $e) {
            return back()
                ->with('gagal', 'Gagal menghapus user: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan daftar user yang sudah di-soft-delete (khusus superadmin)
     */
    public function trash()
    {
        $users = User::onlyTrashed()->paginate(10);
        return view('user.trash', compact('users'));
    }

    /**
     * Restore user yang di-soft-delete (khusus superadmin)
     */
    public function restore($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->route('user.daftar')->with('sukses', 'User berhasil direstore!');
    }

    /**
     * Hapus permanen user (khusus superadmin)
     */
    public function forceDelete($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->forceDelete();

        return redirect()->route('user.daftar')->with('sukses', 'User berhasil dihapus permanen!');
    }
}

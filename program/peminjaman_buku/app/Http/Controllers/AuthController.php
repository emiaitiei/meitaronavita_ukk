<?php

namespace App\Http\Controllers;

use App\Http\Requests\MasukRequest;
use App\Http\Requests\DaftarRequest;
use App\Models\User;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    /**
     * Verify reCAPTCHA token
     */
    private function verifyRecaptcha($token)
    {
        $secretKey = config('app.recaptcha_secret');
        
        if (!$secretKey) {
            return true; // Skip verification if secret not configured
        }

        try {
            $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secretKey,
                'response' => $token,
            ]);

            $result = $response->json();
            
            return isset($result['success']) && $result['success'] === true;
        } catch (\Exception $e) {
            \Log::error('reCAPTCHA verification error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Tampilkan halaman login
     */
    public function login()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /**
     * Proses login
     */
    public function prosesLogin(MasukRequest $request)
    {
        // Verify reCAPTCHA
        $recaptchaToken = $request->input('g-recaptcha-response');
        if (!$this->verifyRecaptcha($recaptchaToken)) {
            return back()->withErrors([
                'recaptcha' => 'Verifikasi reCAPTCHA gagal. Silakan coba lagi.',
            ])->with('gagal', 'Verifikasi reCAPTCHA gagal');
        }

        $credentials = $request->validated();

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            return redirect()->route('dashboard')->with('sukses', 'Login berhasil');
        }

        return back()->withErrors([
            'email' => 'Email atau sandi tidak sesuai',
        ])->with('gagal', 'Login gagal. Periksa kembali email dan sandi Anda');
    }

    
    public function register()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    
    public function prosesRegister(DaftarRequest $request)
    {
        // Verify reCAPTCHA
        $recaptchaToken = $request->input('g-recaptcha-response');
        if (!$this->verifyRecaptcha($recaptchaToken)) {
            return back()->withErrors([
                'recaptcha' => 'Verifikasi reCAPTCHA gagal. Silakan coba lagi.',
            ])->with('gagal', 'Verifikasi reCAPTCHA gagal');
        }

        $data = $request->validated();
        $data['password'] = bcrypt($data['password']);
        
        // Auto-assign siswa role to new registered users
        $data['role'] = 'siswa';

        $user = User::create($data);
        
        // Log activity
        LogAktivitas::catat(
            'register',
            'users',
            $user->id,
            'User baru mendaftar dengan email: ' . $user->email
        );

        return redirect()->route('login')->with('sukses', 'Pendaftaran berhasil. Silakan login dengan akun Anda');
    }

    /**
     * Proses logout
     */
    public function logout()
    {
        $userId = Auth::id();
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        // Log activity
        LogAktivitas::create([
            'user_id' => $userId,
            'aksi' => 'logout',
            'table_name' => 'users',
            'record_id' => $userId,
            'deskripsi' => 'User logout dari sistem',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->route('login')->with('sukses', 'Logout berhasil');
    }
}

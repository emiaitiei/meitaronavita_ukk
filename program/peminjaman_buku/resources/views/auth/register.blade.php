<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Sistem Manajemen Perpustakaan</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --biru-utama: #0D47A1;
            --biru-terang: #1976D2;
            --putih-utama: #FFFFFF;
            --putih-abu: #F8F9FA;
            --teks-gelap: #2C3E50;
        }

        body {
            background: linear-gradient(135deg, var(--biru-utama) 0%, var(--biru-terang) 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 2rem 0;
        }

        .auth-container {
            width: 100%;
            max-width: 500px;
            padding: 2rem;
        }

        .auth-card {
            background: var(--putih-utama);
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 2.5rem 2rem;
        }

        .auth-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .auth-icon {
            font-size: 3.5rem;
            color: var(--biru-utama);
            margin-bottom: 1rem;
        }

        .auth-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--teks-gelap);
            margin-bottom: 0.5rem;
        }

        .auth-subtitle {
            font-size: 0.95rem;
            color: #6c757d;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--teks-gelap);
            margin-bottom: 0.5rem;
            font-size: 0.95rem;
        }

        .form-control,
        .form-select {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 0.7rem 1rem;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--biru-utama);
            box-shadow: 0 0 0 0.2rem rgba(220, 20, 60, 0.25);
        }

        .form-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .btn-register {
            width: 100%;
            background: linear-gradient(135deg, var(--biru-utama) 0%, var(--biru-terang) 100%);
            border: none;
            color: var(--putih-utama);
            padding: 0.75rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(220, 20, 60, 0.3);
            color: var(--putih-utama);
        }

        .auth-footer {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.95rem;
            color: #6c757d;
        }

        .auth-footer a {
            color: var(--biru-utama);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .auth-footer a:hover {
            color: var(--biru-terang);
            text-decoration: underline;
        }

        .error-list {
            background-color: #f8d7da;
            border-left: 4px solid var(--biru-utama);
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1.5rem;
            list-style: none;
            padding-left: 1rem;
        }

        .error-list li {
            color: #721c24;
            margin-bottom: 0.3rem;
            font-size: 0.9rem;
        }

        .error-list li:before {
            content: "✕ ";
            color: var(--biru-utama);
            font-weight: bold;
            margin-right: 0.5rem;
        }

        @media (max-width: 576px) {
            .auth-card {
                padding: 1.5rem 1.2rem;
            }

            .auth-title {
                font-size: 1.5rem;
            }

            .form-row-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <!-- Header -->
            <div class="auth-header">
                <img src="{{ asset('images/logo-smp.jpeg') }}" alt="PinjaM Buku" style="height: 90px; width: auto; margin-bottom: 1rem;">
                <h1 class="auth-title">Daftar Akun</h1>
                <p class="auth-subtitle">Bergabunglah dengan Perpustakaan Sekolah Kami</p>
            </div>

            <!-- Error Messages -->
            @if ($errors->any())
                <ul class="error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <!-- Form Registrasi -->
            <form action="{{ route('proses-register') }}" method="POST">
                @csrf

                <!-- Nama Lengkap -->
                <div class="form-group">
                    <label for="name" class="form-label">
                        <i class="fas fa-user" style="color: var(--biru-utama);"></i>
                        Nama Lengkap
                    </label>
                    <input type="text" 
                        id="name" 
                        name="name" 
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="Masukkan nama lengkap"
                        value="{{ old('name') }}"
                        required>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope" style="color: var(--biru-utama);"></i>
                        Email
                    </label>
                    <input type="email" 
                        id="email" 
                        name="email" 
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="Masukkan email"
                        value="{{ old('email') }}"
                        required>
                </div>

                <!-- No Induk & Role -->
             
                    <div class="form-group">
                        <label for="no_induk" class="form-label">
                            <i class="fas fa-id-card" style="color: var(--biru-utama);"></i>
                            No Induk
                        </label>
                        <input type="text" 
                            id="no_induk" 
                            name="no_induk" 
                            class="form-control @error('no_induk') is-invalid @enderror"
                            placeholder="Contoh: SIS001"
                            value="{{ old('no_induk') }}"
                            required>
                    </div>

                    

                <!-- Sandi -->
                <div class="form-group">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock" style="color: var(--biru-utama);"></i>
                        Sandi
                    </label>
                    <input type="password" 
                        id="password" 
                        name="password" 
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Minimal 6 karakter (huruf besar, kecil, angka)"
                        required>
                    <small class="form-text">Min 6 karakter, harus ada huruf besar, kecil & angka</small>
                </div>

                <!-- Konfirmasi Sandi -->
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">
                        <i class="fas fa-lock" style="color: var(--biru-utama);"></i>
                        Konfirmasi Sandi
                    </label>
                    <input type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        class="form-control @error('password_confirmation') is-invalid @enderror"
                        placeholder="Ulangi sandi Anda"
                        required>
                </div>

                <!-- reCAPTCHA -->
                <div class="form-group" style="margin-bottom: 1.5rem;">
                    <div class="g-recaptcha" 
                        data-sitekey="{{ config('app.recaptcha_sitekey') }}"
                        data-theme="light"
                        style="display: flex; justify-content: center;">
                    </div>
                    @error('g-recaptcha-response')
                        <small class="d-block text-danger" style="margin-top: 0.5rem;">{{ $message }}</small>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-register">
                    <i class="fas fa-check"></i> Daftar Akun
                </button>
            </form>

            <!-- Footer -->
            <div class="auth-footer">
                Sudah punya akun? 
                <a href="{{ route('login') }}">Masuk di sini</a>
            </div>
        </div>
    </div>

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SARPRAS SMK</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="auth-logo">
                    <i data-lucide="box"></i>
                </div>
                <h1 class="auth-title">Buat Akun</h1>
                <p class="auth-subtitle">Silakan isi formulir untuk mendaftar sebagai pengguna</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="auth-form">
                @csrf
                
                @if ($errors->any())
                    <div class="alert alert-danger" style="margin-bottom: 20px; padding: 12px; border-radius: 8px; font-size: 0.9rem;">
                        <ul style="margin: 0; padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <div class="input-with-icon">
                        <i data-lucide="user"></i>
                        <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap" required value="{{ old('name') }}">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">NISN</label>
                    <div class="input-with-icon">
                        <i data-lucide="hash"></i>
                        <input type="text" name="username" class="form-control" placeholder="Nomor Induk Siswa Nasional" required value="{{ old('username') }}">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <div class="input-with-icon">
                        <i data-lucide="mail"></i>
                        <input type="email" name="email" class="form-control" placeholder="email@sekolah.id" required value="{{ old('email') }}">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Nomor Telepon</label>
                    <div class="input-with-icon">
                        <i data-lucide="phone"></i>
                        <input type="text" name="phone" class="form-control" placeholder="08xxxxxxxxxx" value="{{ old('phone') }}">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Kelas</label>
                    <div class="input-with-icon">
                        <i data-lucide="school"></i>
                        <input type="text" name="kelas" class="form-control" placeholder="Contoh: XII RPL 1" value="{{ old('kelas') }}">
                    </div>
                </div>

                <div class="form-row" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="input-with-icon">
                            <i data-lucide="lock"></i>
                            <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                            <button type="button" class="password-toggle" id="togglePassword">
                                <i data-lucide="eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password</label>
                        <div class="input-with-icon">
                            <i data-lucide="check-circle"></i>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                            <button type="button" class="password-toggle" id="toggleConfirmPassword">
                                <i data-lucide="eye" id="eyeIconConfirm"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top: 10px;">
                    Daftar Sekarang
                </button>

                <div class="auth-footer" style="margin-top: 25px;">
                    Sudah punya akun? <a href="{{ route('login') }}" class="auth-link">Login di sini</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();

        // Function to toggle password visibility
        function setupPasswordToggle(toggleId, inputId, iconId) {
            const toggle = document.querySelector(toggleId);
            const input = document.querySelector(inputId);
            const icon = document.querySelector(iconId);

            if (toggle && input && icon) {
                toggle.addEventListener('click', function() {
                    const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                    input.setAttribute('type', type);
                    
                    // Toggle icon
                    const iconName = type === 'password' ? 'eye' : 'eye-off';
                    icon.setAttribute('data-lucide', iconName);
                    lucide.createIcons();
                });
            }
        }

        // Setup both password toggles
        setupPasswordToggle('#togglePassword', '#password', '#eyeIcon');
        setupPasswordToggle('#toggleConfirmPassword', '#password_confirmation', '#eyeIconConfirm');
    </script>
</body>
</html>

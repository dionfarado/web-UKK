<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SARPRAS SMK</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card animate-fade-in">
            <div class="auth-header">
                <div class="auth-logo">
                    <i data-lucide="box"></i>
                </div>
                <h1 class="auth-title">SARPRAS SMK</h1>
                <p class="auth-subtitle">Sistem Manajemen Sarana Prasarana Sekolah</p>
            </div>
            
            <div class="auth-body">
                @if(session('success'))
                <div class="alert alert-success" style="margin-bottom: 20px;">
                    {{ session('success') }}
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger" style="margin-bottom: 20px;">
                    @foreach($errors->all() as $error)
                        <div style="font-size: 0.9rem;">{{ $error }}</div>
                    @endforeach
                </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="username" class="form-label">NISN / Username</label>
                        <div class="input-with-icon">
                            <i data-lucide="user"></i>
                            <input type="text" 
                                   id="username" 
                                   name="username" 
                                   class="form-control" 
                                   placeholder="Masukkan NISN atau Username"
                                   required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-with-icon">
                            <i data-lucide="lock"></i>
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   class="form-control"
                                   placeholder="Masukkan password"
                                   required>
                            <button type="button" class="password-toggle" id="togglePassword">
                                <i data-lucide="eye" id="eyeIcon"></i>
                            </button>
                        </div>
                        <div style="text-align: right; margin-top: 8px;">
                            <a href="{{ route('password.request') }}" class="auth-link" style="font-size: 0.75rem; font-weight: 500;">Lupa password?</a>
                        </div>
                    </div>

                    <div class="form-group" style="margin-bottom: 25px;">
                        <label class="checkbox-container" style="display: flex; align-items: center; gap: 10px; cursor: pointer; color: var(--gray); font-size: 0.875rem;">
                            <input type="checkbox" name="remember" id="remember" style="width: 16px; height: 16px; cursor: pointer;">
                            <span>Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-lg">
                        Masuk Sekarang
                    </button>
                </form>


            </div>

            <div class="auth-footer">
                <p>Belum punya akun? <a href="{{ route('register') }}" class="auth-link">Buat akun</a></p>
                <p>&copy; {{ date('Y') }} SMK - Sistem Manajemen Sarpras</p>
            </div>
        </div>
    </div>


    <script>
        lucide.createIcons();

        // Password Toggle Script
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#password');
        const eyeIcon = document.querySelector('#eyeIcon');

        if (togglePassword) {
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Toggle icon
                const iconName = type === 'password' ? 'eye' : 'eye-off';
                eyeIcon.setAttribute('data-lucide', iconName);
                lucide.createIcons();
            });
        }
    </script>
</body>
</html>

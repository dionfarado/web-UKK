<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - SARPRAS SMK</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card animate-fade-in" style="max-width: 450px;">
            <div class="auth-header">
                <div class="auth-logo">
                    <i data-lucide="shield-check"></i>
                </div>
                <h1 class="auth-title">Reset Password</h1>
                <p class="auth-subtitle">Silakan masukkan kata sandi baru Anda</p>
            </div>
            
            <div class="auth-body">
                @if($errors->any())
                <div class="alert alert-danger" style="margin-bottom: 20px;">
                    @foreach($errors->all() as $error)
                        <div style="font-size: 0.9rem;">{{ $error }}</div>
                    @endforeach
                </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="password" class="form-label">Password Baru</label>
                        <div class="input-with-icon">
                            <i data-lucide="lock"></i>
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   class="form-control"
                                   placeholder="Minimal 8 karakter"
                                   required>
                            <button type="button" class="password-toggle" id="togglePassword">
                                <i data-lucide="eye" id="eyeIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <div class="input-with-icon">
                            <i data-lucide="check-circle"></i>
                            <input type="password" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   class="form-control"
                                   placeholder="Ulangi password baru"
                                   required>
                            <button type="button" class="password-toggle" id="toggleConfirmPassword">
                                <i data-lucide="eye" id="eyeIconConfirm"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top: 10px;">
                        Ganti Password
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        // Password Toggle logic
        function setupPasswordToggle(toggleId, inputId, iconId) {
            const toggle = document.querySelector(toggleId);
            const input = document.querySelector(inputId);
            const icon = document.querySelector(iconId);

            if (toggle && input && icon) {
                toggle.addEventListener('click', function() {
                    const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                    input.setAttribute('type', type);
                    const iconName = type === 'password' ? 'eye' : 'eye-off';
                    icon.setAttribute('data-lucide', iconName);
                    lucide.createIcons();
                });
            }
        }

        setupPasswordToggle('#togglePassword', '#password', '#eyeIcon');
        setupPasswordToggle('#toggleConfirmPassword', '#password_confirmation', '#eyeIconConfirm');
    </script>
</body>
</html>

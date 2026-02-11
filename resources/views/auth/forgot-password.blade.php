<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - SARPRAS SMK</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card animate-fade-in">
            <div class="auth-header">
                <div class="auth-logo">
                    <i data-lucide="key"></i>
                </div>
                <h1 class="auth-title">Lupa Password</h1>
                <p class="auth-subtitle">Masukkan data Anda untuk memverifikasi akun</p>
            </div>
            
            <div class="auth-body">
                @if($errors->any())
                <div class="alert alert-danger" style="margin-bottom: 20px;">
                    @foreach($errors->all() as $error)
                        <div style="font-size: 0.9rem;">{{ $error }}</div>
                    @endforeach
                </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <div class="input-with-icon">
                            <i data-lucide="user"></i>
                            <input type="text" 
                                   id="username" 
                                   name="username" 
                                   class="form-control" 
                                   placeholder="Masukkan username Anda"
                                   required
                                   value="{{ old('username') }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <div class="input-with-icon">
                            <i data-lucide="mail"></i>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   class="form-control"
                                   placeholder="email@sekolah.id"
                                   required
                                   value="{{ old('email') }}">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top: 10px;">
                        Verifikasi Data
                    </button>
                    
                    <a href="{{ route('login') }}" class="btn btn-block" style="margin-top: 15px; background: none; border: 1px solid var(--light); color: var(--gray);">
                        Kembali ke Login
                    </a>
                </form>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Sistem Jadwal Belajar Kelompok</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0f0f1a;
            position: relative;
            overflow: hidden;
        }
        
        /* ============================================
           BACKGROUND ANIMATION
        ============================================ */
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 0;
            background: linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 30%, #16213e 60%, #0f3460 100%);
            overflow: hidden;
        }
        
        .bg-animation .circle {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            animation: float 20s infinite ease-in-out;
        }
        
        .bg-animation .circle:nth-child(1) {
            width: 600px;
            height: 600px;
            top: -200px;
            right: -200px;
            background: radial-gradient(circle, #667eea, transparent 70%);
            animation-delay: 0s;
        }
        
        .bg-animation .circle:nth-child(2) {
            width: 400px;
            height: 400px;
            bottom: -100px;
            left: -100px;
            background: radial-gradient(circle, #f093fb, transparent 70%);
            animation-delay: -5s;
        }
        
        .bg-animation .circle:nth-child(3) {
            width: 300px;
            height: 300px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: radial-gradient(circle, #4facfe, transparent 70%);
            animation-delay: -10s;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(50px, -50px) scale(1.1); }
            50% { transform: translate(-30px, 30px) scale(0.9); }
            75% { transform: translate(40px, 20px) scale(1.05); }
        }
        
        /* ============================================
           LOGIN CARD
        ============================================ */
        .login-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 440px;
            padding: 20px;
        }
        
        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 40px 35px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.6);
            animation: slideUp 0.8s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* ============================================
           LOGO PROFESIONAL
        ============================================ */
        .login-card .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-card .logo .logo-wrapper {
            display: inline-block;
            position: relative;
        }
        
        .login-card .logo .logo-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2.4rem;
            color: white;
            margin-bottom: 14px;
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.35);
            position: relative;
            transition: all 0.3s ease;
        }
        
        .login-card .logo .logo-icon:hover {
            transform: scale(1.05) rotate(-5deg);
            box-shadow: 0 20px 50px rgba(102, 126, 234, 0.5);
        }
        
        .login-card .logo .logo-icon .logo-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #f6c23e;
            color: #1a1a2e;
            font-size: 0.5rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 10px;
            border: 2px solid rgba(255,255,255,0.2);
        }
        
        .login-card .logo .brand-name {
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            font-size: 1.5rem;
            color: white;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #ffffff, #a8b5ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.3;
        }
        
        .login-card .logo .brand-name .highlight {
            color: #667eea;
            -webkit-text-fill-color: #667eea;
        }
        
        .login-card .logo .brand-sub {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.7rem;
            font-weight: 400;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 4px;
            line-height: 1.5;
        }
        
        .login-card .logo .brand-sub i {
            color: #667eea;
            margin: 0 4px;
        }
        
        /* ============================================
           FORM
        ============================================ */
        .login-card .form-group {
            margin-bottom: 20px;
        }
        
        .login-card .form-group label {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 6px;
            display: block;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        
        .login-card .form-group .input-group {
            background: rgba(255, 255, 255, 0.06);
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .login-card .form-group .input-group:focus-within {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
            background: rgba(255, 255, 255, 0.08);
        }
        
        .login-card .form-group .input-group-text {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.3);
            padding: 12px 15px 12px 18px;
            font-size: 1rem;
            transition: color 0.3s ease;
        }
        
        .login-card .form-group .input-group:focus-within .input-group-text {
            color: #667eea;
        }
        
        .login-card .form-group .form-control {
            background: transparent;
            border: none;
            color: white;
            padding: 12px 18px 12px 0;
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
        }
        
        .login-card .form-group .form-control:focus {
            box-shadow: none;
            background: transparent;
        }
        
        .login-card .form-group .form-control::placeholder {
            color: rgba(255, 255, 255, 0.2);
        }
        
        .login-card .form-group .toggle-password {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.3);
            padding: 12px 18px 12px 0;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        .login-card .form-group .toggle-password:hover {
            color: rgba(255, 255, 255, 0.7);
        }
        
        /* ============================================
           OPTIONS
        ============================================ */
        .login-card .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 20px 0 25px;
        }
        
        .login-card .options .form-check {
            padding-left: 0;
        }
        
        .login-card .options .form-check-input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            width: 18px;
            height: 18px;
            cursor: pointer;
            margin-right: 8px;
            border-radius: 4px;
        }
        
        .login-card .options .form-check-input:checked {
            background: #667eea;
            border-color: #667eea;
        }
        
        .login-card .options .form-check-label {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.85rem;
            cursor: pointer;
        }
        
        .login-card .options .forgot-link {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.85rem;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .login-card .options .forgot-link:hover {
            color: #667eea;
        }
        
        /* ============================================
           BUTTON
        ============================================ */
        .login-card .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-weight: 600;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            letter-spacing: 0.5px;
        }
        
        .login-card .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }
        
        .login-card .btn-login:active {
            transform: translateY(0);
        }
        
        .login-card .btn-login .spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .login-card .btn-login.loading .btn-text {
            display: none;
        }
        
        .login-card .btn-login.loading .spinner {
            display: inline-block;
        }
        
        /* ============================================
           REGISTER LINK
        ============================================ */
        .login-card .register-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .login-card .register-link p {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.85rem;
            margin: 0;
        }
        
        .login-card .register-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        
        .login-card .register-link a:hover {
            color: #764ba2;
        }
        
        /* ============================================
           FOOTER
        ============================================ */
        .login-card .login-footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .login-card .login-footer small {
            color: rgba(255, 255, 255, 0.25);
            font-size: 0.65rem;
            line-height: 1.8;
        }
        
        .login-card .login-footer small .developer {
            color: rgba(255, 255, 255, 0.4);
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .login-card .login-footer small .developer:hover {
            color: #667eea;
        }
        
        .login-card .login-footer .badge {
            background: rgba(255, 255, 255, 0.05);
            color: rgba(255, 255, 255, 0.3);
            font-weight: 400;
            padding: 2px 10px;
            font-size: 0.55rem;
            border-radius: 12px;
        }
        
        /* ============================================
           ALERT
        ============================================ */
        .login-card .alert {
            background: rgba(220, 53, 69, 0.12);
            border: 1px solid rgba(220, 53, 69, 0.15);
            color: #ff6b6b;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.85rem;
            display: none;
            backdrop-filter: blur(10px);
        }
        
        .login-card .alert.show {
            display: block;
            animation: shake 0.5s ease;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-8px); }
            75% { transform: translateX(8px); }
        }
        
        /* ============================================
           RESPONSIVE
        ============================================ */
        @media (max-width: 576px) {
            .login-wrapper {
                padding: 15px;
            }
            
            .login-card {
                padding: 30px 20px;
                border-radius: 20px;
            }
            
            .login-card .logo .logo-icon {
                width: 60px;
                height: 60px;
                font-size: 1.8rem;
            }
            
            .login-card .logo .brand-name {
                font-size: 1.1rem;
            }
            
            .login-card .logo .brand-sub {
                font-size: 0.6rem;
            }
            
            .login-card .options {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

<!-- ============================================ -->
<!-- BACKGROUND ANIMATION -->
<!-- ============================================ -->
<div class="bg-animation">
    <div class="circle"></div>
    <div class="circle"></div>
    <div class="circle"></div>
</div>

<!-- ============================================ -->
<!-- LOGIN CARD -->
<!-- ============================================ -->
<div class="login-wrapper">
    <div class="login-card">
        <!-- LOGO PROFESIONAL -->
        <div class="logo">
            <div class="logo-wrapper">
                <div class="logo-icon">
                    <i class="fas fa-graduation-cap"></i>
                    <span class="logo-badge">POLIBAN</span>
                </div>
            </div>
            <div class="brand-name">
                <span class="highlight">Sistem</span> Jadwal<br>
                <span class="highlight">Belajar</span> Kelompok
            </div>
            <div class="brand-sub">
                <i class="fas fa-university"></i> Politeknik Negeri Banjarmasin <i class="fas fa-university"></i>
            </div>
        </div>

        <!-- Alert Error -->
        @if($errors->any())
        <div class="alert show">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ $errors->first() }}
        </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}" id="loginForm">
            @csrf

            <div class="form-group">
                <label><i class="fas fa-envelope me-2"></i>Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control" 
                           placeholder="Masukkan email Anda" 
                           value="{{ old('email') }}" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label><i class="fas fa-lock me-2"></i>Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control" 
                           placeholder="Masukkan password" id="passwordInput" required>
                    <button type="button" class="toggle-password" onclick="togglePassword()">
                        <i class="fas fa-eye" id="passwordIcon"></i>
                    </button>
                </div>
            </div>

            <div class="options">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Remember Me</label>
                </div>
                <a href="#" class="forgot-link">Lupa Password?</a>
            </div>

            <button type="submit" class="btn-login" id="loginBtn">
                <span class="btn-text"><i class="fas fa-sign-in-alt me-2"></i>Login</span>
                <span class="spinner"></span>
            </button>
        </form>

        <!-- Register Link -->
        <div class="register-link">
            <p>Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a></p>
        </div>

        <!-- Footer -->
        <div class="login-footer">
            <small>
                <i class="fas fa-copyright"></i> {{ date('Y') }} 
                <span class="developer">Politeknik Negeri Banjarmasin</span>
                <br>
                <span class="developer">Developed by Noris</span>
                <span class="badge">C050424042</span>
                <span class="badge">SIKC</span>
            </small>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- SCRIPTS -->
<!-- ============================================ -->
<script>
    // ============================================
    // TOGGLE PASSWORD
    // ============================================
    function togglePassword() {
        const input = document.getElementById('passwordInput');
        const icon = document.getElementById('passwordIcon');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // ============================================
    // LOADING BUTTON
    // ============================================
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('loginBtn');
        btn.classList.add('loading');
        btn.disabled = true;
    });

    // ============================================
    // ENTER KEY SUPPORT
    // ============================================
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            document.getElementById('loginForm').submit();
        }
    });
</script>

</body>
</html>
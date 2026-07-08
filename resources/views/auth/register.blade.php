<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - Sistem Jadwal Belajar Kelompok</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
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
           REGISTER CARD
        ============================================ */
        .register-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 500px;
            padding: 20px;
        }
        
        .register-card {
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
        
        .register-card .logo {
            text-align: center;
            margin-bottom: 25px;
        }
        
        .register-card .logo .logo-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: white;
            margin-bottom: 10px;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }
        
        .register-card .logo h3 {
            color: white;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 1.3rem;
            margin: 0;
            letter-spacing: -0.5px;
        }
        
        .register-card .logo .subtitle {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.8rem;
            font-weight: 400;
        }
        
        /* ============================================
           FORM
        ============================================ */
        .register-card .form-group {
            margin-bottom: 16px;
        }
        
        .register-card .form-group label {
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.75rem;
            font-weight: 500;
            margin-bottom: 4px;
            display: block;
            letter-spacing: 0.3px;
        }
        
        .register-card .form-group label .required {
            color: #ff6b6b;
        }
        
        .register-card .form-group .input-group {
            background: rgba(255, 255, 255, 0.06);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .register-card .form-group .input-group:focus-within {
            border-color: #667eea;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
            background: rgba(255, 255, 255, 0.08);
        }
        
        .register-card .form-group .input-group-text {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.4);
            padding: 10px 12px 10px 16px;
            font-size: 0.9rem;
        }
        
        .register-card .form-group .form-control {
            background: transparent;
            border: none;
            color: white;
            padding: 10px 16px 10px 0;
            font-size: 0.9rem;
            font-family: 'Inter', sans-serif;
        }
        
        .register-card .form-group .form-control:focus {
            box-shadow: none;
            background: transparent;
        }
        
        .register-card .form-group .form-control::placeholder {
            color: rgba(255, 255, 255, 0.2);
        }
        
        .register-card .form-group .form-control.is-invalid {
            border-color: transparent;
        }
        
        .register-card .form-group .invalid-feedback {
            color: #ff6b6b;
            font-size: 0.7rem;
            margin-top: 4px;
        }
        
        .register-card .form-group .toggle-password {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.4);
            padding: 10px 16px 10px 0;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        .register-card .form-group .toggle-password:hover {
            color: rgba(255, 255, 255, 0.7);
        }
        
        .register-card .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        
        /* ============================================
           BUTTON
        ============================================ */
        .register-card .btn-register {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-weight: 600;
            font-size: 0.95rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            margin-top: 6px;
        }
        
        .register-card .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        }
        
        .register-card .btn-register:active {
            transform: translateY(0);
        }
        
        .register-card .btn-register .spinner {
            display: none;
            width: 18px;
            height: 18px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .register-card .btn-register.loading .btn-text {
            display: none;
        }
        
        .register-card .btn-register.loading .spinner {
            display: inline-block;
        }
        
        /* ============================================
           LOGIN LINK
        ============================================ */
        .register-card .login-link {
            text-align: center;
            margin-top: 16px;
        }
        
        .register-card .login-link p {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.85rem;
            margin: 0;
        }
        
        .register-card .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        
        .register-card .login-link a:hover {
            color: #764ba2;
        }
        
        /* ============================================
           FOOTER
        ============================================ */
        .register-card .register-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .register-card .register-footer small {
            color: rgba(255, 255, 255, 0.3);
            font-size: 0.65rem;
        }
        
        .register-card .register-footer small .developer {
            color: rgba(255, 255, 255, 0.5);
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .register-card .register-footer small .developer:hover {
            color: #667eea;
        }
        
        .register-card .register-footer .badge {
            background: rgba(255, 255, 255, 0.06);
            color: rgba(255, 255, 255, 0.4);
            font-weight: 400;
            padding: 2px 10px;
            font-size: 0.55rem;
        }
        
        /* ============================================
           ALERT
        ============================================ */
        .register-card .alert {
            background: rgba(220, 53, 69, 0.15);
            border: 1px solid rgba(220, 53, 69, 0.2);
            color: #ff6b6b;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.8rem;
            display: none;
        }
        
        .register-card .alert.show {
            display: block;
            animation: shake 0.5s ease;
        }
        
        .register-card .alert-success {
            background: rgba(40, 167, 69, 0.15);
            border: 1px solid rgba(40, 167, 69, 0.2);
            color: #51cf66;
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
            .register-wrapper {
                padding: 15px;
            }
            
            .register-card {
                padding: 25px 18px;
                border-radius: 20px;
            }
            
            .register-card .logo .logo-icon {
                width: 50px;
                height: 50px;
                font-size: 1.3rem;
            }
            
            .register-card .logo h3 {
                font-size: 1.1rem;
            }
            
            .register-card .form-row {
                grid-template-columns: 1fr;
                gap: 0;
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
<!-- REGISTER CARD -->
<!-- ============================================ -->
<div class="register-wrapper">
    <div class="register-card">
        <!-- Logo -->
        <div class="logo">
            <div class="logo-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <h3>Daftar Akun</h3>
            <div class="subtitle">Politeknik Negeri Banjarmasin</div>
        </div>

        <!-- Alert Error -->
        @if($errors->any())
        <div class="alert show">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ $errors->first() }}
        </div>
        @endif

        @if(session('success'))
        <div class="alert alert-success show">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
        </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf

            <div class="form-group">
                <label><i class="fas fa-user me-2"></i>Nama Lengkap <span class="required">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required autofocus>
                </div>
                @error('name')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label><i class="fas fa-envelope me-2"></i>Email Address <span class="required">*</span></label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                           placeholder="Masukkan email" value="{{ old('email') }}" required>
                </div>
                @error('email')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label><i class="fas fa-lock me-2"></i>Password <span class="required">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                               placeholder="Min. 6 karakter" id="passwordInput" required>
                        <button type="button" class="toggle-password" onclick="togglePassword('passwordInput', 'passwordIcon')">
                            <i class="fas fa-eye" id="passwordIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label><i class="fas fa-check-circle me-2"></i>Konfirmasi Password <span class="required">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                        <input type="password" name="password_confirmation" class="form-control" 
                               placeholder="Ulangi password" id="passwordConfirmInput" required>
                        <button type="button" class="toggle-password" onclick="togglePassword('passwordConfirmInput', 'passwordConfirmIcon')">
                            <i class="fas fa-eye" id="passwordConfirmIcon"></i>
                        </button>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-register" id="registerBtn">
                <span class="btn-text"><i class="fas fa-user-plus me-2"></i>Daftar</span>
                <span class="spinner"></span>
            </button>
        </form>

        <!-- Login Link -->
        <div class="login-link">
            <p>Sudah punya akun? <a href="{{ route('login') }}">Login Sekarang</a></p>
        </div>

        <!-- Footer -->
        <div class="register-footer">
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
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        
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
    // PASSWORD STRENGTH INDICATOR
    // ============================================
    document.getElementById('passwordInput').addEventListener('input', function() {
        const val = this.value;
        const strength = document.getElementById('passwordStrength');
        
        if (!strength) {
            const div = document.createElement('div');
            div.id = 'passwordStrength';
            div.style.cssText = 'margin-top:4px; font-size:0.65rem;';
            this.parentElement.parentElement.appendChild(div);
        }
        
        const el = document.getElementById('passwordStrength');
        if (val.length === 0) {
            el.innerHTML = '';
            return;
        }
        
        let score = 0;
        if (val.length >= 6) score++;
        if (val.length >= 10) score++;
        if (/[A-Z]/.test(val)) score++;
        if (/[0-9]/.test(val)) score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;
        
        const labels = ['Sangat Lemah', 'Lemah', 'Sedang', 'Kuat', 'Sangat Kuat'];
        const colors = ['#ff6b6b', '#ffa94d', '#ffd93d', '#51cf66', '#20c997'];
        const index = Math.min(score, 4);
        
        el.innerHTML = `Kekuatan Password: <span style="color:${colors[index]}">${labels[index]}</span>`;
        el.style.color = colors[index];
    });

    // ============================================
    // LOADING BUTTON
    // ============================================
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('registerBtn');
        btn.classList.add('loading');
        btn.disabled = true;
    });

    // ============================================
    // ENTER KEY SUPPORT
    // ============================================
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            document.getElementById('registerForm').submit();
        }
    });
</script>

</body>
</html>
<!DOCTYPE html>
<html lang="id-ID">
<head>
    <title>Login {{ $school->school }}</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & Font -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" href="{{ asset('frontend/logoh-removebg.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
            overflow: hidden;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            padding: 2.5rem;
            color: #fff;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.4);
            animation: fadeUp 0.8s ease;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px);}
            to   { opacity: 1; transform: translateY(0);}
        }

        .logo-container {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .logo-container img {
            width: 90px;
            filter: drop-shadow(0 6px 15px rgba(0,0,0,0.4));
        }

        .login-header {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .login-header h2 {
            font-weight: 700;
            font-size: 1.9rem;
            background: linear-gradient(to right, #90caf9, #e3f2fd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .login-header p {
            font-size: 0.9rem;
            opacity: 0.85;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 18px;
            border: none;
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(30, 136, 229, 0.3);
            background: rgba(255, 255, 255, 0.25);
        }
        .form-control::placeholder { color: rgba(255, 255, 255, 0.6); }

        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(17, 24, 39, 0.7);
        }

        .btn-login {
            background: linear-gradient(135deg, #42a5f5, #1e88e5);
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-weight: 600;
            color: #fff;
            width: 100%;
            margin-top: 10px;
            transition: 0.3s;
            position: relative;
            overflow: hidden;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(30, 136, 229, 0.3);
        }
        .btn-login:active { transform: translateY(0); }

        .error-box {
            background: rgba(244, 67, 54, 0.2);
            border-left: 4px solid #f44336;
            color: #fff;
            padding: 10px 15px;
            border-radius: 10px;
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .password-toggle { cursor: pointer; }

        @media(max-width:576px) {
            .login-card { padding: 2rem 1.3rem; }
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo-container">
            <img src="{{ asset('frontend/logoh-removebg.png') }}" alt="Logo">
        </div>

        <div class="login-header">
            <h2>Selamat Datang</h2>
            <p>Silakan login ke akun Anda</p>
        </div>

        <form id="loginForm" action="{{ route('login') }}" method="POST">
            @csrf

            @if ($errors->any())
                <div class="error-box">
                    <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
                </div>
            @endif

            <div class="mb-3 position-relative">
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="Alamat Email" required autofocus>
                <div class="input-icon"><i class="fas fa-envelope"></i></div>
            </div>

            <div class="mb-3 position-relative">
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Kata Sandi" required>
                <div class="input-icon password-toggle" id="passwordToggle">
                    <i class="fas fa-eye"></i>
                </div>
            </div>

            <button type="submit" class="btn btn-login">
                <span id="loginText">Masuk</span>
                <i class="fas fa-arrow-right ms-2" id="loginIcon"></i>
            </button>
        </form>
    </div>

    <script>
        const loginForm = document.getElementById('loginForm');
        const toggle = document.getElementById("passwordToggle");
        const input = document.getElementById("password");

        toggle.addEventListener("click", () => {
            const type = input.getAttribute("type") === "password" ? "text" : "password";
            input.setAttribute("type", type);
            toggle.querySelector("i").classList.toggle("fa-eye");
            toggle.querySelector("i").classList.toggle("fa-eye-slash");
        });

        // Form submission
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show loading state
            loginText.textContent = 'Memproses...';
            loginIcon.classList.remove('fa-arrow-right');
            loginIcon.classList.add('fa-spinner', 'fa-spin');
            
            // Disable button during submission
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.disabled = true;
            
            // Submit the form after a brief delay to show the loading state
            setTimeout(() => {
                this.submit();
            }, 1000);
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — {{ $hotelName }}</title>

    @if($hotelLogo)
        <link rel="shortcut icon" href="{{ asset($hotelLogo) }}" type="image/x-icon">
        <link rel="icon" href="{{ asset($hotelLogo) }}" type="image/x-icon">
    @else
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
        <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    @endif

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            font-family: 'Nunito', sans-serif;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .login-wrapper {
            display: flex;
            width: 100%;
            max-width: 900px;
            min-height: 520px;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        /* LEFT PANEL */
        .login-left {
            flex: 1;
            background: linear-gradient(160deg, #4e73df 0%, #224abe 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem 2rem;
            color: white;
        }

        .login-left .brand-icon {
            width: 80px;
            height: 80px;
            background: rgba(255,255,255,.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin-bottom: 1.5rem;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255,255,255,.3);
        }

        .login-left h1 {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: .5rem;
            letter-spacing: 1px;
        }

        .login-left p {
            font-size: .9rem;
            opacity: .8;
            text-align: center;
            margin: 0;
        }

        .login-left .features {
            margin-top: 2rem;
            width: 100%;
        }

        .login-left .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: .75rem;
            font-size: .85rem;
            opacity: .9;
        }

        .login-left .feature-item i {
            width: 28px;
            height: 28px;
            background: rgba(255,255,255,.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: .75rem;
            font-size: .75rem;
            flex-shrink: 0;
        }

        /* RIGHT PANEL */
        .login-right {
            width: 420px;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem 2.5rem;
        }

        .login-right h2 {
            font-size: 1.6rem;
            font-weight: 800;
            color: #5a5c69;
            margin-bottom: .25rem;
        }

        .login-right .subtitle {
            color: #858796;
            font-size: .85rem;
            margin-bottom: 2rem;
        }

        .form-group label {
            font-weight: 700;
            font-size: .85rem;
            color: #5a5c69;
            margin-bottom: .35rem;
        }

        .form-control {
            border-radius: .5rem;
            border: 1.5px solid #d1d3e2;
            padding: .65rem 1rem;
            font-size: .9rem;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 .2rem rgba(78,115,223,.2);
        }

        .input-group-text {
            border-radius: .5rem 0 0 .5rem;
            background: #f8f9fc;
            border: 1.5px solid #d1d3e2;
            border-right: none;
            color: #858796;
        }

        .input-group .form-control {
            border-radius: 0 .5rem .5rem 0;
            border-left: none;
        }

        .btn-login {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            border: none;
            border-radius: .5rem;
            padding: .75rem;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: .5px;
            color: white;
            width: 100%;
            transition: all .3s;
            box-shadow: 0 4px 15px rgba(78,115,223,.4);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(78,115,223,.5);
            color: white;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .btn-login .spinner-border {
            width: 1rem;
            height: 1rem;
            border-width: .15em;
        }

        .alert {
            border-radius: .5rem;
            font-size: .85rem;
        }

        @media (max-width: 768px) {
            .login-left { display: none; }
            .login-right { width: 100%; }
            .login-wrapper { max-width: 440px; border-radius: .75rem; }
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <!-- LEFT -->
    <div class="login-left">
        @if($hotelLogo)
            <div class="mb-4 d-flex align-items-center justify-content-center" style="width: 130px; height: 130px;">
                <img src="{{ asset($hotelLogo) }}" alt="Logo" style="max-height: 130px; max-width: 130px; object-fit: contain; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.15));">
            </div>
        @else
            <div class="brand-icon">
                <i class="fas fa-hotel"></i>
            </div>
        @endif
        <h1 class="text-center font-weight-bold mb-2" style="font-size: 1.5rem; line-height: 1.3;">{{ $hotelName }}</h1>
        <p class="text-center">Sistem Pengelolaan Kamar & Check-in Tamu</p>

        <div class="features">
            <div class="feature-item">
                <i class="fas fa-users"></i>
                Manajemen User
            </div>
            <div class="feature-item">
                <i class="fas fa-user-tag"></i>
                Manajemen Role
            </div>
            <div class="feature-item">
                <i class="fas fa-key"></i>
                Manajemen Permission
            </div>
            <div class="feature-item">
                <i class="fas fa-lock"></i>
                Keamanan Berbasis Role
            </div>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="login-right">
        <h2>Selamat Datang!</h2>
        <p class="subtitle">Masuk ke akun Anda untuk melanjutkan</p>

        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form id="loginForm" method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                    </div>
                    <input id="email" type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           placeholder="email@example.com"
                           required autofocus autocomplete="email">
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    </div>
                    <input id="password" type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="••••••••"
                           required autocomplete="current-password">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-outline-secondary" id="togglePassword" style="border-radius:0 .5rem .5rem 0; border-left:none;">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="form-group d-flex align-items-center">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="remember" name="remember">
                    <label class="custom-control-label" for="remember" style="font-size:.85rem; color:#858796;">Ingat saya</label>
                </div>
            </div>

            <button type="submit" class="btn btn-login" id="btnLogin">
                <i class="fas fa-sign-in-alt mr-2"></i> Masuk
            </button>
        </form>

        <div class="text-center mt-4">
            <small class="text-muted">{!! $hotelCopyright !!}</small>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle password visibility
    $('#togglePassword').on('click', function () {
        var input = $('#password');
        var icon  = $('#eyeIcon');
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });

    // Show loading on submit
    $('#loginForm').on('submit', function () {
        $('#btnLogin').prop('disabled', true)
            .html('<span class="spinner-border spinner-border-sm mr-2"></span>Memproses...');
    });
</script>
</body>
</html>

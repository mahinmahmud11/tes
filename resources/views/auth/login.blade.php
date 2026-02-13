<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Login') }} - {{ __('Helpzen Helpdesk') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .login-page {
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--bg-primary) 0%, var(--bg-secondary) 100%);
            padding: 16px;
            padding-top: 56px;
            padding-bottom: max(16px, env(safe-area-inset-bottom));
        }
        .login-container {
            position: relative;
            width: 100%;
            max-width: 440px;
        }
        .login-card {
            width: 100%;
            padding: 24px;
            background-color: var(--bg-secondary);
            border: 1px solid var(--border);
            border-radius: 12px;
            box-shadow: 0 8px 32px var(--shadow-lg);
        }
        .login-header {
            text-align: center;
            margin-bottom: 24px;
        }
        .login-logo-wrap {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 8px;
        }
        .login-logo-img {
            max-height: 56px;
            max-width: 200px;
            width: auto;
            height: auto;
            object-fit: contain;
        }
        .login-header h1 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .login-header p {
            color: var(--text-muted);
            font-size: 14px;
        }
        .login-card .form-group {
            margin-bottom: 16px;
        }
        .login-card .form-control {
            width: 100%;
            min-height: 44px;
            padding: 10px 14px;
            font-size: 16px;
        }
        .login-card .btn-primary {
            min-height: 48px;
            font-size: 16px;
            padding: 12px 16px;
        }
        .password-wrap {
            position: relative;
        }
        .password-wrap .form-control {
            padding-right: 48px;
        }
        .password-wrap .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 10px;
            min-width: 44px;
            min-height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s;
            -webkit-tap-highlight-color: transparent;
        }
        .password-wrap .toggle-password:hover {
            color: var(--text-primary);
        }
        .lang-switch-login {
            position: absolute;
            top: 16px;
            right: 16px;
            z-index: 10;
        }
        .lang-switch-login .lang-btn {
            min-height: 44px;
            min-width: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
        }
        /* Desktop: more spacing and larger card */
        @media (min-width: 480px) {
            .login-page {
                padding: 24px;
                padding-top: 24px;
            }
            .login-card {
                padding: 40px;
            }
            .login-header {
                margin-bottom: 30px;
            }
            .login-logo-img {
                max-height: 64px;
                max-width: 240px;
            }
            .login-header h1 {
                font-size: 32px;
                margin-bottom: 10px;
            }
            .login-card .form-group {
                margin-bottom: 20px;
            }
        }
        @media (min-width: 768px) {
            .login-page {
                padding: 32px;
            }
            .login-container {
                max-width: 420px;
            }
        }
        /* Very small mobile: safe area, no overflow */
        @media (max-width: 479px) {
            .login-page {
                padding-left: max(16px, env(safe-area-inset-left));
                padding-right: max(16px, env(safe-area-inset-right));
            }
        }
        body.login-body {
            overflow-x: hidden;
        }
    </style>
</head>
<body class="login-body">
    <div class="login-page">
        <div class="lang-switch lang-switch-login">
            <a href="{{ route('locale.switch', 'id') }}" class="lang-btn {{ app()->getLocale() === 'id' ? 'active' : '' }}" title="Bahasa Indonesia">ID</a>
            <span class="lang-sep">|</span>
            <a href="{{ route('locale.switch', 'en') }}" class="lang-btn {{ app()->getLocale() === 'en' ? 'active' : '' }}" title="English">EN</a>
        </div>
        <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                @if(!empty($logoUrl))
                    <div class="login-logo-wrap">
                        <img src="{{ $logoUrl }}" alt="Logo" class="login-logo-img">
                    </div>
                @else
                    <h1>Helpzen</h1>
                @endif
                <p>{{ __('Helpdesk System') }}</p>
            </div>

            @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">{{ __('Email') }}</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label class="form-label">{{ __('Password') }}</label>
                    <div class="password-wrap">
                        <input type="password" name="password" id="password" class="form-control" required>
                        <button type="button" class="toggle-password" id="togglePassword" aria-label="Tampilkan/sembunyikan password">
                            <i class="fas fa-eye" id="togglePasswordIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="form-group" style="display: flex; align-items: center; justify-content: space-between;">
                    <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                        <input type="checkbox" name="remember" style="cursor: pointer;">
                        <span style="font-size: 14px; color: var(--text-secondary);">{{ __('Remember me') }}</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    {{ __('Sign in') }}
                </button>
            </form>
        </div>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            var input = document.getElementById('password');
            var icon = document.getElementById('togglePasswordIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    </script>
</body>
</html>

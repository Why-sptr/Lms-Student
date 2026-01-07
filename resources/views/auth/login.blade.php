<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - LearnHub Portal</title>
    <meta name="description" content="Portal Pembelajaran Mahasiswa Universitas">
    <meta name="author" content="{{ env('APP_NAME') }}">
    <link rel="shortcut icon" href="{{ asset('assets/media/logos/logo.png') }}" />
    
    <!--begin::Fonts-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!--end::Fonts-->
    
    <!--begin::Global Stylesheets Bundle-->
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <!--end::Global Stylesheets Bundle-->
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f5f5;
        }
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .login-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 2.5rem;
            width: 100%;
            max-width: 480px;
        }
        .logo-container {
            text-align: center;
            margin-bottom: 2rem;
        }
        .logo-icon {
            width: 64px;
            height: 64px;
            background: #f5f5f5;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }
        .form-label {
            font-weight: 500;
            color: #181C32;
            margin-bottom: 0.5rem;
        }
        .form-control {
            background: #f9f9f9;
            border: 1px solid #e1e3ea;
            padding: 0.85rem 1rem;
            font-size: 0.95rem;
        }
        .form-control:focus {
            background: #ffffff;
            border-color: #3b82f6;
        }
        .btn-login {
            background: #181C32;
            color: white;
            padding: 0.85rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s;
        }
        .btn-login:hover {
            background: #0f1219;
            color: white;
        }
        .demo-box {
            background: #f9f9f9;
            border: 1px solid #e1e3ea;
            border-radius: 8px;
            padding: 1.25rem;
            margin-top: 1.5rem;
        }
        .demo-title {
            font-weight: 600;
            color: #181C32;
            margin-bottom: 0.75rem;
            text-align: center;
        }
        .demo-item {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
            color: #4B5675;
        }
        .demo-divider {
            border-top: 1px solid #e1e3ea;
            margin-top: 0.75rem;
            padding-top: 0.75rem;
        }
        .help-button {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            width: 48px;
            height: 48px;
            background: #181C32;
            color: white;
            border-radius: 50%;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            font-size: 1.25rem;
            cursor: pointer;
            transition: all 0.3s;
        }
        .help-button:hover {
            background: #0f1219;
            transform: scale(1.05);
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-card">
            <!--begin::Logo & Title-->
            <div class="logo-container">
                <div class="logo-icon">
                    <i class="ki-duotone ki-book fs-2x text-gray-700">
                        <span class="path1"></span>
                        <span class="path2"></span>
                        <span class="path3"></span>
                        <span class="path4"></span>
                    </i>
                </div>
                <h1 class="fs-2x fw-bold text-gray-900 mb-2">LearnHub Portal</h1>
                <p class="text-gray-600 fs-6">Portal Pembelajaran Mahasiswa Universitas</p>
            </div>
            <!--end::Logo & Title-->

            <!--begin::Form-->
            <form method="POST" action="{{ route('login.post') }}" id="kt_sign_in_form">
                @csrf

                <!--begin::Email-->
                <div class="mb-4">
                    <label class="form-label fs-6">Email</label>
                    <input 
                        type="email" 
                        name="email" 
                        class="form-control form-control-lg @error('email') is-invalid @enderror" 
                        placeholder="nama@university.ac.id"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        autofocus
                        required
                    />
                    @error('email')
                        <div class="text-danger fs-7 mt-2">{{ $message }}</div>
                    @enderror
                </div>
                <!--end::Email-->

                <!--begin::Password-->
                <div class="mb-4">
                    <label class="form-label fs-6">Password</label>
                    <input 
                        type="password" 
                        name="password" 
                        class="form-control form-control-lg @error('password') is-invalid @enderror" 
                        placeholder="••••••••"
                        autocomplete="current-password"
                        required
                    />
                    @error('password')
                        <div class="text-danger fs-7 mt-2">{{ $message }}</div>
                    @enderror
                </div>
                <!--end::Password-->

                <!--begin::Submit Button-->
                <div class="mb-4">
                    <button type="submit" class="btn btn-login">
                        <span class="indicator-label">Masuk</span>
                    </button>
                </div>
                <!--end::Submit Button-->

                <!--begin::Forgot Password-->
                <div class="text-center">
                    <a href="#" class="link-primary fs-6 fw-semibold">Lupa Password?</a>
                </div>
                <!--end::Forgot Password-->
            </form>
            <!--end::Form-->

            <!--begin::Demo Accounts-->
            <div class="demo-box">
                <div class="demo-title">Akun Demo:</div>
                <div class="demo-item">
                    <span>🎓</span>
                    <span>Mahasiswa: ahmad.fauzi@student.ac.id</span>
                </div>
                <div class="demo-item">
                    <span>👨‍🏫</span>
                    <span>Dosen: budi.santoso@university.ac.id</span>
                </div>
                <div class="demo-item">
                    <span>⚙️</span>
                    <span>Admin: admin@university.ac.id</span>
                </div>
                <div class="demo-item demo-divider">
                    <span>🔑</span>
                    <span>Password: password</span>
                </div>
            </div>
            <!--end::Demo Accounts-->
        </div>
    </div>

    <!--begin::Help Button-->
    <button class="help-button" onclick="alert('Butuh bantuan? Hubungi admin@university.ac.id')">
        ?
    </button>
    <!--end::Help Button-->

    <!--begin::Javascript-->
    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
    <!--end::Javascript-->
</body>
</html>

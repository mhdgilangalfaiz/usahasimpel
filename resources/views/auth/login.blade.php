<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UsahaSimpel — Masuk</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@300;400;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --green: #00C896;
            --blue: #0072FF;
            --grad: linear-gradient(135deg, #00C896 0%, #0072FF 100%);
            --grad-soft: linear-gradient(135deg, rgba(0, 200, 150, 0.12) 0%, rgba(0, 114, 255, 0.12) 100%);
            --dark: #0A0F1E;
            --dark2: #111827;
            --card: #161D2F;
            --text: #E8EDF5;
            --muted: #7A8BA0;
            --border: rgba(255, 255, 255, 0.07);
            --input-bg: rgba(255, 255, 255, 0.05);
            --input-border: rgba(255, 255, 255, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--dark);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            overflow: hidden;
        }

        /* Left Panel */
        .auth-left {
            flex: 1;
            background: var(--grad);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            position: relative;
            overflow: hidden;
        }

        .auth-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.06'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .left-content {
            position: relative;
            z-index: 1;
            text-align: center;
        }

        .left-logo {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: 800;
            color: white;
            margin: 0 auto 2rem;
            backdrop-filter: blur(10px);
        }

        .left-title {
            font-family: 'Sora', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1rem;
            line-height: 1.3;
        }

        .left-desc {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.95rem;
            line-height: 1.7;
            max-width: 320px;
        }

        .left-stats {
            display: flex;
            gap: 2rem;
            margin-top: 3rem;
            justify-content: center;
        }

        .left-stat-num {
            font-family: 'Sora', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
        }

        .left-stat-label {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.7);
            margin-top: 0.2rem;
        }

        /* Right Panel */
        .auth-right {
            width: 480px;
            background: var(--dark);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 2.5rem;
            position: relative;
            overflow-y: auto;
        }

        .bg-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.08;
            pointer-events: none;
        }

        .blob-1 {
            width: 300px;
            height: 300px;
            background: var(--blue);
            top: -50px;
            right: -50px;
        }

        .blob-2 {
            width: 250px;
            height: 250px;
            background: var(--green);
            bottom: -50px;
            left: -50px;
        }

        .auth-form-wrap {
            width: 100%;
            position: relative;
            z-index: 1;
        }

        .auth-title {
            font-family: 'Sora', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.4rem;
        }

        .auth-subtitle {
            color: var(--muted);
            font-size: 0.9rem;
            margin-bottom: 2.5rem;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .form-input {
            width: 100%;
            background: var(--input-bg);
            border: 1.5px solid var(--input-border);
            border-radius: 12px;
            padding: 0.85rem 1rem;
            color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.9rem;
            transition: border-color 0.2s;
            outline: none;
        }

        .form-input:focus {
            border-color: var(--green);
        }

        .form-input::placeholder {
            color: var(--muted);
        }

        .form-error {
            font-size: 0.8rem;
            color: #ff6b6b;
            margin-top: 0.4rem;
        }

        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            color: var(--muted);
            cursor: pointer;
        }

        .remember-me input {
            accent-color: var(--green);
        }

        .forgot-link {
            font-size: 0.85rem;
            color: var(--green);
            text-decoration: none;
            font-weight: 600;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        .btn-submit {
            width: 100%;
            background: var(--grad);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 0.9rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 20px rgba(0, 200, 150, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 200, 150, 0.4);
        }

        .auth-divider {
            text-align: center;
            color: var(--muted);
            font-size: 0.85rem;
            margin: 1.5rem 0;
            position: relative;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 40%;
            height: 1px;
            background: var(--border);
        }

        .auth-divider::before {
            left: 0;
        }

        .auth-divider::after {
            right: 0;
        }

        .auth-link {
            text-align: center;
            font-size: 0.88rem;
            color: var(--muted);
        }

        .auth-link a {
            color: var(--green);
            text-decoration: none;
            font-weight: 600;
        }

        .auth-link a:hover {
            text-decoration: underline;
        }

        .alert {
            border-radius: 12px;
            padding: 0.9rem 1rem;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }

        .alert-error {
            background: rgba(255, 107, 107, 0.1);
            border: 1px solid rgba(255, 107, 107, 0.3);
            color: #ff6b6b;
        }

        .alert-success {
            background: rgba(0, 200, 150, 0.1);
            border: 1px solid rgba(0, 200, 150, 0.3);
            color: var(--green);
        }

        @media (max-width: 768px) {
            .auth-left {
                display: none;
            }

            .auth-right {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <!-- Left Panel -->
    <div class="auth-left">
        <div class="left-content">
            <div class="left-logo">U</div>
            <h2 class="left-title">Selamat Datang<br>di UsahaSimpel!</h2>
            <p class="left-desc">Platform marketplace UMKM Indonesia. Belanja mudah, usaha makin simpel!</p>
            <div class="left-stats">
                <div>
                    <div class="left-stat-num">10K+</div>
                    <div class="left-stat-label">Produk UMKM</div>
                </div>
                <div>
                    <div class="left-stat-num">5K+</div>
                    <div class="left-stat-label">Penjual Aktif</div>
                </div>
                <div>
                    <div class="left-stat-num">50K+</div>
                    <div class="left-stat-label">Transaksi</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Panel -->
    <div class="auth-right">
        <div class="bg-blob blob-1"></div>
        <div class="bg-blob blob-2"></div>
        <div class="auth-form-wrap">
            <h1 class="auth-title">Masuk Akun</h1>
            <p class="auth-subtitle">Masuk untuk melanjutkan ke UsahaSimpel</p>

            @if ($errors->any())
                <div class="alert alert-error">
                    @foreach ($errors->all() as $error) <div>{{ $error }}</div> @endforeach
                </div>
            @endif
            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-input" placeholder="budi@email.com"
                        value="{{ old('email') }}" required autofocus>
                    @error('email') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-input" placeholder="Password kamu" required>
                    @error('password') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-footer">
                    <label class="remember-me">
                        <input type="checkbox" name="remember"> Ingat saya
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a>
                    @endif
                </div>

                <button type="submit" class="btn-submit">🔑 Masuk Sekarang</button>
            </form>

            <div class="auth-divider">atau</div>
            <div class="auth-link">
                Belum punya akun? <a href="{{ route('register') }}">Daftar gratis</a>
            </div>
        </div>
    </div>
</body>

</html>
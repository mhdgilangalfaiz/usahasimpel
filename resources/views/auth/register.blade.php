<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UsahaSimpel — Daftar Akun</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --green: #00C896;
            --blue: #0072FF;
            --grad: linear-gradient(135deg, #00C896 0%, #0072FF 100%);
            --dark: #0A0F1E;
            --card: #161D2F;
            --input-bg: #1E2740;
            --text: #E8EDF5;
            --muted: #7A8BA0;
            --border: rgba(255,255,255,0.08);
            --error: #FF5B5B;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        html, body {
            min-height: 100%;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--dark);
            color: var(--text);
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-y: auto; /* FIX: allow scroll */
        }

        /* Background blobs */
        .bg-blobs {
            position: fixed; inset: 0; z-index: 0; overflow: hidden; pointer-events: none;
        }

        .blob {
            position: absolute; border-radius: 50%;
            filter: blur(80px); opacity: 0.12;
        }

        .blob-1 { width: 500px; height: 500px; background: var(--green); top: -150px; left: -100px; }
        .blob-2 { width: 400px; height: 400px; background: var(--blue); bottom: -100px; right: -100px; }

        /* Layout */
        .page-wrapper {
            position: relative; z-index: 1;
            display: flex; flex-direction: column;
            align-items: center;
            padding: 2rem 1rem;
            min-height: 100vh;
        }

        /* Logo */
        .logo-area {
            display: flex; align-items: center; gap: 0.6rem;
            text-decoration: none; margin-bottom: 2rem;
        }

        .logo-icon {
            width: 42px; height: 42px;
            background: var(--grad);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; font-weight: 800; color: white;
        }

        .logo-name {
            font-family: 'Sora', sans-serif;
            font-size: 1.3rem; font-weight: 700;
            background: var(--grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Card */
        .auth-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 2rem;
            width: 100%;
            max-width: 520px;
            position: relative;
            overflow: visible; /* FIX: don't clip content */
        }

        .auth-card::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: var(--grad);
            border-radius: 24px 24px 0 0;
        }

        .card-title {
            font-family: 'Sora', sans-serif;
            font-size: 1.6rem; font-weight: 700;
            margin-bottom: 0.4rem;
        }

        .card-subtitle {
            color: var(--muted); font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }

        /* Role selector */
        .role-selector {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 0.8rem; margin-bottom: 1.5rem;
        }

        .role-option {
            border: 2px solid var(--border);
            border-radius: 14px;
            padding: 1rem;
            cursor: pointer;
            transition: all 0.25s;
            text-align: center;
            background: var(--input-bg);
        }

        .role-option:hover {
            border-color: rgba(0,200,150,0.4);
        }

        .role-option.active {
            border-color: var(--green);
            background: rgba(0,200,150,0.08);
        }

        .role-icon { font-size: 1.8rem; margin-bottom: 0.4rem; }
        .role-name { font-size: 0.95rem; font-weight: 700; }
        .role-desc { font-size: 0.75rem; color: var(--muted); margin-top: 0.2rem; }

        /* Form */
        .form-group { margin-bottom: 1rem; }

        .form-row {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 0.8rem;
        }

        label {
            display: block;
            font-size: 0.85rem; font-weight: 600;
            margin-bottom: 0.4rem; color: var(--text);
        }

        input, textarea, select {
            width: 100%;
            background: var(--input-bg);
            border: 1.5px solid var(--border);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            color: var(--text);
            font-family: inherit; font-size: 0.9rem;
            transition: border-color 0.2s;
            outline: none;
        }

        input:focus, textarea:focus, select:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(0,200,150,0.1);
        }

        input::placeholder { color: var(--muted); }

        /* Seller extra fields */
        .seller-fields {
            display: none;
            border-top: 1px solid var(--border);
            padding-top: 1rem;
            margin-top: 0.5rem;
        }

        .seller-fields.show { display: block; }

        .seller-label {
            font-size: 0.75rem; font-weight: 600;
            color: var(--green); text-transform: uppercase;
            letter-spacing: 1px; margin-bottom: 0.8rem;
        }

        /* Submit button */
        .btn-submit {
            width: 100%;
            background: var(--grad);
            color: white; border: none;
            padding: 0.9rem;
            border-radius: 12px;
            font-size: 1rem; font-weight: 700;
            cursor: pointer;
            margin-top: 1.2rem;
            transition: all 0.3s;
            box-shadow: 0 4px 20px rgba(0,200,150,0.25);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0,200,150,0.35);
        }

        /* Login link */
        .login-link {
            text-align: center;
            margin-top: 1.2rem;
            font-size: 0.875rem; color: var(--muted);
        }

        .login-link a {
            color: var(--green); font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover { text-decoration: underline; }

        /* Error messages */
        .error-msg {
            background: rgba(255,91,91,0.1);
            border: 1px solid rgba(255,91,91,0.3);
            border-radius: 10px; padding: 0.8rem 1rem;
            font-size: 0.85rem; color: var(--error);
            margin-bottom: 1rem;
        }

        .field-error {
            font-size: 0.78rem; color: var(--error);
            margin-top: 0.3rem;
        }

        /* ===== MOBILE RESPONSIVE ===== */
        @media (max-width: 600px) {
            .page-wrapper { padding: 1.5rem 1rem; }

            .auth-card {
                padding: 1.5rem;
                border-radius: 20px;
            }

            .card-title { font-size: 1.35rem; }

            .form-row {
                grid-template-columns: 1fr; /* stack on mobile */
            }

            .role-selector {
                grid-template-columns: 1fr 1fr;
                gap: 0.6rem;
            }

            .role-option { padding: 0.8rem 0.5rem; }
            .role-icon { font-size: 1.5rem; }
            .role-name { font-size: 0.85rem; }
            .role-desc { font-size: 0.7rem; }

            .btn-submit { font-size: 0.95rem; }
        }

        @media (max-width: 380px) {
            .role-selector { grid-template-columns: 1fr 1fr; }
            .logo-name { font-size: 1.1rem; }
        }
    </style>
</head>
<body>

<div class="bg-blobs">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
</div>

<div class="page-wrapper">

    <!-- Logo -->
    <a href="{{ route('home') }}" class="logo-area">
        <div class="logo-icon">U</div>
        <span class="logo-name">UsahaSimpel</span>
    </a>

    <!-- Card -->
    <div class="auth-card">
        <h1 class="card-title">Buat Akun Baru</h1>
        <p class="card-subtitle">Bergabung dan mulai perjalanan UMKM-mu</p>

        {{-- Error Messages --}}
        @if ($errors->any())
            <div class="error-msg">
                <ul style="list-style:none;">
                    @foreach ($errors->all() as $error)
                        <li>⚠️ {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf

            {{-- Role Selector --}}
            <div class="role-selector">
                <div class="role-option {{ old('role', request('role')) == 'seller' ? '' : 'active' }}"
                     onclick="selectRole('buyer')">
                    <div class="role-icon">🛍️</div>
                    <div class="role-name">Pembeli</div>
                    <div class="role-desc">Cari & beli produk UMKM</div>
                </div>
                <div class="role-option {{ old('role', request('role')) == 'seller' ? 'active' : '' }}"
                     onclick="selectRole('seller')">
                    <div class="role-icon">🏪</div>
                    <div class="role-name">Penjual</div>
                    <div class="role-desc">Buka & kelola toko</div>
                </div>
            </div>

            <input type="hidden" name="role" id="role-input"
                   value="{{ old('role', request('role') == 'seller' ? 'seller' : 'buyer') }}">

            {{-- Nama --}}
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" placeholder="Nama lengkap kamu"
                       value="{{ old('name') }}" required>
                @error('name')<div class="field-error">{{ $message }}</div>@enderror
            </div>

            {{-- Email & Phone --}}
            <div class="form-row">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="email@kamu.com"
                           value="{{ old('email') }}" required>
                    @error('email')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>No. HP</label>
                    <input type="text" name="phone" placeholder="08xxxxxxxxxx"
                           value="{{ old('phone') }}" required>
                    @error('phone')<div class="field-error">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Password --}}
            <div class="form-row">
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Min. 8 karakter" required>
                    @error('password')<div class="field-error">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
                </div>
            </div>

            {{-- Seller Fields --}}
            <div class="seller-fields {{ old('role', request('role')) == 'seller' ? 'show' : '' }}" id="seller-fields">
                <div class="seller-label">🏪 Informasi Toko</div>

                <div class="form-group">
                    <label>Nama Toko</label>
                    <input type="text" name="store_name" placeholder="Nama toko kamu"
                           value="{{ old('store_name') }}">
                    @error('store_name')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Nomor WhatsApp Toko</label>
                        <input type="text" name="whatsapp_number" placeholder="628xxxxxxxxxx"
                               value="{{ old('whatsapp_number') }}">
                        @error('whatsapp_number')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label>Kota</label>
                        <input type="text" name="store_city" placeholder="Kota toko kamu"
                               value="{{ old('store_city') }}">
                        @error('store_city')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label>Deskripsi Toko <span style="color:var(--muted);font-weight:400">(opsional)</span></label>
                    <textarea name="store_description" rows="2"
                              placeholder="Ceritakan sedikit tentang toko kamu...">{{ old('store_description') }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                Daftar Sekarang →
            </button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </div>
    </div>

</div>

<script>
    function selectRole(role) {
        document.getElementById('role-input').value = role;
        document.querySelectorAll('.role-option').forEach(el => el.classList.remove('active'));
        event.currentTarget.classList.add('active');

        const sellerFields = document.getElementById('seller-fields');
        if (role === 'seller') {
            sellerFields.classList.add('show');
        } else {
            sellerFields.classList.remove('show');
        }
    }
</script>

</body>
</html>
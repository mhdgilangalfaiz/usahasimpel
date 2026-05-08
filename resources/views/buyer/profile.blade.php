<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UsahaSimpel — Profil Saya</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --green:#00C896; --blue:#0072FF;
            --grad:linear-gradient(135deg,#00C896 0%,#0072FF 100%);
            --grad-soft:linear-gradient(135deg,rgba(0,200,150,0.12) 0%,rgba(0,114,255,0.12) 100%);
            --dark:#0A0F1E; --dark2:#111827; --card:#161D2F;
            --text:#E8EDF5; --muted:#7A8BA0; --border:rgba(255,255,255,0.07);
            --input-bg:rgba(255,255,255,0.05); --input-border:rgba(255,255,255,0.1);
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Plus Jakarta Sans',sans-serif; background:var(--dark); color:var(--text); display:flex; min-height:100vh; }
        .sidebar { width:260px; background:var(--dark2); border-right:1px solid var(--border); display:flex; flex-direction:column; position:fixed; top:0; left:0; bottom:0; z-index:50; }
        .sidebar-logo { display:flex; align-items:center; gap:0.6rem; padding:1.5rem; border-bottom:1px solid var(--border); text-decoration:none; }
        .logo-icon { width:36px; height:36px; background:var(--grad); border-radius:10px; display:flex; align-items:center; justify-content:center; font-weight:800; color:white; font-size:1rem; }
        .logo-name { font-family:'Sora',sans-serif; font-size:1.1rem; font-weight:700; background:var(--grad); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
        .sidebar-nav { flex:1; padding:1.5rem 1rem; overflow-y:auto; }
        .nav-section-label { font-size:0.7rem; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:1.5px; padding:0 0.75rem; margin-bottom:0.5rem; margin-top:1rem; }
        .nav-item { display:flex; align-items:center; gap:0.75rem; padding:0.75rem; border-radius:12px; color:var(--muted); text-decoration:none; font-size:0.9rem; font-weight:500; transition:all 0.2s; margin-bottom:0.2rem; }
        .nav-item:hover { background:rgba(255,255,255,0.05); color:var(--text); }
        .nav-item.active { background:var(--grad-soft); color:var(--green); font-weight:600; }
        .nav-icon { font-size:1.1rem; width:24px; text-align:center; }
        .nav-badge { margin-left:auto; background:var(--green); color:white; font-size:0.7rem; font-weight:700; padding:0.15rem 0.5rem; border-radius:50px; }
        .sidebar-footer { padding:1rem; border-top:1px solid var(--border); }
        .user-info { display:flex; align-items:center; gap:0.75rem; padding:0.75rem; border-radius:12px; background:rgba(255,255,255,0.04); }
        .user-avatar { width:38px; height:38px; background:var(--grad); border-radius:10px; display:flex; align-items:center; justify-content:center; font-weight:700; color:white; font-size:0.9rem; }
        .user-name { font-size:0.875rem; font-weight:600; }
        .user-role { font-size:0.75rem; color:var(--green); }
        .main { margin-left:260px; flex:1; display:flex; flex-direction:column; }
        .topbar { background:var(--dark2); border-bottom:1px solid var(--border); padding:1rem 2rem; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:40; }
        .topbar-left h1 { font-family:'Sora',sans-serif; font-size:1.3rem; font-weight:700; }
        .topbar-left p { font-size:0.85rem; color:var(--muted); margin-top:0.1rem; }
        .content { padding:2rem; flex:1; }
        .profile-layout { display:grid; grid-template-columns:300px 1fr; gap:1.5rem; }
        .profile-card { background:var(--card); border:1px solid var(--border); border-radius:18px; padding:2rem; text-align:center; height:fit-content; }
        .profile-big-avatar { width:80px; height:80px; background:var(--grad); border-radius:20px; display:flex; align-items:center; justify-content:center; font-weight:700; color:white; font-size:2rem; margin:0 auto 1rem; }
        .profile-big-name { font-family:'Sora',sans-serif; font-size:1.2rem; font-weight:700; margin-bottom:0.3rem; }
        .profile-big-role { font-size:0.85rem; color:var(--green); font-weight:600; margin-bottom:1.5rem; }
        .profile-stats { display:flex; justify-content:center; gap:1.5rem; padding:1rem 0; border-top:1px solid var(--border); border-bottom:1px solid var(--border); margin-bottom:1.5rem; }
        .profile-stat-num { font-family:'Sora',sans-serif; font-size:1.3rem; font-weight:700; }
        .profile-stat-label { font-size:0.72rem; color:var(--muted); margin-top:0.2rem; }
        .form-card { background:var(--card); border:1px solid var(--border); border-radius:18px; padding:1.5rem; }
        .form-card-title { font-family:'Sora',sans-serif; font-size:1rem; font-weight:700; margin-bottom:1.5rem; padding-bottom:1rem; border-bottom:1px solid var(--border); }
        .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }
        .form-group { margin-bottom:0; }
        .form-group.full { grid-column:1/-1; }
        .form-label { display:block; font-size:0.85rem; font-weight:600; margin-bottom:0.5rem; }
        .form-input { width:100%; background:var(--input-bg); border:1.5px solid var(--input-border); border-radius:12px; padding:0.8rem 1rem; color:var(--text); font-family:'Plus Jakarta Sans',sans-serif; font-size:0.875rem; transition:border-color 0.2s; outline:none; }
        .form-input:focus { border-color:var(--green); }
        .form-input::placeholder { color:var(--muted); }
        .btn-save { background:var(--grad); color:white; border:none; border-radius:12px; padding:0.85rem 2rem; font-family:'Plus Jakarta Sans',sans-serif; font-size:0.95rem; font-weight:700; cursor:pointer; transition:all 0.3s; margin-top:1.5rem; box-shadow:0 4px 20px rgba(0,200,150,0.3); }
        .btn-save:hover { transform:translateY(-2px); box-shadow:0 8px 30px rgba(0,200,150,0.4); }
        .alert-success { background:rgba(0,200,150,0.1); border:1px solid rgba(0,200,150,0.3); color:var(--green); border-radius:12px; padding:0.9rem 1rem; margin-bottom:1.5rem; font-size:0.875rem; }
        @media(max-width:900px){ .profile-layout{ grid-template-columns:1fr; } }
        @media(max-width:768px){ .sidebar{ transform:translateX(-100%); } .main{ margin-left:0; } .form-grid{ grid-template-columns:1fr; } }
    </style>
</head>
<body>
    <aside class="sidebar">
        <a href="{{ route('home') }}" class="sidebar-logo">
            <div class="logo-icon">U</div>
            <span class="logo-name">UsahaSimpel</span>
        </a>
        <nav class="sidebar-nav">
            <div class="nav-section-label">Menu</div>
            <a href="{{ route('buyer.dashboard') }}" class="nav-item"><span class="nav-icon">🏠</span> Beranda</a>
            <a href="{{ route('buyer.products') }}" class="nav-item"><span class="nav-icon">🛍️</span> Jelajahi Produk</a>
            <a href="{{ route('buyer.orders') }}" class="nav-item"><span class="nav-icon">📦</span> Pesanan Saya<span class="nav-badge">3</span></a>
            <a href="{{ route('buyer.wishlist') }}" class="nav-item"><span class="nav-icon">❤️</span> Wishlist</a>
            <a href="{{ route('buyer.reviews') }}" class="nav-item"><span class="nav-icon">⭐</span> Ulasan Saya</a>
            <div class="nav-section-label">Akun</div>
            <a href="{{ route('buyer.profile') }}" class="nav-item active"><span class="nav-icon">👤</span> Profil</a>
            <a href="#" class="nav-item"><span class="nav-icon">🔔</span> Notifikasi<span class="nav-badge">5</span></a>
            <a href="#" class="nav-item"><span class="nav-icon">⚙️</span> Pengaturan</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-item" style="width:100%;background:none;border:none;cursor:pointer;text-align:left;"><span class="nav-icon">🚪</span> Keluar</button>
            </form>
        </nav>
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</div>
                <div>
                    <div class="user-name">{{ auth()->user()->name ?? 'Pengguna' }}</div>
                    <div class="user-role">Pembeli</div>
                </div>
            </div>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <div class="topbar-left">
                <h1>👤 Profil Saya</h1>
                <p>Kelola informasi akun kamu</p>
            </div>
        </header>

        <div class="content">
            @if(session('success'))
                <div class="alert-success">✅ {{ session('success') }}</div>
            @endif

            <div class="profile-layout">
                <!-- Profile Card -->
                <div class="profile-card">
                    <div class="profile-big-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}</div>
                    <div class="profile-big-name">{{ auth()->user()->name ?? 'Pengguna' }}</div>
                    <div class="profile-big-role">✅ Pembeli Terverifikasi</div>
                    <div class="profile-stats">
                        <div>
                            <div class="profile-stat-num">12</div>
                            <div class="profile-stat-label">Pesanan</div>
                        </div>
                        <div>
                            <div class="profile-stat-num">6</div>
                            <div class="profile-stat-label">Ulasan</div>
                        </div>
                        <div>
                            <div class="profile-stat-num">24</div>
                            <div class="profile-stat-label">Wishlist</div>
                        </div>
                    </div>
                    <p style="font-size:0.8rem;color:var(--muted)">Bergabung sejak {{ auth()->user()->created_at?->format('M Y') ?? 'Jan 2025' }}</p>
                </div>

                <!-- Form Card -->
                <div class="form-card">
                    <div class="form-card-title">✏️ Edit Informasi Profil</div>
                    <form method="POST" action="{{ route('buyer.profile.update') }}">
                        @csrf
                        @method('PUT')
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Nama Depan</label>
                                <input type="text" name="first_name" class="form-input" placeholder="Budi" value="{{ auth()->user()->first_name ?? explode(' ', auth()->user()->name ?? '')[0] }}">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Nama Belakang</label>
                                <input type="text" name="last_name" class="form-input" placeholder="Santoso" value="{{ auth()->user()->last_name ?? (explode(' ', auth()->user()->name ?? '') [1] ?? '') }}">
                            </div>
                            <div class="form-group full">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-input" placeholder="budi@email.com" value="{{ auth()->user()->email ?? '' }}">
                            </div>
                            <div class="form-group full">
                                <label class="form-label">Nomor WhatsApp</label>
                                <input type="text" name="phone" class="form-input" placeholder="081234567890" value="{{ auth()->user()->phone ?? '' }}">
                            </div>
                            <div class="form-group full">
                                <label class="form-label">Alamat</label>
                                <input type="text" name="address" class="form-input" placeholder="Jl. Contoh No. 1, Kota" value="{{ auth()->user()->address ?? '' }}">
                            </div>
                        </div>

                        <div style="border-top:1px solid var(--border);margin-top:1.5rem;padding-top:1.5rem;">
                            <div class="form-card-title" style="margin-bottom:1rem;">🔒 Ganti Password</div>
                            <div class="form-grid">
                                <div class="form-group full">
                                    <label class="form-label">Password Lama</label>
                                    <input type="password" name="current_password" class="form-input" placeholder="Password saat ini">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Password Baru</label>
                                    <input type="password" name="password" class="form-input" placeholder="Password baru">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Konfirmasi Password</label>
                                    <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password baru">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn-save">💾 Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

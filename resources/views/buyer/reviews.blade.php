<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UsahaSimpel — Ulasan Saya</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --green:#00C896; --blue:#0072FF;
            --grad:linear-gradient(135deg,#00C896 0%,#0072FF 100%);
            --grad-soft:linear-gradient(135deg,rgba(0,200,150,0.12) 0%,rgba(0,114,255,0.12) 100%);
            --dark:#0A0F1E; --dark2:#111827; --card:#161D2F;
            --text:#E8EDF5; --muted:#7A8BA0; --border:rgba(255,255,255,0.07);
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
        .reviews-list { display:flex; flex-direction:column; gap:1rem; }
        .review-card { background:var(--card); border:1px solid var(--border); border-radius:16px; padding:1.5rem; transition:all 0.2s; }
        .review-card:hover { border-color:rgba(0,200,150,0.2); }
        .review-header { display:flex; align-items:flex-start; gap:1rem; margin-bottom:1rem; }
        .review-product-img { width:56px; height:56px; background:var(--grad-soft); border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.8rem; flex-shrink:0; }
        .review-product-info { flex:1; }
        .review-product-name { font-size:0.95rem; font-weight:600; margin-bottom:0.2rem; }
        .review-store { font-size:0.8rem; color:var(--muted); margin-bottom:0.4rem; }
        .review-stars { display:flex; gap:0.1rem; }
        .star { font-size:1rem; color:#FFC107; }
        .star.empty { color:var(--border); filter:grayscale(1); }
        .review-date { font-size:0.78rem; color:var(--muted); margin-left:auto; }
        .review-text { font-size:0.875rem; color:var(--text); line-height:1.6; padding:1rem; background:rgba(255,255,255,0.03); border-radius:10px; }
        .section-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:1.25rem; }
        .section-title { font-family:'Sora',sans-serif; font-size:1.1rem; font-weight:700; }
        .empty-state { text-align:center; padding:4rem 2rem; color:var(--muted); }
        .empty-icon { font-size:3rem; margin-bottom:1rem; }
        .empty-text { font-size:1rem; font-weight:600; margin-bottom:0.5rem; color:var(--text); }
        .empty-sub { font-size:0.85rem; }
        @media(max-width:768px){ .sidebar{ transform:translateX(-100%); } .main{ margin-left:0; } }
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
            <a href="{{ route('buyer.reviews') }}" class="nav-item active"><span class="nav-icon">⭐</span> Ulasan Saya</a>
            <div class="nav-section-label">Akun</div>
            <a href="{{ route('buyer.profile') }}" class="nav-item"><span class="nav-icon">👤</span> Profil</a>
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
                <h1>⭐ Ulasan Saya</h1>
                <p>Semua ulasan yang pernah kamu berikan</p>
            </div>
        </header>

        <div class="content">
            <div class="section-header">
                <h2 class="section-title">⭐ Riwayat Ulasan</h2>
                <span style="font-size:0.85rem;color:var(--muted)">6 ulasan diberikan</span>
            </div>

            <div class="reviews-list">
                @php
                    $sampleReviews = [
                        ['icon'=>'🎨','product'=>'Batik Tulis Solo','store'=>'Toko Batik Budi','rating'=>5,'date'=>'2 Mei 2026','text'=>'Kualitas batiknya sangat bagus, motifnya halus dan warnanya tidak luntur. Penjual ramah dan pengiriman cepat. Sangat recommended!'],
                        ['icon'=>'🍪','product'=>'Kue Nastar Premium','store'=>'Dapur Ibu Sari','rating'=>5,'date'=>'28 Apr 2026','text'=>'Enak banget! Teksturnya lembut dan isinya padat. Kemasan juga rapi. Sudah pesan 3x dan selalu puas.'],
                        ['icon'=>'🪴','product'=>'Tanaman Hias Monstera','store'=>'Green Garden','rating'=>4,'date'=>'20 Apr 2026','text'=>'Tanamannya sehat dan subur saat datang. Packing sangat aman. Hanya saja pengiriman agak lama, tapi overall oke.'],
                        ['icon'=>'🍵','product'=>'Teh Herbal Jahe Merah','store'=>'Herbal Nusantara','rating'=>4,'date'=>'15 Apr 2026','text'=>'Rasanya enak, aroma jahe merahnya kuat. Cocok untuk menghangatkan badan. Akan beli lagi.'],
                    ];
                @endphp
                @forelse($reviews ?? $sampleReviews as $review)
                    <div class="review-card">
                        <div class="review-header">
                            <div class="review-product-img">{{ $review['icon'] ?? '📦' }}</div>
                            <div class="review-product-info">
                                <div class="review-product-name">{{ $review['product'] ?? $review->product->name }}</div>
                                <div class="review-store">{{ $review['store'] ?? $review->seller->name }}</div>
                                <div class="review-stars">
                                    @for($i=1; $i<=5; $i++)
                                        <span class="star {{ $i <= ($review['rating'] ?? $review->rating) ? '' : 'empty' }}">⭐</span>
                                    @endfor
                                </div>
                            </div>
                            <div class="review-date">{{ $review['date'] ?? $review->created_at->format('d M Y') }}</div>
                        </div>
                        <div class="review-text">{{ $review['text'] ?? $review->comment }}</div>
                    </div>
                @empty
                    <div class="empty-state">
                        <div class="empty-icon">⭐</div>
                        <div class="empty-text">Belum ada ulasan</div>
                        <div class="empty-sub">Beli produk dan berikan ulasanmu untuk membantu penjual lain</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</body>
</html>

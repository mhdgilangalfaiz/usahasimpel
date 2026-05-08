<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UsahaSimpel — Jelajahi Produk</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --green: #00C896; --blue: #0072FF;
            --grad: linear-gradient(135deg, #00C896 0%, #0072FF 100%);
            --grad-soft: linear-gradient(135deg, rgba(0,200,150,0.12) 0%, rgba(0,114,255,0.12) 100%);
            --dark: #0A0F1E; --dark2: #111827; --card: #161D2F;
            --text: #E8EDF5; --muted: #7A8BA0; --border: rgba(255,255,255,0.07);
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
        .search-bar { display:flex; align-items:center; gap:0.75rem; background:rgba(255,255,255,0.05); border:1px solid var(--border); border-radius:12px; padding:0.6rem 1rem; width:300px; }
        .search-bar input { background:none; border:none; outline:none; color:var(--text); font-family:'Plus Jakarta Sans',sans-serif; font-size:0.875rem; width:100%; }
        .search-bar input::placeholder { color:var(--muted); }
        .content { padding:2rem; flex:1; }
        .filter-bar { display:flex; gap:0.75rem; margin-bottom:1.5rem; flex-wrap:wrap; align-items:center; }
        .filter-btn { padding:0.5rem 1.2rem; border-radius:50px; border:1px solid var(--border); background:transparent; color:var(--muted); font-family:'Plus Jakarta Sans',sans-serif; font-size:0.85rem; font-weight:500; cursor:pointer; transition:all 0.2s; }
        .filter-btn:hover, .filter-btn.active { background:var(--grad-soft); border-color:rgba(0,200,150,0.3); color:var(--green); }
        .filter-btn.active { font-weight:600; }
        .products-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:1.25rem; }
        .product-card { background:var(--card); border:1px solid var(--border); border-radius:16px; overflow:hidden; transition:all 0.3s; cursor:pointer; }
        .product-card:hover { transform:translateY(-4px); box-shadow:0 12px 30px rgba(0,0,0,0.3); border-color:rgba(0,200,150,0.2); }
        .product-img { width:100%; height:160px; background:var(--grad-soft); display:flex; align-items:center; justify-content:center; font-size:3.5rem; position:relative; }
        .product-badge { position:absolute; top:10px; left:10px; background:var(--green); color:white; font-size:0.7rem; font-weight:700; padding:0.2rem 0.6rem; border-radius:50px; }
        .product-body { padding:1rem; }
        .product-store { font-size:0.75rem; color:var(--muted); margin-bottom:0.3rem; }
        .product-name { font-size:0.9rem; font-weight:600; margin-bottom:0.4rem; }
        .product-price { font-size:1rem; font-weight:700; color:var(--green); margin-bottom:0.6rem; }
        .product-footer { display:flex; align-items:center; justify-content:space-between; }
        .product-rating { font-size:0.75rem; color:var(--muted); }
        .wa-btn-sm { background:linear-gradient(135deg,#25D366,#128C7E); color:white; border:none; border-radius:8px; padding:0.4rem 0.75rem; font-size:0.75rem; font-weight:600; cursor:pointer; display:flex; align-items:center; gap:0.3rem; text-decoration:none; }
        .section-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:1.25rem; }
        .section-title { font-family:'Sora',sans-serif; font-size:1.1rem; font-weight:700; }
        @media(max-width:1200px){ .products-grid{ grid-template-columns:repeat(2,1fr); } }
        @media(max-width:768px){ .sidebar{ transform:translateX(-100%); } .main{ margin-left:0; } .search-bar{ display:none; } }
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
            <a href="{{ route('buyer.products') }}" class="nav-item active"><span class="nav-icon">🛍️</span> Jelajahi Produk</a>
            <a href="{{ route('buyer.orders') }}" class="nav-item"><span class="nav-icon">📦</span> Pesanan Saya<span class="nav-badge">3</span></a>
            <a href="{{ route('buyer.wishlist') }}" class="nav-item"><span class="nav-icon">❤️</span> Wishlist</a>
            <a href="{{ route('buyer.reviews') }}" class="nav-item"><span class="nav-icon">⭐</span> Ulasan Saya</a>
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
                <h1>🛍️ Jelajahi Produk</h1>
                <p>Temukan produk UMKM terbaik pilihan kamu</p>
            </div>
            <div class="search-bar">
                <span>🔍</span>
                <input type="text" placeholder="Cari produk, toko...">
            </div>
        </header>

        <div class="content">
            <div class="filter-bar">
                <button class="filter-btn active">Semua</button>
                <button class="filter-btn">Makanan & Minuman</button>
                <button class="filter-btn">Fashion</button>
                <button class="filter-btn">Kerajinan</button>
                <button class="filter-btn">Tanaman</button>
                <button class="filter-btn">Lainnya</button>
            </div>

            <div class="section-header">
                <h2 class="section-title">🔥 Semua Produk</h2>
                <span style="font-size:0.85rem;color:var(--muted)">Menampilkan 8 produk</span>
            </div>

            <div class="products-grid">
                @php
                    $allProducts = [
                        ['icon'=>'🎨','name'=>'Batik Tulis Solo','store'=>'Toko Batik Budi','price'=>'Rp 285.000','rating'=>'⭐ 4.9 (120)','wa'=>'6281234567890','badge'=>'Terlaris'],
                        ['icon'=>'👗','name'=>'Batik Cap Mega','store'=>'Toko Batik Budi','price'=>'Rp 145.000','rating'=>'⭐ 4.7 (85)','wa'=>'6281234567890','badge'=>null],
                        ['icon'=>'🪴','name'=>'Tanaman Hias Monstera','store'=>'Green Garden','price'=>'Rp 75.000','rating'=>'⭐ 4.8 (200)','wa'=>'6289876543210','badge'=>'Baru'],
                        ['icon'=>'🍪','name'=>'Kue Nastar Premium','store'=>'Dapur Ibu Sari','price'=>'Rp 55.000','rating'=>'⭐ 5.0 (310)','wa'=>'6281122334455','badge'=>'Terlaris'],
                        ['icon'=>'🍵','name'=>'Teh Herbal Jahe Merah','store'=>'Herbal Nusantara','price'=>'Rp 35.000','rating'=>'⭐ 4.6 (88)','wa'=>'6281234567891','badge'=>null],
                        ['icon'=>'🧶','name'=>'Tas Anyam Rotan','store'=>'Kerajinan Jaya','price'=>'Rp 125.000','rating'=>'⭐ 4.8 (54)','wa'=>'6281234567892','badge'=>'Baru'],
                        ['icon'=>'🕯️','name'=>'Lilin Aromaterapi','store'=>'Aroma Craft','price'=>'Rp 65.000','rating'=>'⭐ 4.9 (72)','wa'=>'6281234567893','badge'=>null],
                        ['icon'=>'🥜','name'=>'Keripik Tempe Crispy','store'=>'Dapur Ibu Sari','price'=>'Rp 28.000','rating'=>'⭐ 4.7 (190)','wa'=>'6281122334455','badge'=>null],
                    ];
                @endphp
                @foreach($products ?? $allProducts as $product)
                    <div class="product-card">
                        <div class="product-img">
                            {{ $product['icon'] ?? '📦' }}
                            @if(!empty($product['badge']))
                                <span class="product-badge">{{ $product['badge'] }}</span>
                            @endif
                        </div>
                        <div class="product-body">
                            <div class="product-store">{{ $product['store'] ?? 'Toko' }}</div>
                            <div class="product-name">{{ $product['name'] ?? $product->name }}</div>
                            <div class="product-price">{{ $product['price'] ?? 'Rp '.number_format($product->price,0,',','.') }}</div>
                            <div class="product-footer">
                                <span class="product-rating">{{ $product['rating'] ?? '⭐ 4.8' }}</span>
                                <a href="https://wa.me/{{ $product['wa'] ?? '6281234567890' }}" target="_blank" class="wa-btn-sm">💬 Chat</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>

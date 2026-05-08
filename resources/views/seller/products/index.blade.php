<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk Saya — UsahaSimpel</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root { --green:#00C896;--blue:#0072FF;--grad:linear-gradient(135deg,#00C896 0%,#0072FF 100%);--dark:#0A0F1E;--dark2:#111827;--card:#161D2F;--input-bg:#1E2740;--text:#E8EDF5;--muted:#7A8BA0;--border:rgba(255,255,255,0.07); }
        *{margin:0;padding:0;box-sizing:border-box;}
        body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--dark);color:var(--text);display:flex;min-height:100vh;}
        .sidebar{width:240px;background:var(--dark2);border-right:1px solid var(--border);display:flex;flex-direction:column;padding:1.5rem 1rem;position:fixed;top:0;left:0;bottom:0;}
        .sidebar-brand{display:flex;align-items:center;gap:0.6rem;text-decoration:none;margin-bottom:2rem;padding:0 0.5rem;}
        .brand-icon{width:36px;height:36px;background:var(--grad);border-radius:10px;display:flex;align-items:center;justify-content:center;font-weight:800;color:white;}
        .brand-name{font-family:'Sora',sans-serif;font-size:1.1rem;font-weight:700;background:var(--grad);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
        .nav-section{font-size:0.7rem;color:var(--muted);text-transform:uppercase;letter-spacing:1.5px;padding:0 0.5rem;margin-bottom:0.5rem;}
        .nav-item{display:flex;align-items:center;gap:0.7rem;padding:0.7rem 0.8rem;border-radius:10px;text-decoration:none;color:var(--muted);font-size:0.875rem;font-weight:500;transition:all 0.2s;margin-bottom:0.2rem;}
        .nav-item:hover,.nav-item.active{background:rgba(0,200,150,0.1);color:var(--green);}
        .nav-item.active{font-weight:600;}
        .sidebar-footer{margin-top:auto;padding-top:1rem;border-top:1px solid var(--border);}
        .user-info{display:flex;align-items:center;gap:0.6rem;padding:0.6rem;margin-bottom:0.5rem;}
        .user-avatar{width:36px;height:36px;background:var(--grad);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.9rem;color:white;flex-shrink:0;}
        .user-name{font-size:0.85rem;font-weight:600;}
        .user-role{font-size:0.75rem;color:var(--green);}
        .logout-btn{width:100%;padding:0.6rem;border-radius:10px;background:rgba(255,91,91,0.1);border:1px solid rgba(255,91,91,0.2);color:#FF5B5B;font-size:0.85rem;font-weight:600;cursor:pointer;transition:all 0.2s;}
        .logout-btn:hover{background:rgba(255,91,91,0.2);}
        .main{margin-left:240px;flex:1;padding:2rem;}
        .page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:2rem;flex-wrap:wrap;gap:1rem;}
        .page-title{font-family:'Sora',sans-serif;font-size:1.6rem;font-weight:700;}
        .page-subtitle{color:var(--muted);font-size:0.875rem;margin-top:0.2rem;}
        .btn-add{display:flex;align-items:center;gap:0.5rem;background:var(--grad);color:white;border:none;padding:0.7rem 1.4rem;border-radius:10px;font-size:0.875rem;font-weight:600;text-decoration:none;box-shadow:0 4px 15px rgba(0,200,150,0.25);transition:all 0.2s;}
        .btn-add:hover{transform:translateY(-2px);}
        .alert{padding:0.8rem 1rem;border-radius:10px;margin-bottom:1rem;font-size:0.875rem;}
        .alert-success{background:rgba(0,200,150,0.1);border:1px solid rgba(0,200,150,0.3);color:var(--green);}
        .empty-state{text-align:center;padding:4rem 2rem;}
        .empty-icon{font-size:4rem;margin-bottom:1rem;}
        .empty-title{font-size:1.2rem;font-weight:700;margin-bottom:0.5rem;}
        .empty-desc{color:var(--muted);font-size:0.875rem;margin-bottom:1.5rem;}
        .products-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:1.2rem;}
        .product-card{background:var(--card);border:1px solid var(--border);border-radius:16px;overflow:hidden;transition:all 0.3s;}
        .product-card:hover{transform:translateY(-3px);border-color:rgba(0,200,150,0.2);box-shadow:0 10px 30px rgba(0,0,0,0.3);}
        .product-img{width:100%;height:160px;background:rgba(0,200,150,0.08);display:flex;align-items:center;justify-content:center;font-size:3rem;overflow:hidden;}
        .product-img img{width:100%;height:100%;object-fit:cover;}
        .product-body{padding:1rem;}
        .product-category{font-size:0.72rem;color:var(--green);font-weight:600;text-transform:uppercase;letter-spacing:1px;margin-bottom:0.4rem;}
        .product-name{font-size:0.95rem;font-weight:700;margin-bottom:0.3rem;line-height:1.3;}
        .product-price{font-size:1rem;font-weight:700;color:var(--green);margin-bottom:0.6rem;}
        .product-meta{display:flex;gap:0.8rem;margin-bottom:0.8rem;flex-wrap:wrap;}
        .meta-item{font-size:0.75rem;color:var(--muted);}
        .badge{padding:0.2rem 0.6rem;border-radius:50px;font-size:0.72rem;font-weight:600;}
        .badge-active{background:rgba(0,200,150,0.15);color:var(--green);}
        .badge-inactive{background:rgba(255,91,91,0.15);color:#FF5B5B;}
        .product-actions{display:flex;gap:0.5rem;}
        .btn-edit{flex:1;padding:0.5rem;border-radius:8px;background:rgba(0,200,150,0.1);color:var(--green);border:1px solid rgba(0,200,150,0.2);font-size:0.8rem;font-weight:600;text-align:center;text-decoration:none;transition:all 0.2s;}
        .btn-edit:hover{background:rgba(0,200,150,0.2);}
        .btn-delete{padding:0.5rem 0.8rem;border-radius:8px;background:rgba(255,91,91,0.1);color:#FF5B5B;border:1px solid rgba(255,91,91,0.2);font-size:0.8rem;font-weight:600;cursor:pointer;transition:all 0.2s;}
        .btn-delete:hover{background:rgba(255,91,91,0.2);}
        @media(max-width:768px){.sidebar{display:none;}.main{margin-left:0;padding:1rem;}.products-grid{grid-template-columns:1fr 1fr;}}
        @media(max-width:480px){.products-grid{grid-template-columns:1fr;}}
    </style>
</head>
<body>
<aside class="sidebar">
    <a href="{{ route('home') }}" class="sidebar-brand">
        <div class="brand-icon">U</div>
        <span class="brand-name">UsahaSimpel</span>
    </a>
    <div class="nav-section">Menu</div>
    <a href="{{ route('seller.dashboard') }}" class="nav-item">📊 Dashboard</a>
    <a href="{{ route('seller.products.index') }}" class="nav-item active">📦 Produk Saya</a>
    <a href="{{ route('seller.products.create') }}" class="nav-item">➕ Tambah Produk</a>
    <a href="{{ route('seller.orders.index') }}" class="nav-item">🛒 Pesanan Masuk</a>
    <a href="{{ route('seller.profile') }}" class="nav-item">⚙️ Profil Toko</a>
    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            <div>
                <div class="user-name">{{ Auth::user()->name }}</div>
                <div class="user-role">🏪 Penjual</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">🚪 Keluar</button>
        </form>
    </div>
</aside>
<main class="main">
    @if(session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    <div class="page-header">
        <div>
            <h1 class="page-title">Produk Saya</h1>
            <p class="page-subtitle">{{ $products->total() }} produk terdaftar</p>
        </div>
        <a href="{{ route('seller.products.create') }}" class="btn-add">➕ Tambah Produk</a>
    </div>
    @if($products->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">📦</div>
            <div class="empty-title">Belum ada produk</div>
            <div class="empty-desc">Mulai tambahkan produk untuk berjualan di UsahaSimpel</div>
            <a href="{{ route('seller.products.create') }}" class="btn-add" style="display:inline-flex">➕ Tambah Produk Pertama</a>
        </div>
    @else
        <div class="products-grid">
            @foreach($products as $product)
            <div class="product-card">
                <div class="product-img">
                    @if($product->thumbnail)
                        <img src="{{ asset('storage/' . $product->thumbnail) }}" alt="{{ $product->name }}">
                    @else
                        📦
                    @endif
                </div>
                <div class="product-body">
                    <div class="product-category">{{ $product->category->name ?? 'Uncategorized' }}</div>
                    <div class="product-name">{{ $product->name }}</div>
                    <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    <div class="product-meta">
                        <span class="meta-item">📦 Stok: {{ $product->stock }}</span>
                        <span class="meta-item">🛒 Terjual: {{ $product->total_sold }}</span>
                        <span class="badge badge-{{ $product->status }}">{{ ucfirst($product->status) }}</span>
                    </div>
                    <div class="product-actions">
                        <a href="{{ route('seller.products.edit', $product->id) }}" class="btn-edit">✏️ Edit</a>
                        <form method="POST" action="{{ route('seller.products.destroy', $product->id) }}" onsubmit="return confirm('Yakin hapus produk ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-delete">🗑️</button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div style="margin-top:2rem">{{ $products->links() }}</div>
    @endif
</main>
</body>
</html>

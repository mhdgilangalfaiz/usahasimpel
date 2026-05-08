<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UsahaSimpel — Dashboard Pembeli</title>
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
            --card2: #1C2540;
            --text: #E8EDF5;
            --muted: #7A8BA0;
            --border: rgba(255, 255, 255, 0.07);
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
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: var(--dark2);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 50;
            transition: transform 0.3s;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
            text-decoration: none;
        }

        .logo-icon {
            width: 36px;
            height: 36px;
            background: var(--grad);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            color: white;
            font-size: 1rem;
        }

        .logo-name {
            font-family: 'Sora', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            background: var(--grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sidebar-nav {
            flex: 1;
            padding: 1.5rem 1rem;
            overflow-y: auto;
        }

        .nav-section-label {
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 0 0.75rem;
            margin-bottom: 0.5rem;
            margin-top: 1rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem;
            border-radius: 12px;
            color: var(--muted);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s;
            margin-bottom: 0.2rem;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text);
        }

        .nav-item.active {
            background: var(--grad-soft);
            color: var(--green);
            font-weight: 600;
        }

        .nav-item .nav-icon {
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }

        .nav-badge {
            margin-left: auto;
            background: var(--green);
            color: white;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.15rem 0.5rem;
            border-radius: 50px;
        }

        .sidebar-footer {
            padding: 1rem;
            border-top: 1px solid var(--border);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.04);
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            background: var(--grad);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: white;
            font-size: 0.9rem;
        }

        .user-name {
            font-size: 0.875rem;
            font-weight: 600;
        }

        .user-role {
            font-size: 0.75rem;
            color: var(--green);
        }

        /* MAIN */
        .main {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* TOPBAR */
        .topbar {
            background: var(--dark2);
            border-bottom: 1px solid var(--border);
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 40;
        }

        .topbar-left h1 {
            font-family: 'Sora', sans-serif;
            font-size: 1.3rem;
            font-weight: 700;
        }

        .topbar-left p {
            font-size: 0.85rem;
            color: var(--muted);
            margin-top: 0.1rem;
        }

        .search-bar {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 0.6rem 1rem;
            width: 300px;
        }

        .search-bar input {
            background: none;
            border: none;
            outline: none;
            color: var(--text);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.875rem;
            width: 100%;
        }

        .search-bar input::placeholder {
            color: var(--muted);
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .icon-btn {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1rem;
            text-decoration: none;
            color: var(--text);
            transition: all 0.2s;
            position: relative;
        }

        .icon-btn:hover {
            border-color: var(--green);
            color: var(--green);
        }

        .notif-dot {
            position: absolute;
            top: 6px;
            right: 6px;
            width: 8px;
            height: 8px;
            background: var(--green);
            border-radius: 50%;
        }

        /* CONTENT */
        .content {
            padding: 2rem;
            flex: 1;
        }

        /* Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.25rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            border-color: rgba(0, 200, 150, 0.2);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--grad);
        }

        .stat-icon {
            width: 44px;
            height: 44px;
            background: var(--grad-soft);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .stat-num {
            font-family: 'Sora', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
        }

        .stat-label {
            font-size: 0.8rem;
            color: var(--muted);
            margin-top: 0.3rem;
        }

        .stat-change {
            font-size: 0.75rem;
            color: var(--green);
            margin-top: 0.4rem;
            font-weight: 600;
        }

        /* Section header */
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
        }

        .section-title {
            font-family: 'Sora', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
        }

        .view-all {
            font-size: 0.85rem;
            color: var(--green);
            text-decoration: none;
            font-weight: 600;
        }

        .view-all:hover {
            text-decoration: underline;
        }

        /* Products grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.25rem;
            margin-bottom: 2rem;
        }

        .product-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.3);
            border-color: rgba(0, 200, 150, 0.2);
        }

        .product-img {
            width: 100%;
            height: 140px;
            background: var(--grad-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
        }

        .product-body {
            padding: 1rem;
        }

        .product-store {
            font-size: 0.75rem;
            color: var(--muted);
            margin-bottom: 0.3rem;
        }

        .product-name {
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 0.4rem;
        }

        .product-price {
            font-size: 1rem;
            font-weight: 700;
            color: var(--green);
            margin-bottom: 0.6rem;
        }

        .product-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .product-rating {
            font-size: 0.75rem;
            color: var(--muted);
        }

        .wa-btn-sm {
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.4rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            text-decoration: none;
        }

        /* Orders table */
        .orders-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .orders-card-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            padding: 0.9rem 1.5rem;
            text-align: left;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid var(--border);
        }

        td {
            padding: 1rem 1.5rem;
            font-size: 0.875rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.03);
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: rgba(255, 255, 255, 0.02);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.3rem 0.75rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-success {
            background: rgba(0, 200, 150, 0.12);
            color: var(--green);
        }

        .badge-warning {
            background: rgba(255, 193, 7, 0.12);
            color: #FFC107;
        }

        .badge-info {
            background: rgba(0, 114, 255, 0.12);
            color: var(--blue);
        }

        .badge-muted {
            background: rgba(122, 139, 160, 0.12);
            color: var(--muted);
        }

        /* Bottom grid */
        .bottom-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .card-box {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
        }

        .card-box-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border);
        }

        .card-box-body {
            padding: 1.5rem;
        }

        .wishlist-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        }

        .wishlist-item:last-child {
            border-bottom: none;
        }

        .wishlist-img {
            width: 50px;
            height: 50px;
            background: var(--grad-soft);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .wishlist-info {
            flex: 1;
        }

        .wishlist-name {
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 0.2rem;
        }

        .wishlist-price {
            font-size: 0.8rem;
            color: var(--green);
            font-weight: 600;
        }

        .wishlist-action {
            background: var(--grad-soft);
            border: 1px solid rgba(0, 200, 150, 0.2);
            border-radius: 8px;
            padding: 0.4rem 0.75rem;
            font-size: 0.75rem;
            color: var(--green);
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        .store-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
        }

        .store-item:last-child {
            border-bottom: none;
        }

        .store-avatar {
            width: 44px;
            height: 44px;
            background: var(--grad);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: white;
            font-size: 1rem;
        }

        .store-name {
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 0.2rem;
        }

        .store-meta {
            font-size: 0.78rem;
            color: var(--muted);
        }

        .store-rating {
            margin-left: auto;
            font-size: 0.8rem;
            color: #FFC107;
            font-weight: 600;
        }

        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .products-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main {
                margin-left: 0;
            }

            .search-bar {
                display: none;
            }

            .bottom-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <a href="{{ route('home') }}" class="sidebar-logo">
            <div class="logo-icon">U</div>
            <span class="logo-name">UsahaSimpel</span>
        </a>
        <nav class="sidebar-nav">
            <div class="nav-section-label">Menu</div>
            <a href="{{ route('buyer.dashboard') }}" class="nav-item active">
                <span class="nav-icon">🏠</span> Beranda
            </a>
            <a href="{{ route('buyer.products') ?? '#' }}" class="nav-item">
                <span class="nav-icon">🛍️</span> Jelajahi Produk
            </a>
            <a href="{{ route('buyer.orders') ?? '#' }}" class="nav-item">
                <span class="nav-icon">📦</span> Pesanan Saya
                <span class="nav-badge">3</span>
            </a>
            <a href="#" class="nav-item">
                <span class="nav-icon">❤️</span> Wishlist
            </a>
            <a href="#" class="nav-item">
                <span class="nav-icon">⭐</span> Ulasan Saya
            </a>

            <div class="nav-section-label">Akun</div>
            <a href="#" class="nav-item">
                <span class="nav-icon">👤</span> Profil
            </a>
            <a href="#" class="nav-item">
                <span class="nav-icon">🔔</span> Notifikasi
                <span class="nav-badge">5</span>
            </a>
            <a href="#" class="nav-item">
                <span class="nav-icon">⚙️</span> Pengaturan
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-item"
                    style="width:100%;background:none;border:none;cursor:pointer;text-align:left;">
                    <span class="nav-icon">🚪</span> Keluar
                </button>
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

    <!-- MAIN -->
    <div class="main">
        <!-- TOPBAR -->
        <header class="topbar">
            <div class="topbar-left">
                <h1>Selamat Datang, {{ auth()->user()->name ?? 'Pembeli' }}! 👋</h1>
                <p>Temukan produk UMKM terbaik hari ini</p>
            </div>
            <div class="search-bar">
                <span>🔍</span>
                <input type="text" placeholder="Cari produk, toko...">
            </div>
            <div class="topbar-actions">
                <a href="#" class="icon-btn">
                    🔔 <span class="notif-dot"></span>
                </a>
                <a href="#" class="icon-btn">🛒</a>
            </div>
        </header>

        <!-- CONTENT -->
        <div class="content">
            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📦</div>
                    <div class="stat-num">{{ $totalOrders ?? 12 }}</div>
                    <div class="stat-label">Total Pesanan</div>
                    <div class="stat-change">↑ 3 pesanan baru bulan ini</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-num">{{ $completedOrders ?? 8 }}</div>
                    <div class="stat-label">Pesanan Selesai</div>
                    <div class="stat-change">↑ 2 selesai minggu ini</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">❤️</div>
                    <div class="stat-num">{{ $wishlistCount ?? 24 }}</div>
                    <div class="stat-label">Item Wishlist</div>
                    <div class="stat-change">5 toko favorit</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⭐</div>
                    <div class="stat-num">{{ $reviewCount ?? 6 }}</div>
                    <div class="stat-label">Ulasan Diberikan</div>
                    <div class="stat-change">Bantu penjual lain</div>
                </div>
            </div>

            <!-- Produk Rekomendasi -->
            <div class="section-header">
                <h2 class="section-title">🔥 Produk Rekomendasi</h2>
                <a href="#" class="view-all">Lihat semua →</a>
            </div>
            <div class="products-grid">
                @php
                    $sampleProducts = [
                        ['icon' => '🎨', 'name' => 'Batik Tulis Solo', 'store' => 'Toko Batik Budi', 'price' => 'Rp 285.000', 'rating' => '⭐ 4.9 (120)', 'wa' => '6281234567890'],
                        ['icon' => '👗', 'name' => 'Batik Cap Mega', 'store' => 'Toko Batik Budi', 'price' => 'Rp 145.000', 'rating' => '⭐ 4.7 (85)', 'wa' => '6281234567890'],
                        ['icon' => '🪴', 'name' => 'Tanaman Hias Monstera', 'store' => 'Green Garden', 'price' => 'Rp 75.000', 'rating' => '⭐ 4.8 (200)', 'wa' => '6289876543210'],
                        ['icon' => '🍪', 'name' => 'Kue Nastar Premium', 'store' => 'Dapur Ibu Sari', 'price' => 'Rp 55.000', 'rating' => '⭐ 5.0 (310)', 'wa' => '6281122334455'],
                    ];
                @endphp
                @foreach ($products ?? $sampleProducts as $product)
                    <div class="product-card">
                        <div class="product-img">{{ $product['icon'] ?? '📦' }}</div>
                        <div class="product-body">
                            <div class="product-store">{{ $product['store'] ?? ($product->seller->name ?? 'Toko') }}</div>
                            <div class="product-name">{{ $product['name'] ?? $product->name }}</div>
                            <div class="product-price">
                                {{ $product['price'] ?? 'Rp ' . number_format($product->price, 0, ',', '.') }}</div>
                            <div class="product-footer">
                                <span class="product-rating">{{ $product['rating'] ?? '⭐ 4.8' }}</span>
                                <a href="https://wa.me/{{ $product['wa'] ?? '6281234567890' }}" target="_blank"
                                    class="wa-btn-sm">
                                    💬 Chat
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pesanan Terbaru -->
            <div class="section-header">
                <h2 class="section-title">📋 Pesanan Terbaru</h2>
                <a href="#" class="view-all">Lihat semua →</a>
            </div>
            <div class="orders-card">
                <table>
                    <thead>
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Produk</th>
                            <th>Toko</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $sampleOrders = [
                                ['id' => '#ORD-001', 'product' => 'Batik Tulis Solo', 'store' => 'Toko Batik Budi', 'total' => 'Rp 285.000', 'status' => 'selesai'],
                                ['id' => '#ORD-002', 'product' => 'Tanaman Hias Monstera', 'store' => 'Green Garden', 'total' => 'Rp 75.000', 'status' => 'proses'],
                                ['id' => '#ORD-003', 'product' => 'Kue Nastar Premium', 'store' => 'Dapur Ibu Sari', 'total' => 'Rp 110.000', 'status' => 'kirim'],
                                ['id' => '#ORD-004', 'product' => 'Batik Cap Mega', 'store' => 'Toko Batik Budi', 'total' => 'Rp 145.000', 'status' => 'pending'],
                            ];
                        @endphp
                        @foreach ($orders ?? $sampleOrders as $order)
                            <tr>
                                <td><strong>{{ $order['id'] ?? '#ORD-' . $order->id }}</strong></td>
                                <td>{{ $order['product'] ?? $order->product->name }}</td>
                                <td>{{ $order['store'] ?? $order->seller->name }}</td>
                                <td><strong
                                        style="color:var(--green)">{{ $order['total'] ?? 'Rp ' . number_format($order->total, 0, ',', '.') }}</strong>
                                </td>
                                <td>
                                    @php $status = $order['status'] ?? $order->status; @endphp
                                    @if($status === 'selesai')
                                        <span class="badge badge-success">✅ Selesai</span>
                                    @elseif($status === 'proses')
                                        <span class="badge badge-info">⚙️ Diproses</span>
                                    @elseif($status === 'kirim')
                                        <span class="badge badge-warning">🚚 Dikirim</span>
                                    @else
                                        <span class="badge badge-muted">⏳ Pending</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="#"
                                        style="color:var(--green);font-size:0.8rem;font-weight:600;text-decoration:none;">Detail
                                        →</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Bottom Grid -->
            <div class="bottom-grid">
                <!-- Wishlist -->
                <div class="card-box">
                    <div class="card-box-header">
                        <div class="section-header" style="margin-bottom:0">
                            <span class="section-title" style="font-size:1rem">❤️ Wishlist</span>
                            <a href="#" class="view-all">Lihat semua</a>
                        </div>
                    </div>
                    <div class="card-box-body">
                        @php
                            $wishlist = [
                                ['icon' => '🪴', 'name' => 'Tanaman Hias Calathea', 'price' => 'Rp 95.000'],
                                ['icon' => '🎨', 'name' => 'Lukisan Wayang Kulit', 'price' => 'Rp 350.000'],
                                ['icon' => '🍵', 'name' => 'Teh Herbal Jahe Merah', 'price' => 'Rp 35.000'],
                            ];
                        @endphp
                        @foreach ($wishlist as $item)
                            <div class="wishlist-item">
                                <div class="wishlist-img">{{ $item['icon'] }}</div>
                                <div class="wishlist-info">
                                    <div class="wishlist-name">{{ $item['name'] }}</div>
                                    <div class="wishlist-price">{{ $item['price'] }}</div>
                                </div>
                                <a href="#" class="wishlist-action">💬 Chat</a>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Toko Favorit -->
                <div class="card-box">
                    <div class="card-box-header">
                        <div class="section-header" style="margin-bottom:0">
                            <span class="section-title" style="font-size:1rem">🏪 Toko Favorit</span>
                            <a href="#" class="view-all">Lihat semua</a>
                        </div>
                    </div>
                    <div class="card-box-body">
                        @php
                            $stores = [
                                ['initial' => 'B', 'name' => 'Toko Batik Budi', 'meta' => 'Solo, Jawa Tengah', 'rating' => '⭐ 4.9'],
                                ['initial' => 'G', 'name' => 'Green Garden', 'meta' => 'Bandung, Jawa Barat', 'rating' => '⭐ 4.8'],
                                ['initial' => 'D', 'name' => 'Dapur Ibu Sari', 'meta' => 'Yogyakarta', 'rating' => '⭐ 5.0'],
                            ];
                        @endphp
                        @foreach ($stores as $store)
                            <div class="store-item">
                                <div class="store-avatar">{{ $store['initial'] }}</div>
                                <div>
                                    <div class="store-name">{{ $store['name'] }}</div>
                                    <div class="store-meta">{{ $store['meta'] }}</div>
                                </div>
                                <div class="store-rating">{{ $store['rating'] }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
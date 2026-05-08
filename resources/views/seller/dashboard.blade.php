<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjual — UsahaSimpel</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --green: #00C896;
            --blue: #0072FF;
            --grad: linear-gradient(135deg, #00C896 0%, #0072FF 100%);
            --dark: #0A0F1E;
            --dark2: #111827;
            --card: #161D2F;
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

        /* Sidebar */
        .sidebar {
            width: 240px;
            background: var(--dark2);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            padding: 1.5rem 1rem;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            text-decoration: none;
            margin-bottom: 2rem;
            padding: 0 0.5rem;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            background: var(--grad);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            color: white;
        }

        .brand-name {
            font-family: 'Sora', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            background: var(--grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-section {
            font-size: 0.7rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 0 0.5rem;
            margin-bottom: 0.5rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.7rem 0.8rem;
            border-radius: 10px;
            text-decoration: none;
            color: var(--muted);
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s;
            margin-bottom: 0.2rem;
        }

        .nav-item:hover,
        .nav-item.active {
            background: rgba(0, 200, 150, 0.1);
            color: var(--green);
        }

        .nav-item.active {
            font-weight: 600;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid var(--border);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.6rem;
            margin-bottom: 0.5rem;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: var(--grad);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            color: white;
            flex-shrink: 0;
        }

        .user-name {
            font-size: 0.85rem;
            font-weight: 600;
        }

        .user-role {
            font-size: 0.75rem;
            color: var(--green);
        }

        .logout-btn {
            width: 100%;
            padding: 0.6rem;
            border-radius: 10px;
            background: rgba(255, 91, 91, 0.1);
            border: 1px solid rgba(255, 91, 91, 0.2);
            color: #FF5B5B;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
        }

        .logout-btn:hover {
            background: rgba(255, 91, 91, 0.2);
        }

        /* Main */
        .main {
            margin-left: 240px;
            flex: 1;
            padding: 2rem;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .page-title {
            font-family: 'Sora', sans-serif;
            font-size: 1.6rem;
            font-weight: 700;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 0.875rem;
            margin-top: 0.3rem;
        }

        /* Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1.2rem;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--grad);
        }

        .stat-icon {
            font-size: 1.5rem;
            margin-bottom: 0.6rem;
        }

        .stat-value {
            font-family: 'Sora', sans-serif;
            font-size: 1.6rem;
            font-weight: 700;
            background: var(--grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-label {
            font-size: 0.8rem;
            color: var(--muted);
            margin-top: 0.2rem;
        }

        /* Cards */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .content-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1.5rem;
        }

        .content-card-title {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 1.2rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Order list */
        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem 0;
            border-bottom: 1px solid var(--border);
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .order-code {
            font-size: 0.85rem;
            font-weight: 600;
        }

        .order-buyer {
            font-size: 0.78rem;
            color: var(--muted);
        }

        .badge {
            padding: 0.25rem 0.7rem;
            border-radius: 50px;
            font-size: 0.72rem;
            font-weight: 600;
        }

        .badge-pending {
            background: rgba(255, 193, 7, 0.15);
            color: #FFC107;
        }

        .badge-confirmed {
            background: rgba(0, 200, 150, 0.15);
            color: var(--green);
        }

        .badge-shipped {
            background: rgba(0, 114, 255, 0.15);
            color: var(--blue);
        }

        .badge-completed {
            background: rgba(0, 200, 150, 0.2);
            color: var(--green);
        }

        .badge-cancelled {
            background: rgba(255, 91, 91, 0.15);
            color: #FF5B5B;
        }

        /* Product list */
        .product-item {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.7rem 0;
            border-bottom: 1px solid var(--border);
        }

        .product-item:last-child {
            border-bottom: none;
        }

        .product-thumb {
            width: 44px;
            height: 44px;
            background: rgba(0, 200, 150, 0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .product-info {
            flex: 1;
        }

        .product-name-sm {
            font-size: 0.85rem;
            font-weight: 600;
        }

        .product-sold {
            font-size: 0.75rem;
            color: var(--muted);
        }

        .product-price-sm {
            font-size: 0.85rem;
            color: var(--green);
            font-weight: 600;
        }

        /* Quick actions */
        .quick-actions {
            display: flex;
            gap: 0.8rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.2rem;
            border-radius: 10px;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.2s;
        }

        .action-primary {
            background: var(--grad);
            color: white;
            box-shadow: 0 4px 15px rgba(0, 200, 150, 0.25);
        }

        .action-primary:hover {
            transform: translateY(-2px);
        }

        .action-secondary {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text);
            border: 1px solid var(--border);
        }

        .action-secondary:hover {
            background: rgba(255, 255, 255, 0.08);
        }

        /* Alert */
        .alert {
            padding: 0.8rem 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            font-size: 0.875rem;
        }

        .alert-success {
            background: rgba(0, 200, 150, 0.1);
            border: 1px solid rgba(0, 200, 150, 0.3);
            color: var(--green);
        }

        /* Mobile */
        @media(max-width:768px) {
            .sidebar {
                display: none;
            }

            .main {
                margin-left: 0;
                padding: 1rem;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <a href="{{ route('home') }}" class="sidebar-brand">
            <div class="brand-icon">U</div>
            <span class="brand-name">UsahaSimpel</span>
        </a>

        <div class="nav-section">Menu</div>
        <a href="{{ route('seller.dashboard') }}" class="nav-item active">📊 Dashboard</a>
        <a href="{{ route('seller.products.index') }}" class="nav-item">📦 Produk Saya</a>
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

    <!-- Main Content -->
    <main class="main">

        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif

        <div class="page-header">
            <h1 class="page-title">Dashboard Penjual</h1>
            <p class="page-subtitle">Selamat datang, {{ Auth::user()->name }}! 👋</p>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <a href="{{ route('seller.products.create') }}" class="action-btn action-primary">➕ Tambah Produk</a>
            <a href="{{ route('seller.orders.index') }}" class="action-btn action-secondary">🛒 Lihat Pesanan</a>
            <a href="{{ route('seller.profile') }}" class="action-btn action-secondary">⚙️ Edit Toko</a>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <div class="stat-value">{{ $stats['total_products'] }}</div>
                <div class="stat-label">Total Produk</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🛒</div>
                <div class="stat-value">{{ $stats['total_orders'] }}</div>
                <div class="stat-label">Total Pesanan</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⏳</div>
                <div class="stat-value">{{ $stats['pending_orders'] }}</div>
                <div class="stat-label">Menunggu Konfirmasi</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">💰</div>
                <div class="stat-value">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
                <div class="stat-label">Total Pendapatan</div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="content-grid">

            <!-- Recent Orders -->
            <div class="content-card">
                <div class="content-card-title">🛒 Pesanan Terbaru</div>
                @forelse($recentOrders as $order)
                    <div class="order-item">
                        <div>
                            <div class="order-code">{{ $order->order_code }}</div>
                            <div class="order-buyer">{{ $order->buyer->name }}</div>
                        </div>
                        <div style="text-align:right">
                            <div class="badge badge-{{ $order->status }}">{{ $order->status_label }}</div>
                            <div style="font-size:0.78rem;color:var(--green);margin-top:0.2rem;">
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                @empty
                    <p style="color:var(--muted);font-size:0.875rem;text-align:center;padding:1rem">Belum ada pesanan</p>
                @endforelse
            </div>

            <!-- Top Products -->
            <div class="content-card">
                <div class="content-card-title">📦 Produk Terlaris</div>
                @forelse($topProducts as $product)
                    <div class="product-item">
                        <div class="product-thumb">📦</div>
                        <div class="product-info">
                            <div class="product-name-sm">{{ $product->name }}</div>
                            <div class="product-sold">{{ $product->total_sold }} terjual · stok {{ $product->stock }}</div>
                        </div>
                        <div class="product-price-sm">{{ $product->formatted_price }}</div>
                    </div>
                @empty
                    <p style="color:var(--muted);font-size:0.875rem;text-align:center;padding:1rem">Belum ada produk</p>
                @endforelse
            </div>

        </div>
    </main>

</body>

</html>
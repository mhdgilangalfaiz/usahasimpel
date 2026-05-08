<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UsahaSimpel — Belanja Mudah, Usaha Siapel</title>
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
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--dark);
            color: var(--text);
            overflow-x: hidden;
        }

        /* ===== NAVBAR ===== */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(10, 15, 30, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            text-decoration: none;
        }

        .nav-logo {
            width: 36px;
            height: 36px;
            background: var(--grad);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            font-weight: 800;
            color: white;
        }

        .nav-name {
            font-family: 'Sora', sans-serif;
            font-size: 1.2rem;
            font-weight: 700;
            background: var(--grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 2rem;
            list-style: none;
        }

        .nav-links a {
            color: var(--muted);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: var(--text);
        }

        .nav-actions {
            display: flex;
            gap: 0.8rem;
            align-items: center;
        }

        .btn {
            padding: 0.6rem 1.4rem;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }

        .btn-outline {
            border: 1.5px solid rgba(255, 255, 255, 0.2);
            color: var(--text);
            background: transparent;
        }

        .btn-outline:hover {
            border-color: var(--green);
            color: var(--green);
        }

        .btn-primary {
            background: var(--grad);
            color: white;
            border: none;
            box-shadow: 0 4px 20px rgba(0, 200, 150, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 200, 150, 0.4);
        }

        /* ===== HERO ===== */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 8rem 2rem 4rem;
            position: relative;
            overflow: hidden;
        }

        .hero-bg {
            position: absolute;
            inset: 0;
            z-index: 0;
        }

        .hero-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.15;
        }

        .blob-1 {
            width: 600px;
            height: 600px;
            background: var(--green);
            top: -100px;
            left: -100px;
            animation: float 8s ease-in-out infinite;
        }

        .blob-2 {
            width: 500px;
            height: 500px;
            background: var(--blue);
            bottom: -100px;
            right: -100px;
            animation: float 10s ease-in-out infinite reverse;
        }

        @keyframes float {

            0%,
            100% {
                transform: translate(0, 0) scale(1);
            }

            50% {
                transform: translate(30px, -30px) scale(1.05);
            }
        }

        .hero-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            position: relative;
            z-index: 1;
            width: 100%;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(0, 200, 150, 0.1);
            border: 1px solid rgba(0, 200, 150, 0.3);
            padding: 0.4rem 1rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--green);
            margin-bottom: 1.5rem;
        }

        .hero-title {
            font-family: 'Sora', sans-serif;
            font-size: clamp(2.2rem, 4vw, 3.5rem);
            font-weight: 700;
            line-height: 1.15;
            margin-bottom: 1.2rem;
        }

        .hero-title span {
            background: var(--grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-desc {
            color: var(--muted);
            font-size: 1.05rem;
            line-height: 1.7;
            margin-bottom: 2rem;
        }

        .hero-btns {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 3rem;
        }

        .btn-lg {
            padding: 0.85rem 2rem;
            font-size: 1rem;
        }

        .hero-stats {
            display: flex;
            gap: 2rem;
        }

        .stat-item {}

        .stat-num {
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

        /* Hero Visual */
        .hero-visual {
            position: relative;
        }

        .hero-card-main {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .hero-card-main::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--grad);
        }

        .card-store-header {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 1rem;
        }

        .store-avatar {
            width: 44px;
            height: 44px;
            background: var(--grad);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            color: white;
            font-size: 1.1rem;
        }

        .store-info h4 {
            font-size: 0.95rem;
            font-weight: 600;
        }

        .store-info p {
            font-size: 0.8rem;
            color: var(--green);
        }

        .product-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.8rem;
            margin-bottom: 1rem;
        }

        .product-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 0.8rem;
        }

        .product-img {
            width: 100%;
            height: 80px;
            background: var(--grad-soft);
            border-radius: 8px;
            margin-bottom: 0.6rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }

        .product-name {
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 0.2rem;
        }

        .product-price {
            font-size: 0.75rem;
            color: var(--green);
            font-weight: 600;
        }

        .wa-btn {
            width: 100%;
            background: linear-gradient(135deg, #25D366, #128C7E);
            color: white;
            border: none;
            padding: 0.7rem;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        /* Floating cards */
        .float-card {
            position: absolute;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 0.8rem 1rem;
            font-size: 0.8rem;
        }

        .float-card-1 {
            top: -20px;
            right: -20px;
            animation: floatCard 4s ease-in-out infinite;
        }

        .float-card-2 {
            bottom: 30px;
            left: -30px;
            animation: floatCard 5s ease-in-out infinite reverse;
        }

        @keyframes floatCard {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .float-label {
            color: var(--muted);
            font-size: 0.7rem;
            margin-bottom: 0.2rem;
        }

        .float-value {
            font-weight: 700;
            color: var(--green);
        }

        /* ===== FEATURES ===== */
        .section {
            padding: 6rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--green);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 0.8rem;
        }

        .section-title {
            font-family: 'Sora', sans-serif;
            font-size: clamp(1.8rem, 3vw, 2.5rem);
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .section-desc {
            color: var(--muted);
            max-width: 500px;
            line-height: 1.7;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin-top: 3rem;
        }

        .feature-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 2rem;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: rgba(0, 200, 150, 0.3);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            background: var(--grad-soft);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1.2rem;
        }

        .feature-title {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 0.6rem;
        }

        .feature-desc {
            font-size: 0.875rem;
            color: var(--muted);
            line-height: 1.6;
        }

        /* ===== HOW IT WORKS ===== */
        .how-section {
            padding: 6rem 2rem;
            background: linear-gradient(180deg, transparent, rgba(0, 200, 150, 0.03), transparent);
        }

        .how-inner {
            max-width: 1200px;
            margin: 0 auto;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-top: 3rem;
            position: relative;
        }

        .steps-grid::before {
            content: '';
            position: absolute;
            top: 30px;
            left: 12%;
            right: 12%;
            height: 2px;
            background: linear-gradient(90deg, var(--green), var(--blue));
            opacity: 0.3;
        }

        .step-card {
            text-align: center;
            position: relative;
        }

        .step-num {
            width: 60px;
            height: 60px;
            background: var(--grad);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Sora', sans-serif;
            font-size: 1.2rem;
            font-weight: 700;
            color: white;
            margin: 0 auto 1.2rem;
            box-shadow: 0 8px 24px rgba(0, 200, 150, 0.3);
        }

        .step-title {
            font-size: 0.95rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .step-desc {
            font-size: 0.8rem;
            color: var(--muted);
            line-height: 1.6;
        }

        /* ===== CTA ===== */
        .cta-section {
            padding: 6rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .cta-box {
            background: var(--grad);
            border-radius: 28px;
            padding: 4rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-box::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='4'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        .cta-title {
            font-family: 'Sora', sans-serif;
            font-size: clamp(1.8rem, 3vw, 2.5rem);
            font-weight: 700;
            color: white;
            margin-bottom: 1rem;
            position: relative;
        }

        .cta-desc {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1rem;
            margin-bottom: 2.5rem;
            position: relative;
        }

        .cta-btns {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            position: relative;
        }

        .btn-white {
            background: white;
            color: var(--dark);
            font-weight: 700;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .btn-white:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.3);
        }

        .btn-ghost-white {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border: 1.5px solid rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(10px);
        }

        .btn-ghost-white:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        /* ===== FOOTER ===== */
        footer {
            background: var(--dark2);
            border-top: 1px solid var(--border);
            padding: 3rem 2rem 2rem;
        }

        .footer-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .footer-brand {
            font-family: 'Sora', sans-serif;
            font-weight: 700;
            font-size: 1.1rem;
            background: var(--grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .footer-text {
            color: var(--muted);
            font-size: 0.85rem;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .hero-inner {
                grid-template-columns: 1fr;
            }

            .hero-visual {
                display: none;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .steps-grid {
                grid-template-columns: 1fr 1fr;
            }

            .steps-grid::before {
                display: none;
            }

            .nav-links {
                display: none;
            }

            .cta-box {
                padding: 2.5rem 1.5rem;
            }
        }

        /* Scroll animation */
        .fade-up {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .fade-up.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav>
        <a href="{{ route('home') }}" class="nav-brand">
            <div class="nav-logo">U</div>
            <span class="nav-name">UsahaSimpel</span>
        </a>
        <ul class="nav-links">
            <li><a href="#fitur">Fitur</a></li>
            <li><a href="#cara-kerja">Cara Kerja</a></li>
            <li><a href="#bergabung">Bergabung</a></li>
        </ul>
        <div class="nav-actions">
            <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
            <a href="{{ route('register') }}" class="btn btn-primary">Daftar Gratis</a>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="hero-bg">
            <div class="hero-blob blob-1"></div>
            <div class="hero-blob blob-2"></div>
        </div>
        <div class="hero-inner">
            <div class="hero-content">
                <div class="hero-badge">
                    🚀 Platform UMKM Indonesia #1
                </div>
                <h1 class="hero-title">
                    Belanja Mudah,<br>
                    <span>Usaha Makin</span><br>
                    Siapel!
                </h1>
                <p class="hero-desc">
                    Temukan ribuan produk UMKM lokal berkualitas. Transaksi langsung via WhatsApp — cepat, aman, dan
                    terpercaya.
                </p>
                <div class="hero-btns">
                    <a href="{{ route('register') }}?role=buyer&mode=register" class="btn btn-primary btn-lg">
                        🛍️ Mulai Belanja
                    </a>
                    <a href="{{ route('register') }}?role=seller&mode=register" class="btn btn-outline btn-lg">
                        🏪 Buka Toko
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-num">10K+</div>
                        <div class="stat-label">Produk UMKM</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-num">5K+</div>
                        <div class="stat-label">Penjual Aktif</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-num">50K+</div>
                        <div class="stat-label">Transaksi</div>
                    </div>
                </div>
            </div>

            <!-- Hero Visual -->
            <div class="hero-visual">
                <div class="float-card float-card-1">
                    <div class="float-label">Pesanan Baru</div>
                    <div class="float-value">+Rp 245.000</div>
                </div>
                <div class="hero-card-main">
                    <div class="card-store-header">
                        <div class="store-avatar">B</div>
                        <div class="store-info">
                            <h4>Toko Batik Budi</h4>
                            <p>⭐ 4.9 · Solo, Jawa Tengah</p>
                        </div>
                    </div>
                    <div class="product-grid">
                        <div class="product-card">
                            <div class="product-img">🎨</div>
                            <div class="product-name">Batik Tulis Solo</div>
                            <div class="product-price">Rp 285.000</div>
                        </div>
                        <div class="product-card">
                            <div class="product-img">👗</div>
                            <div class="product-name">Batik Cap Mega</div>
                            <div class="product-price">Rp 145.000</div>
                        </div>
                    </div>
                    <button class="wa-btn">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
                        </svg>
                        Chat via WhatsApp
                    </button>
                </div>
                <div class="float-card float-card-2">
                    <div class="float-label">Rating Toko</div>
                    <div class="float-value">⭐ 4.9/5.0</div>
                </div>
            </div>
        </div>
    </section>

    <!-- FITUR -->
    <section id="fitur">
        <div class="section">
            <div class="fade-up">
                <div class="section-label">Kenapa UsahaSimpel?</div>
                <h2 class="section-title">Semua yang kamu butuhkan<br>ada di sini</h2>
                <p class="section-desc">Platform marketplace khusus UMKM dengan fitur lengkap dan transaksi langsung via
                    WhatsApp.</p>
            </div>
            <div class="features-grid">
                <div class="feature-card fade-up">
                    <div class="feature-icon">💬</div>
                    <h3 class="feature-title">Transaksi via WhatsApp</h3>
                    <p class="feature-desc">Hubungi penjual langsung via WhatsApp. Negosiasi, tanya stok, dan konfirmasi
                        pesanan jadi lebih mudah.</p>
                </div>
                <div class="feature-card fade-up">
                    <div class="feature-icon">🏪</div>
                    <h3 class="feature-title">Toko Online Gratis</h3>
                    <p class="feature-desc">Buka toko online gratis tanpa biaya. Upload produk, atur harga, dan kelola
                        pesanan dengan mudah.</p>
                </div>
                <div class="feature-card fade-up">
                    <div class="feature-icon">🔒</div>
                    <h3 class="feature-title">Aman & Terpercaya</h3>
                    <p class="feature-desc">Sistem verifikasi penjual dan ulasan pembeli memastikan setiap transaksi
                        aman dan terpercaya.</p>
                </div>
                <div class="feature-card fade-up">
                    <div class="feature-icon">📦</div>
                    <h3 class="feature-title">Kelola Produk Mudah</h3>
                    <p class="feature-desc">Dashboard penjual yang intuitif. Tambah, edit, dan hapus produk kapan saja
                        dan di mana saja.</p>
                </div>
                <div class="feature-card fade-up">
                    <div class="feature-icon">📊</div>
                    <h3 class="feature-title">Pantau Pesanan</h3>
                    <p class="feature-desc">Lacak status pesanan secara real-time. Pembeli dan penjual bisa memantau
                        setiap tahap pengiriman.</p>
                </div>
                <div class="feature-card fade-up">
                    <div class="feature-icon">⭐</div>
                    <h3 class="feature-title">Sistem Ulasan</h3>
                    <p class="feature-desc">Rating dan ulasan membantu pembeli menemukan produk terbaik dan penjual
                        meningkatkan kualitas.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CARA KERJA -->
    <section id="cara-kerja" class="how-section">
        <div class="how-inner">
            <div class="fade-up" style="text-align:center;">
                <div class="section-label">Cara Kerja</div>
                <h2 class="section-title">Mulai dalam 4 langkah mudah</h2>
            </div>
            <div class="steps-grid">
                <div class="step-card fade-up">
                    <div class="step-num">1</div>
                    <h3 class="step-title">Daftar Akun</h3>
                    <p class="step-desc">Buat akun sebagai pembeli atau penjual. Gratis dan cepat, hanya butuh 1 menit.
                    </p>
                </div>
                <div class="step-card fade-up">
                    <div class="step-num">2</div>
                    <h3 class="step-title">Temukan Produk</h3>
                    <p class="step-desc">Jelajahi ribuan produk UMKM lokal berkualitas dari seluruh Indonesia.</p>
                </div>
                <div class="step-card fade-up">
                    <div class="step-num">3</div>
                    <h3 class="step-title">Chat Penjual</h3>
                    <p class="step-desc">Hubungi penjual langsung via WhatsApp untuk negosiasi dan konfirmasi pesanan.
                    </p>
                </div>
                <div class="step-card fade-up">
                    <div class="step-num">4</div>
                    <h3 class="step-title">Terima Produk</h3>
                    <p class="step-desc">Produk dikirim ke rumah kamu. Berikan ulasan untuk membantu pembeli lain.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section id="bergabung" class="cta-section">
        <div class="cta-box fade-up">
            <h2 class="cta-title">Siap bergabung dengan<br>UsahaSimpel?</h2>
            <p class="cta-desc">Daftar sekarang dan mulai belanja atau jualan produk UMKM lokal Indonesia.</p>
            <div class="cta-btns">
                <a href="{{ route('register') }}?role=buyer&mode=register" class="btn btn-white btn-lg">
                    🛍️ Daftar sebagai Pembeli
                </a>
                <a href="{{ route('register') }}?role=seller&mode=register" class="btn btn-ghost-white btn-lg">
                    🏪 Daftar sebagai Penjual
                </a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="footer-inner">
            <div class="footer-brand">UsahaSimpel</div>
            <div class="footer-text">© 2026 UsahaSimpel. Platform UMKM Indonesia.</div>
            <div class="footer-text">Belanja Mudah, Usaha Siapel 🚀</div>
        </div>
    </footer>

    <script>
        // Scroll animation
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
    </script>

</body>

</html>
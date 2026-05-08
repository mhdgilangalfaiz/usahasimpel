<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UsahaSimpel — Pesanan Saya</title>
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
        .tab-bar { display:flex; gap:0.5rem; margin-bottom:1.5rem; background:var(--card); border-radius:12px; padding:0.4rem; width:fit-content; }
        .tab-btn { padding:0.5rem 1.2rem; border-radius:8px; border:none; background:transparent; color:var(--muted); font-family:'Plus Jakarta Sans',sans-serif; font-size:0.85rem; font-weight:500; cursor:pointer; transition:all 0.2s; }
        .tab-btn.active { background:var(--grad); color:white; font-weight:600; }
        .orders-card { background:var(--card); border:1px solid var(--border); border-radius:18px; overflow:hidden; }
        table { width:100%; border-collapse:collapse; }
        th { padding:0.9rem 1.5rem; text-align:left; font-size:0.78rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:0.5px; border-bottom:1px solid var(--border); }
        td { padding:1rem 1.5rem; font-size:0.875rem; border-bottom:1px solid rgba(255,255,255,0.03); }
        tr:last-child td { border-bottom:none; }
        tr:hover td { background:rgba(255,255,255,0.02); }
        .badge { display:inline-flex; align-items:center; gap:0.3rem; padding:0.3rem 0.75rem; border-radius:50px; font-size:0.75rem; font-weight:600; }
        .badge-success { background:rgba(0,200,150,0.12); color:var(--green); }
        .badge-warning { background:rgba(255,193,7,0.12); color:#FFC107; }
        .badge-info { background:rgba(0,114,255,0.12); color:var(--blue); }
        .badge-muted { background:rgba(122,139,160,0.12); color:var(--muted); }
        .action-btns { display:flex; gap:0.5rem; }
        .btn-detail { background:var(--grad-soft); border:1px solid rgba(0,200,150,0.2); border-radius:8px; padding:0.35rem 0.75rem; font-size:0.78rem; color:var(--green); font-weight:600; cursor:pointer; text-decoration:none; }
        .btn-cancel { background:rgba(255,107,107,0.1); border:1px solid rgba(255,107,107,0.2); border-radius:8px; padding:0.35rem 0.75rem; font-size:0.78rem; color:#ff6b6b; font-weight:600; cursor:pointer; text-decoration:none; }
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
            <a href="{{ route('buyer.orders') }}" class="nav-item active"><span class="nav-icon">📦</span> Pesanan Saya<span class="nav-badge">3</span></a>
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
                <h1>📦 Pesanan Saya</h1>
                <p>Pantau semua pesanan kamu di sini</p>
            </div>
        </header>

        <div class="content">
            <div class="tab-bar">
                <button class="tab-btn active">Semua</button>
                <button class="tab-btn">Pending</button>
                <button class="tab-btn">Diproses</button>
                <button class="tab-btn">Dikirim</button>
                <button class="tab-btn">Selesai</button>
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
                                ['id'=>'#ORD-001','product'=>'Batik Tulis Solo','store'=>'Toko Batik Budi','total'=>'Rp 285.000','status'=>'selesai'],
                                ['id'=>'#ORD-002','product'=>'Tanaman Hias Monstera','store'=>'Green Garden','total'=>'Rp 75.000','status'=>'proses'],
                                ['id'=>'#ORD-003','product'=>'Kue Nastar Premium','store'=>'Dapur Ibu Sari','total'=>'Rp 110.000','status'=>'kirim'],
                                ['id'=>'#ORD-004','product'=>'Batik Cap Mega','store'=>'Toko Batik Budi','total'=>'Rp 145.000','status'=>'pending'],
                                ['id'=>'#ORD-005','product'=>'Teh Herbal Jahe Merah','store'=>'Herbal Nusantara','total'=>'Rp 35.000','status'=>'selesai'],
                            ];
                        @endphp
                        @forelse($orders ?? $sampleOrders as $order)
                            <tr>
                                <td><strong>{{ $order['id'] ?? '#ORD-'.$order->id }}</strong></td>
                                <td>{{ $order['product'] ?? $order->product->name }}</td>
                                <td>{{ $order['store'] ?? $order->seller->name }}</td>
                                <td><strong style="color:var(--green)">{{ $order['total'] ?? 'Rp '.number_format($order->total,0,',','.') }}</strong></td>
                                <td>
                                    @php $status = $order['status'] ?? $order->status; @endphp
                                    @if($status==='selesai') <span class="badge badge-success">✅ Selesai</span>
                                    @elseif($status==='proses') <span class="badge badge-info">⚙️ Diproses</span>
                                    @elseif($status==='kirim') <span class="badge badge-warning">🚚 Dikirim</span>
                                    @else <span class="badge badge-muted">⏳ Pending</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="#" class="btn-detail">Detail</a>
                                        @if(($order['status'] ?? $order->status) === 'pending')
                                            <a href="#" class="btn-cancel">Batal</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-icon">📭</div>
                                    <div class="empty-text">Belum ada pesanan</div>
                                    <div class="empty-sub">Yuk mulai belanja produk UMKM!</div>
                                </div>
                            </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
            });
        });
    </script>
</body>
</html>

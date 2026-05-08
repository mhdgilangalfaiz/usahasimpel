<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk — UsahaSimpel</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --green: #00C896; --blue: #0072FF;
            --grad: linear-gradient(135deg, #00C896 0%, #0072FF 100%);
            --dark: #0A0F1E; --dark2: #111827; --card: #161D2F;
            --input-bg: #1E2740; --text: #E8EDF5;
            --muted: #7A8BA0; --border: rgba(255,255,255,0.07);
            --error: #FF5B5B;
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Plus Jakarta Sans',sans-serif; background:var(--dark); color:var(--text); display:flex; min-height:100vh; }

        /* Sidebar */
        .sidebar {
            width:240px; background:var(--dark2);
            border-right:1px solid var(--border);
            display:flex; flex-direction:column;
            padding:1.5rem 1rem;
            position:fixed; top:0; left:0; bottom:0;
        }
        .sidebar-brand { display:flex; align-items:center; gap:0.6rem; text-decoration:none; margin-bottom:2rem; padding:0 0.5rem; }
        .brand-icon { width:36px; height:36px; background:var(--grad); border-radius:10px; display:flex; align-items:center; justify-content:center; font-weight:800; color:white; }
        .brand-name { font-family:'Sora',sans-serif; font-size:1.1rem; font-weight:700; background:var(--grad); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
        .nav-section { font-size:0.7rem; color:var(--muted); text-transform:uppercase; letter-spacing:1.5px; padding:0 0.5rem; margin-bottom:0.5rem; }
        .nav-item { display:flex; align-items:center; gap:0.7rem; padding:0.7rem 0.8rem; border-radius:10px; text-decoration:none; color:var(--muted); font-size:0.875rem; font-weight:500; transition:all 0.2s; margin-bottom:0.2rem; }
        .nav-item:hover, .nav-item.active { background:rgba(0,200,150,0.1); color:var(--green); }
        .nav-item.active { font-weight:600; }
        .sidebar-footer { margin-top:auto; padding-top:1rem; border-top:1px solid var(--border); }
        .user-info { display:flex; align-items:center; gap:0.6rem; padding:0.6rem; margin-bottom:0.5rem; }
        .user-avatar { width:36px; height:36px; background:var(--grad); border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.9rem; color:white; flex-shrink:0; }
        .user-name { font-size:0.85rem; font-weight:600; }
        .user-role { font-size:0.75rem; color:var(--green); }
        .logout-btn { width:100%; padding:0.6rem; border-radius:10px; background:rgba(255,91,91,0.1); border:1px solid rgba(255,91,91,0.2); color:#FF5B5B; font-size:0.85rem; font-weight:600; cursor:pointer; transition:all 0.2s; }
        .logout-btn:hover { background:rgba(255,91,91,0.2); }

        /* Main */
        .main { margin-left:240px; flex:1; padding:2rem; max-width:calc(100% - 240px); }

        .page-header { display:flex; align-items:center; gap:1rem; margin-bottom:2rem; }
        .back-btn { display:flex; align-items:center; gap:0.4rem; color:var(--muted); text-decoration:none; font-size:0.875rem; transition:color 0.2s; }
        .back-btn:hover { color:var(--green); }
        .page-title { font-family:'Sora',sans-serif; font-size:1.6rem; font-weight:700; }

        /* Form Layout */
        .form-grid { display:grid; grid-template-columns:1fr 360px; gap:1.5rem; align-items:start; }

        .form-card {
            background:var(--card); border:1px solid var(--border);
            border-radius:16px; padding:1.5rem;
            position:relative; overflow:hidden;
        }

        .form-card::before {
            content:''; position:absolute; top:0; left:0; right:0; height:2px;
            background:var(--grad);
        }

        .form-card-title { font-size:0.95rem; font-weight:700; margin-bottom:1.2rem; color:var(--green); }

        .form-group { margin-bottom:1.2rem; }
        .form-row { display:grid; grid-template-columns:1fr 1fr; gap:1rem; }

        label { display:block; font-size:0.85rem; font-weight:600; margin-bottom:0.4rem; }

        input, textarea, select {
            width:100%; background:var(--input-bg);
            border:1.5px solid var(--border); border-radius:10px;
            padding:0.75rem 1rem; color:var(--text);
            font-family:inherit; font-size:0.9rem;
            transition:border-color 0.2s; outline:none;
        }

        input:focus, textarea:focus, select:focus {
            border-color:var(--green);
            box-shadow:0 0 0 3px rgba(0,200,150,0.1);
        }

        input::placeholder, textarea::placeholder { color:var(--muted); }

        select option { background:var(--dark2); }

        /* Upload area */
        .upload-area {
            border:2px dashed var(--border); border-radius:12px;
            padding:2rem; text-align:center; cursor:pointer;
            transition:all 0.2s; position:relative;
            background:var(--input-bg);
        }

        .upload-area:hover { border-color:var(--green); background:rgba(0,200,150,0.05); }
        .upload-area.dragover { border-color:var(--green); background:rgba(0,200,150,0.08); }

        .upload-icon { font-size:2.5rem; margin-bottom:0.8rem; }
        .upload-text { font-size:0.875rem; color:var(--muted); }
        .upload-text strong { color:var(--green); }
        .upload-input { position:absolute; inset:0; opacity:0; cursor:pointer; }

        .preview-img {
            width:100%; height:180px; object-fit:cover;
            border-radius:10px; display:none;
        }

        /* Additional images */
        .images-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:0.6rem; margin-top:0.8rem; }

        .img-slot {
            aspect-ratio:1; border:2px dashed var(--border);
            border-radius:10px; display:flex; align-items:center;
            justify-content:center; cursor:pointer; background:var(--input-bg);
            font-size:1.5rem; color:var(--muted); transition:all 0.2s;
            position:relative; overflow:hidden;
        }

        .img-slot:hover { border-color:var(--green); color:var(--green); }
        .img-slot input { position:absolute; inset:0; opacity:0; cursor:pointer; }
        .img-slot img { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; display:none; }

        /* Submit */
        .btn-submit {
            width:100%; background:var(--grad); color:white; border:none;
            padding:0.9rem; border-radius:12px; font-size:1rem; font-weight:700;
            cursor:pointer; transition:all 0.3s;
            box-shadow:0 4px 20px rgba(0,200,150,0.25);
        }

        .btn-submit:hover { transform:translateY(-2px); box-shadow:0 8px 30px rgba(0,200,150,0.35); }

        .btn-cancel {
            width:100%; background:transparent; color:var(--muted);
            border:1.5px solid var(--border); padding:0.8rem;
            border-radius:12px; font-size:0.9rem; font-weight:600;
            cursor:pointer; transition:all 0.2s; text-decoration:none;
            display:block; text-align:center; margin-top:0.8rem;
        }

        .btn-cancel:hover { border-color:var(--muted); color:var(--text); }

        /* Price preview */
        .price-preview {
            background:rgba(0,200,150,0.08); border:1px solid rgba(0,200,150,0.2);
            border-radius:10px; padding:0.8rem 1rem;
            font-size:0.85rem; color:var(--green); font-weight:600;
            margin-top:0.5rem; display:none;
        }

        /* Error */
        .error-msg { background:rgba(255,91,91,0.1); border:1px solid rgba(255,91,91,0.3); border-radius:10px; padding:0.8rem 1rem; font-size:0.85rem; color:var(--error); margin-bottom:1rem; }
        .field-error { font-size:0.78rem; color:var(--error); margin-top:0.3rem; }

        /* Mobile */
        @media(max-width:900px) {
            .sidebar { display:none; }
            .main { margin-left:0; max-width:100%; padding:1rem; }
            .form-grid { grid-template-columns:1fr; }
            .form-row { grid-template-columns:1fr; }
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
    <a href="{{ route('seller.dashboard') }}" class="nav-item">📊 Dashboard</a>
    <a href="{{ route('seller.products.index') }}" class="nav-item">📦 Produk Saya</a>
    <a href="{{ route('seller.products.create') }}" class="nav-item active">➕ Tambah Produk</a>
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

<!-- Main -->
<main class="main">
    <div class="page-header">
        <a href="{{ route('seller.products.index') }}" class="back-btn">← Kembali</a>
        <h1 class="page-title">Tambah Produk Baru</h1>
    </div>

    @if ($errors->any())
        <div class="error-msg">
            @foreach ($errors->all() as $error)
                <div>⚠️ {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('seller.products.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-grid">

            <!-- Kiri: Info Produk -->
            <div>
                <!-- Informasi Dasar -->
                <div class="form-card" style="margin-bottom:1.5rem">
                    <div class="form-card-title">📝 Informasi Produk</div>

                    <div class="form-group">
                        <label>Nama Produk *</label>
                        <input type="text" name="name" placeholder="Contoh: Batik Tulis Solo Premium"
                               value="{{ old('name') }}" required>
                        @error('name')<div class="field-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label>Kategori *</label>
                        <select name="category_id" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->icon }} {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="field-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label>Deskripsi Produk *</label>
                        <textarea name="description" rows="4"
                                  placeholder="Deskripsikan produk kamu secara lengkap...">{{ old('description') }}</textarea>
                        @error('description')<div class="field-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                <!-- Harga & Stok -->
                <div class="form-card">
                    <div class="form-card-title">💰 Harga & Stok</div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Harga (Rp) *</label>
                            <input type="number" name="price" placeholder="0"
                                   value="{{ old('price') }}" min="0" required
                                   oninput="updatePrice(this.value)">
                            <div class="price-preview" id="price-preview"></div>
                            @error('price')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label>Stok *</label>
                            <input type="number" name="stock" placeholder="0"
                                   value="{{ old('stock') }}" min="0" required>
                            @error('stock')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Satuan *</label>
                            <select name="unit">
                                <option value="pcs" {{ old('unit') == 'pcs' ? 'selected' : '' }}>Pcs</option>
                                <option value="kg"  {{ old('unit') == 'kg'  ? 'selected' : '' }}>Kg</option>
                                <option value="gram"{{ old('unit') == 'gram'? 'selected' : '' }}>Gram</option>
                                <option value="liter"{{ old('unit') == 'liter'? 'selected' : '' }}>Liter</option>
                                <option value="lusin"{{ old('unit') == 'lusin'? 'selected' : '' }}>Lusin</option>
                                <option value="box" {{ old('unit') == 'box' ? 'selected' : '' }}>Box</option>
                                <option value="meter"{{ old('unit') == 'meter'?'selected' : '' }}>Meter</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Min. Pembelian *</label>
                            <input type="number" name="min_order" placeholder="1"
                                   value="{{ old('min_order', 1) }}" min="1" required>
                            @error('min_order')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kanan: Foto & Submit -->
            <div>
                <!-- Foto Utama -->
                <div class="form-card" style="margin-bottom:1.5rem">
                    <div class="form-card-title">📸 Foto Utama *</div>
                    <div class="upload-area" id="thumbnail-area">
                        <input type="file" name="thumbnail" class="upload-input"
                               accept="image/*" onchange="previewThumbnail(this)" required>
                        <img id="thumbnail-preview" class="preview-img" src="" alt="">
                        <div id="thumbnail-placeholder">
                            <div class="upload-icon">🖼️</div>
                            <div class="upload-text">
                                <strong>Klik untuk upload</strong> atau drag & drop<br>
                                JPG, PNG, WEBP maks. 2MB
                            </div>
                        </div>
                    </div>
                    @error('thumbnail')<div class="field-error">{{ $message }}</div>@enderror
                </div>

                <!-- Foto Tambahan -->
                <div class="form-card" style="margin-bottom:1.5rem">
                    <div class="form-card-title">🖼️ Foto Tambahan <span style="color:var(--muted);font-weight:400">(opsional)</span></div>
                    <div class="images-grid">
                        @for($i = 0; $i < 3; $i++)
                        <div class="img-slot" id="slot-{{ $i }}">
                            <input type="file" name="images[]" accept="image/*"
                                   onchange="previewExtra(this, {{ $i }})">
                            <img id="extra-{{ $i }}" src="" alt="">
                            <span id="icon-{{ $i }}">+</span>
                        </div>
                        @endfor
                    </div>
                </div>

                <!-- Submit -->
                <div class="form-card">
                    <div class="form-card-title">✅ Publikasikan</div>
                    <p style="font-size:0.8rem;color:var(--muted);margin-bottom:1rem;">
                        Produk akan langsung tampil di marketplace setelah disimpan.
                    </p>
                    <button type="submit" class="btn-submit">💾 Simpan Produk</button>
                    <a href="{{ route('seller.products.index') }}" class="btn-cancel">Batal</a>
                </div>
            </div>

        </div>
    </form>
</main>

<script>
    // Preview thumbnail
    function previewThumbnail(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                const preview = document.getElementById('thumbnail-preview');
                const placeholder = document.getElementById('thumbnail-placeholder');
                preview.src = e.target.result;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Preview foto tambahan
    function previewExtra(input, index) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                const img = document.getElementById(`extra-${index}`);
                const icon = document.getElementById(`icon-${index}`);
                img.src = e.target.result;
                img.style.display = 'block';
                icon.style.display = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Format harga
    function updatePrice(val) {
        const preview = document.getElementById('price-preview');
        if (val && val > 0) {
            preview.style.display = 'block';
            preview.textContent = 'Rp ' + parseInt(val).toLocaleString('id-ID');
        } else {
            preview.style.display = 'none';
        }
    }

    // Drag & drop
    const uploadArea = document.getElementById('thumbnail-area');
    uploadArea.addEventListener('dragover', e => { e.preventDefault(); uploadArea.classList.add('dragover'); });
    uploadArea.addEventListener('dragleave', () => uploadArea.classList.remove('dragover'));
    uploadArea.addEventListener('drop', e => {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        const input = uploadArea.querySelector('input');
        input.files = e.dataTransfer.files;
        previewThumbnail(input);
    });
</script>

</body>
</html>

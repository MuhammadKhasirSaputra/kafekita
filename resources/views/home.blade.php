<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kafe Kita - Coffee Shop</title>
    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --coffee-dark: #1a0a00;
            --coffee-brown: #3d1a00;
            --coffee-amber: #d97706;
            --coffee-light: #fef3c7;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fffbf5;
        }
        .font-display {
            font-family: 'Playfair Display', serif;
        }

        /* NAVBAR */
        .navbar-brand span {
            font-family: 'Playfair Display', serif;
            color: var(--coffee-amber);
            font-size: 1.5rem;
        }
        .navbar-custom {
            background-color: var(--coffee-dark);
            border-bottom: 2px solid var(--coffee-amber);
        }
        .navbar-custom .nav-link {
            color: #e7d5c0 !important;
            font-weight: 500;
            transition: color 0.2s;
        }
        .navbar-custom .nav-link:hover {
            color: var(--coffee-amber) !important;
        }
        .btn-login {
            background-color: var(--coffee-amber);
            color: var(--coffee-dark);
            font-weight: 700;
            border-radius: 50px;
            padding: 6px 20px;
            border: none;
        }
        .btn-login:hover {
            background-color: #b45309;
            color: white;
        }

        /* HERO */
        .hero-section {
            background: linear-gradient(135deg, var(--coffee-dark) 0%, #2d1200 50%, #1a0a00 100%);
            min-height: 92vh;
            position: relative;
            overflow: hidden;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(217,119,6,0.15) 0%, transparent 70%);
            border-radius: 50%;
        }
        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(217,119,6,0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        .hero-badge {
            background: rgba(217,119,6,0.2);
            border: 1px solid rgba(217,119,6,0.4);
            color: var(--coffee-amber);
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            display: inline-block;
        }
        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(3rem, 8vw, 5.5rem);
            color: var(--coffee-amber);
            line-height: 1.1;
        }
        .hero-subtitle {
            color: #c4a882;
            font-size: 1.1rem;
            max-width: 500px;
        }
        .btn-hero-primary {
            background: var(--coffee-amber);
            color: var(--coffee-dark);
            font-weight: 700;
            padding: 14px 36px;
            border-radius: 50px;
            border: none;
            font-size: 1rem;
            transition: all 0.3s;
        }
        .btn-hero-primary:hover {
            background: #f59e0b;
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(217,119,6,0.4);
        }
        .btn-hero-outline {
            background: transparent;
            color: #c4a882;
            font-weight: 600;
            padding: 14px 36px;
            border-radius: 50px;
            border: 1px solid rgba(196,168,130,0.4);
            font-size: 1rem;
            transition: all 0.3s;
        }
        .btn-hero-outline:hover {
            border-color: var(--coffee-amber);
            color: var(--coffee-amber);
        }
        .hero-stats {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 2rem;
            margin-top: 2rem;
        }
        .stat-number {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            color: var(--coffee-amber);
            font-weight: 700;
        }
        .stat-label {
            color: #9a7c60;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .hero-image-box {
            position: relative;
            z-index: 2;
        }
        .hero-coffee-card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(217,119,6,0.3);
            border-radius: 24px;
            padding: 2rem;
            backdrop-filter: blur(10px);
        }
        .coffee-emoji-big {
            font-size: 8rem;
            line-height: 1;
            filter: drop-shadow(0 20px 40px rgba(217,119,6,0.3));
        }
        .floating-badge {
            position: absolute;
            background: white;
            border-radius: 16px;
            padding: 12px 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            font-size: 0.8rem;
            font-weight: 600;
        }
        .floating-badge-1 {
            top: -20px;
            right: -20px;
            color: var(--coffee-brown);
        }
        .floating-badge-2 {
            bottom: -20px;
            left: -20px;
            color: var(--coffee-brown);
        }

        /* INFO STRIP */
        .info-strip {
            background: var(--coffee-amber);
        }
        .info-strip-item {
            padding: 1.2rem 0;
            color: var(--coffee-dark);
            font-weight: 600;
        }

        /* MENU SECTION */
        .section-badge {
            background: var(--coffee-light);
            color: var(--coffee-amber);
            font-size: 0.75rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            padding: 6px 16px;
            border-radius: 50px;
            display: inline-block;
            font-weight: 600;
        }
        .section-title {
            font-family: 'Playfair Display', serif;
            color: var(--coffee-dark);
            font-size: 2.5rem;
        }
        .category-pill {
            background: white;
            border: 2px solid #e5e7eb;
            color: #6b7280;
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .category-pill:hover,
        .category-pill.active {
            background: var(--coffee-amber);
            border-color: var(--coffee-amber);
            color: var(--coffee-dark);
            font-weight: 700;
        }
        .menu-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #f0e6d3;
            transition: all 0.3s;
            height: 100%;
        }
        .menu-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(61,26,0,0.12);
            border-color: var(--coffee-amber);
        }
        .menu-card-img {
            height: 180px;
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }
        .menu-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .menu-card-img .emoji-placeholder {
            font-size: 4rem;
        }
        .menu-available-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #10b981;
            color: white;
            font-size: 0.65rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 50px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .menu-card-body {
            padding: 1.2rem;
        }
        .menu-category-tag {
            font-size: 0.7rem;
            color: var(--coffee-amber);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .menu-name {
            font-weight: 700;
            color: var(--coffee-dark);
            font-size: 1rem;
            margin: 4px 0;
        }
        .menu-desc {
            color: #9ca3af;
            font-size: 0.8rem;
            line-height: 1.5;
        }
        .menu-price {
            color: var(--coffee-amber);
            font-weight: 800;
            font-size: 1.1rem;
            font-family: 'Playfair Display', serif;
        }

        /* PROMO SECTION */
        .promo-section {
            background: linear-gradient(135deg, var(--coffee-dark), #2d1200);
            border-radius: 24px;
        }
        .promo-title {
            font-family: 'Playfair Display', serif;
            color: var(--coffee-amber);
            font-size: 2rem;
        }

        /* FOOTER */
        .footer-custom {
            background: var(--coffee-dark);
            border-top: 1px solid rgba(217,119,6,0.3);
        }
        .footer-brand {
            font-family: 'Playfair Display', serif;
            color: var(--coffee-amber);
            font-size: 1.8rem;
        }
    </style>
</head>
<body>

{{-- ===== NAVBAR ===== --}}
<nav class="navbar navbar-expand-lg navbar-custom sticky-top py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="#">
            <span>☕ Kafe Kita</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="bi bi-list text-warning fs-4"></i>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto gap-2">
                <li class="nav-item">
                    <a class="nav-link" href="#menu">Menu</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#tentang">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#kontak">Kontak</a>
                </li>
            </ul>
            <div class="d-flex gap-2">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.laporan') }}" class="btn btn-login">Dashboard</a>
                    @else
                        <a href="{{ route('kasir.index') }}" class="btn btn-login">Kasir</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-login">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

{{-- ===== HERO ===== --}}
<section class="hero-section d-flex align-items-center">
    <div class="container py-5" style="position:relative;z-index:2;">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="hero-badge mb-3 d-inline-block">
                    <i class="bi bi-stars me-1"></i> Premium Coffee Experience
                </span>
                <h1 class="hero-title mb-4">
                    Setiap Tegukan<br>
                    <span style="color:#f59e0b;">Penuh Cerita</span>
                </h1>
                <p class="hero-subtitle mb-4">
                    Nikmati kopi pilihan terbaik dari biji kopi lokal pilihan,
                    disajikan dengan penuh cinta di Kafe Kita.
                </p>
                <div class="d-flex gap-3 flex-wrap mb-5">
                    <a href="#menu" class="btn-hero-primary text-decoration-none">
                        Lihat Menu <i class="bi bi-arrow-down ms-1"></i>
                    </a>
                    <a href="#tentang" class="btn-hero-outline text-decoration-none">
                        Tentang Kami
                    </a>
                </div>
                <div class="hero-stats d-flex gap-5">
                    <div>
                        <div class="stat-number">50+</div>
                        <div class="stat-label">Menu Pilihan</div>
                    </div>
                    <div>
                        <div class="stat-number">5K+</div>
                        <div class="stat-label">Pelanggan Puas</div>
                    </div>
                    <div>
                        <div class="stat-number">3+</div>
                        <div class="stat-label">Tahun Berdiri</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-flex justify-content-center">
                <div class="hero-image-box position-relative" style="width:360px;">
                    <div class="hero-coffee-card text-center">
                        <div class="coffee-emoji-big mb-3">☕</div>
                        <p class="text-warning fw-semibold mb-1" style="font-family:'Playfair Display',serif;font-size:1.3rem;">Cappuccino Special</p>
                        <p style="color:#9a7c60;font-size:0.85rem;">Pilihan terlaris hari ini</p>
                        <div class="d-flex justify-content-center gap-1 mt-2">
                            @for($i=0;$i<5;$i++)
                            <i class="bi bi-star-fill text-warning" style="font-size:0.75rem;"></i>
                            @endfor
                            <span style="color:#9a7c60;font-size:0.75rem;margin-left:4px;">(4.9)</span>
                        </div>
                    </div>
                    <div class="floating-badge floating-badge-1">
                        <i class="bi bi-cup-hot-fill text-warning me-1"></i>
                        Freshly Brewed
                    </div>
                    <div class="floating-badge floating-badge-2">
                        <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                        Jl. Kopi Nikmat No.1
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== INFO STRIP ===== --}}
<div class="info-strip">
    <div class="container">
        <div class="row text-center divide-x">
            <div class="col-md-4">
                <div class="info-strip-item d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-cup-hot fs-5"></i>
                    <span>Kopi Biji Lokal Pilihan</span>
                </div>
            </div>
            <div class="col-md-4 border-start border-end" style="border-color:rgba(0,0,0,0.15)!important;">
                <div class="info-strip-item d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-clock fs-5"></i>
                    <span>Buka Setiap Hari 07.00 – 22.00</span>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-strip-item d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-geo-alt fs-5"></i>
                    <span>Jl. Kopi Nikmat No. 1</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===== MENU SECTION ===== --}}
<section id="menu" class="py-5 mt-3">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-badge mb-3 d-inline-block">Menu Kami</span>
            <h2 class="section-title">Pilihan Menu Favorit</h2>
            <p class="text-muted mt-2">Dari kopi klasik hingga minuman kekinian, semua ada di sini</p>
        </div>

        {{-- Category Filter --}}
        <div class="d-flex gap-2 flex-wrap justify-content-center mb-5">
            <a href="#" class="category-pill active" onclick="filterMenu('semua',this)">Semua</a>
            @foreach($kategoris as $kat)
                @if($kat->menus->where('tersedia',true)->count() > 0)
                <a href="#" class="category-pill" onclick="filterMenu('{{ $kat->id }}',this)">
                    {{ $kat->nama }}
                </a>
                @endif
            @endforeach
        </div>

        {{-- Menu Grid --}}
        <div class="row g-4" id="menuGrid">
            @foreach($kategoris as $kat)
                @foreach($kat->menus->where('tersedia', true) as $menu)
                <div class="col-sm-6 col-lg-3 menu-item" data-kategori="{{ $kat->id }}">
                    <div class="menu-card">
                        <div class="menu-card-img">
                            @if($menu->gambar)
                                <img src="{{ Storage::url($menu->gambar) }}" alt="{{ $menu->nama }}">
                            @else
                                <span class="emoji-placeholder">☕</span>
                            @endif
                            <span class="menu-available-badge">Tersedia</span>
                        </div>
                        <div class="menu-card-body">
                            <div class="menu-category-tag">{{ $kat->nama }}</div>
                            <div class="menu-name">{{ $menu->nama }}</div>
                            <div class="menu-desc mb-3">{{ $menu->deskripsi ?? 'Minuman pilihan berkualitas tinggi' }}</div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="menu-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
                                <div class="d-flex gap-1">
                                    @for($i=0;$i<5;$i++)
                                    <i class="bi bi-star-fill text-warning" style="font-size:0.65rem;"></i>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            @endforeach
        </div>
    </div>
</section>

{{-- ===== PROMO SECTION ===== --}}
<section class="py-5 bg-light" id="tentang">
    <div class="container">
        <div class="promo-section p-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="hero-badge mb-3 d-inline-block">Penawaran Spesial</span>
                    <h2 class="promo-title mb-3">Nikmati Pengalaman<br>Kopi Terbaik Bersama Kami</h2>
                    <p style="color:#c4a882;" class="mb-4">
                        Kafe Kita hadir untuk memberikan pengalaman minum kopi yang tak terlupakan.
                        Dengan biji kopi pilihan langsung dari petani lokal, setiap cangkir
                        menghadirkan cita rasa autentik yang memanjakan lidah.
                    </p>
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <div style="background:rgba(217,119,6,0.15);border:1px solid rgba(217,119,6,0.3);border-radius:12px;padding:16px;">
                                <i class="bi bi-leaf text-warning fs-4"></i>
                                <p class="mb-0 mt-2 text-white fw-semibold" style="font-size:0.85rem;">Bahan Segar</p>
                                <p style="color:#9a7c60;font-size:0.75rem;">Dipilih setiap hari</p>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div style="background:rgba(217,119,6,0.15);border:1px solid rgba(217,119,6,0.3);border-radius:12px;padding:16px;">
                                <i class="bi bi-trophy text-warning fs-4"></i>
                                <p class="mb-0 mt-2 text-white fw-semibold" style="font-size:0.85rem;">Award Winning</p>
                                <p style="color:#9a7c60;font-size:0.75rem;">Barista berpengalaman</p>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div style="background:rgba(217,119,6,0.15);border:1px solid rgba(217,119,6,0.3);border-radius:12px;padding:16px;">
                                <i class="bi bi-heart text-warning fs-4"></i>
                                <p class="mb-0 mt-2 text-white fw-semibold" style="font-size:0.85rem;">Dibuat dengan Cinta</p>
                                <p style="color:#9a7c60;font-size:0.75rem;">Setiap cangkir spesial</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <div style="font-size:7rem;line-height:1;">☕</div>
                    <p style="color:var(--coffee-amber);font-family:'Playfair Display',serif;font-size:1.2rem;" class="mt-3">
                        "Kopi yang baik dimulai dari biji yang baik"
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== KONTAK / FOOTER ===== --}}
<footer class="footer-custom pt-5 pb-4" id="kontak">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-lg-4">
                <div class="footer-brand mb-2">☕ Kafe Kita</div>
                <p style="color:#9a7c60;font-size:0.9rem;line-height:1.7;">
                    Tempat berkumpul yang nyaman dengan kopi berkualitas
                    dan suasana yang hangat untuk semua kalangan.
                </p>
                <div class="d-flex gap-3 mt-3">
                    <a href="#" style="color:#9a7c60;" class="fs-5"><i class="bi bi-instagram"></i></a>
                    <a href="#" style="color:#9a7c60;" class="fs-5"><i class="bi bi-facebook"></i></a>
                    <a href="#" style="color:#9a7c60;" class="fs-5"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-6">
                <p style="color:#e7d5c0;font-weight:600;margin-bottom:12px;">Menu</p>
                @foreach($kategoris->take(4) as $kat)
                <p class="mb-1"><a href="#menu" style="color:#9a7c60;text-decoration:none;font-size:0.85rem;">{{ $kat->nama }}</a></p>
                @endforeach
            </div>
            <div class="col-lg-3 col-6">
                <p style="color:#e7d5c0;font-weight:600;margin-bottom:12px;">Jam Operasional</p>
                <p style="color:#9a7c60;font-size:0.85rem;" class="mb-1">Senin – Jumat</p>
                <p style="color:var(--coffee-amber);font-size:0.85rem;font-weight:600;" class="mb-3">07.00 – 22.00 WIB</p>
                <p style="color:#9a7c60;font-size:0.85rem;" class="mb-1">Sabtu – Minggu</p>
                <p style="color:var(--coffee-amber);font-size:0.85rem;font-weight:600;">08.00 – 23.00 WIB</p>
            </div>
            <div class="col-lg-3">
                <p style="color:#e7d5c0;font-weight:600;margin-bottom:12px;">Kontak</p>
                <p style="color:#9a7c60;font-size:0.85rem;" class="mb-2">
                    <i class="bi bi-geo-alt me-2 text-warning"></i>
                    Jl. Kopi Nikmat No. 1
                </p>
                <p style="color:#9a7c60;font-size:0.85rem;" class="mb-2">
                    <i class="bi bi-telephone me-2 text-warning"></i>
                    (021) 123-4567
                </p>
                <p style="color:#9a7c60;font-size:0.85rem;">
                    <i class="bi bi-envelope me-2 text-warning"></i>
                    hello@kafekita.com
                </p>
            </div>
        </div>
        <hr style="border-color:rgba(217,119,6,0.2);">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <p style="color:#6b5a4e;font-size:0.8rem;" class="mb-0">
                © {{ date('Y') }} Kafe Kita. All rights reserved.
            </p>
            <p style="color:#6b5a4e;font-size:0.8rem;" class="mb-0">
                Made with <i class="bi bi-heart-fill text-warning"></i> for coffee lovers
            </p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function filterMenu(id, el) {
    event.preventDefault();
    document.querySelectorAll('.menu-item').forEach(item => {
        item.style.display = (id === 'semua' || item.dataset.kategori == id) ? 'block' : 'none';
    });
    document.querySelectorAll('.category-pill').forEach(p => p.classList.remove('active'));
    el.classList.add('active');
}
</script>
</body>
</html>
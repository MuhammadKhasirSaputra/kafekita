@extends('layouts.app')

@section('content')

{{-- ── Snap.js Midtrans ─────────────────────────────────────────────────────── --}}
<script src="{{ config('midtrans.snap_url') }}"
        data-client-key="{{ config('midtrans.client_key') }}"></script>

<style>
    :root {
        --coffee-dark: #1a0a00;
        --coffee-amber: #d97706;
        --coffee-light: #fffbf5;
    }

    /* PAGE HEADER */
    .kasir-header {
        background: linear-gradient(135deg, var(--coffee-dark), #2d1200);
        padding: 2rem 0;
        margin-bottom: 2rem;
    }
    .kasir-header h1 {
        font-family: 'Playfair Display', serif;
        color: var(--coffee-amber);
        font-size: 1.8rem;
        margin-bottom: 0.2rem;
    }
    .kasir-header p { color: #9a7c60; font-size: 0.875rem; margin: 0; }

    /* GRID LAYOUT */
    .kasir-grid { display: grid; grid-template-columns: 1fr 380px; gap: 1.5rem; }
    @media (max-width: 991px) { .kasir-grid { grid-template-columns: 1fr; } }

    /* CARD BASE */
    .kafe-card {
        background: white;
        border-radius: 20px;
        border: 1px solid #f0e6d3;
        box-shadow: 0 4px 20px rgba(61,26,0,0.06);
    }
    .kafe-card-header {
        background: linear-gradient(135deg, var(--coffee-dark), #2d1200);
        padding: 1.1rem 1.4rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
        border-radius: 20px 20px 0 0;
        overflow: hidden;
    }
    .kafe-card-header h6 {
        color: white;
        font-weight: 600;
        margin: 0;
        font-size: 0.9rem;
    }
    .kafe-card-body { padding: 1.4rem; }

    /* INPUT */
    .kafe-input {
        width: 100%;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        padding: 9px 14px;
        font-size: 0.875rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
        outline: none;
        transition: border-color 0.2s;
        background: white;
    }
    .kafe-input:focus { border-color: var(--coffee-amber); }

    /* DROPDOWN KATEGORI */
    .cat-dropdown-btn {
        width: 100%;
        background: white;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        padding: 9px 16px;
        font-size: 0.875rem;
        font-weight: 600;
        color: #374151;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        cursor: pointer;
        transition: border-color 0.2s;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .cat-dropdown-btn:hover { border-color: var(--coffee-amber); }
    .cat-dropdown-menu {
        display: none;
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        min-width: 100%;
        background: white;
        border: 1.5px solid #f0e6d3;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(61,26,0,0.12);
        z-index: 9999;
        overflow: hidden;
        max-height: 300px;
        overflow-y: auto;
    }
    .cat-option {
        display: block;
        width: 100%;
        background: white;
        border: none;
        padding: 10px 16px;
        font-size: 0.85rem;
        font-weight: 500;
        color: #374151;
        text-align: left;
        cursor: pointer;
        transition: background 0.15s;
        font-family: 'Plus Jakarta Sans', sans-serif;
        border-bottom: 1px solid #f9f5f0;
    }
    .cat-option:last-child { border-bottom: none; }
    .cat-option:hover { background: #fffbf5; color: var(--coffee-amber); }
    .cat-option.active { background: #fef3c7; color: #92400e; font-weight: 700; }

    /* MENU GRID */
    .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 1rem; }

    /* MENU CARD */
    .menu-item-card {
        background: white;
        border: 2px solid #f0e6d3;
        border-radius: 14px;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.25s;
        position: relative;
    }
    .menu-item-card:hover {
        border-color: var(--coffee-amber);
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(217,119,6,0.15);
    }
    .menu-item-card.out-of-stock {
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }
    .menu-img {
        height: 100px;
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        display: flex; align-items: center; justify-content: center;
        font-size: 2.5rem;
        overflow: hidden;
    }
    .menu-img img { width: 100%; height: 100%; object-fit: cover; }
    .menu-info { padding: 10px; }
    .menu-name { font-weight: 600; font-size: 0.8rem; color: var(--coffee-dark); line-height: 1.3; margin-bottom: 4px; }
    .menu-price { color: var(--coffee-amber); font-weight: 700; font-size: 0.82rem; font-family: 'Playfair Display', serif; }
    .menu-unavailable-badge {
        position: absolute;
        top: 8px; left: 8px;
        background: #fee2e2; color: #991b1b;
        font-size: 0.6rem; font-weight: 700;
        padding: 2px 8px; border-radius: 50px;
    }

    /* ORDER PANEL */
    .order-panel { position: sticky; top: 80px; }

    /* FORM LABEL */
    .form-label-kafe {
        font-size: 0.75rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 6px;
        display: block;
    }

    /* CART */
    .cart-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid #f0e6d3;
    }
    .cart-item:last-child { border-bottom: none; }
    .cart-item-name { font-weight: 600; font-size: 0.82rem; color: var(--coffee-dark); flex: 1; }
    .cart-item-price { font-size: 0.78rem; color: #9ca3af; }
    .qty-control { display: flex; align-items: center; gap: 6px; }
    .qty-btn {
        width: 26px; height: 26px;
        border-radius: 50%;
        border: none;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.85rem; font-weight: 700;
        cursor: pointer; transition: all 0.15s;
    }
    .qty-btn-minus { background: #fee2e2; color: #991b1b; }
    .qty-btn-minus:hover { background: #fca5a5; }
    .qty-btn-plus  { background: #d1fae5; color: #065f46; }
    .qty-btn-plus:hover  { background: #6ee7b7; }
    .qty-num { font-weight: 700; font-size: 0.85rem; min-width: 18px; text-align: center; color: var(--coffee-dark); }
    .cart-item-total { font-weight: 700; font-size: 0.85rem; color: var(--coffee-amber); min-width: 70px; text-align: right; }

    /* TOTAL BOX */
    .total-box {
        background: linear-gradient(135deg, var(--coffee-dark), #2d1200);
        border-radius: 14px;
        padding: 1.1rem 1.2rem;
        margin-top: 1rem;
    }
    .total-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
    .total-label { color: #9a7c60; font-size: 0.82rem; }
    .total-value { color: white; font-weight: 600; font-size: 0.85rem; }
    .grand-total-label { color: var(--coffee-amber); font-weight: 700; font-size: 0.9rem; font-family: 'Playfair Display', serif; }
    .grand-total-value { color: var(--coffee-amber); font-weight: 800; font-size: 1.2rem; font-family: 'Playfair Display', serif; }

    /* SUBMIT BTN */
    .btn-order {
        width: 100%;
        background: var(--coffee-amber);
        color: var(--coffee-dark);
        border: none;
        border-radius: 12px;
        padding: 14px;
        font-weight: 800;
        font-size: 0.95rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
        cursor: pointer;
        transition: all 0.2s;
        margin-top: 1rem;
    }
    .btn-order:hover { background: #f59e0b; transform: translateY(-1px); box-shadow: 0 8px 20px rgba(217,119,6,0.35); }
    .btn-order:disabled { background: #d1d5db; color: #9ca3af; cursor: not-allowed; transform: none; box-shadow: none; }

    /* TABLE PESANAN HARI INI */
    .today-table thead th {
        background: #fafafa;
        color: #6b7280;
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
        padding: 13px 16px;
        border-bottom: 2px solid #f0e6d3 !important;
        white-space: nowrap;
    }
    .today-table tbody td {
        padding: 13px 16px;
        font-size: 0.875rem;
        color: #374151;
        border-bottom: 1px solid #f9f5f0 !important;
        vertical-align: middle;
    }
    .today-table tbody tr:last-child td { border-bottom: none !important; }
    .today-table tbody tr:hover td { background: #fffbf5; }

    .order-code { font-family: 'Playfair Display', serif; color: var(--coffee-amber); font-weight: 700; font-size: 0.9rem; }
    .avatar-circle {
        width: 32px; height: 32px;
        background: #fef3c7; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.78rem; font-weight: 700; color: #92400e; flex-shrink: 0;
    }
    .badge-selesai    { background: #d1fae5; color: #065f46; }
    .badge-diproses   { background: #fef3c7; color: #92400e; }
    .badge-dibatalkan { background: #fee2e2; color: #991b1b; }
    .badge-menunggu   { background: #e0f2fe; color: #075985; }
    .status-select {
        border: none; border-radius: 20px;
        padding: 5px 10px; font-size: 0.78rem; font-weight: 600;
        cursor: pointer; outline: none;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .btn-struk-sm {
        background: #fef3c7; color: #92400e;
        border: none; border-radius: 8px;
        padding: 5px 12px; font-size: 0.78rem; font-weight: 600;
        text-decoration: none;
        display: inline-flex; align-items: center; gap: 4px;
        transition: all 0.2s;
    }
    .btn-struk-sm:hover { background: var(--coffee-amber); color: var(--coffee-dark); }

    /* EMPTY */
    .empty-cart { text-align: center; padding: 2rem 1rem; }

    /* Filter card — dropdown tidak terpotong */
    .filter-card { overflow: visible !important; }
    .filter-card .kafe-card-body { overflow: visible !important; }

    /* ── MODAL PEMBAYARAN MIDTRANS ────────────────────────────────────────── */
    .payment-overlay {
        display: none;
        position: fixed; inset: 0;
        background: rgba(0,0,0,0.65);
        z-index: 99999;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(4px);
    }
    .payment-overlay.active { display: flex; }
    .payment-modal {
        background: white;
        border-radius: 24px;
        width: 100%;
        max-width: 460px;
        margin: 1rem;
        overflow: hidden;
        box-shadow: 0 30px 60px rgba(0,0,0,0.3);
        animation: modalIn 0.3s ease;
    }
    @keyframes modalIn {
        from { transform: translateY(30px); opacity: 0; }
        to   { transform: translateY(0);    opacity: 1; }
    }
    .payment-modal-header {
        background: linear-gradient(135deg, var(--coffee-dark), #2d1200);
        padding: 1.4rem 1.6rem;
        display: flex; align-items: center; justify-content: space-between;
    }
    .payment-modal-header h5 {
        color: var(--coffee-amber);
        font-family: 'Playfair Display', serif;
        font-size: 1.2rem;
        margin: 0;
    }
    .payment-modal-header p { color: #9a7c60; font-size: 0.8rem; margin: 4px 0 0; }
    .btn-close-modal {
        background: rgba(255,255,255,0.1); border: none;
        color: white; border-radius: 50%; width: 32px; height: 32px;
        cursor: pointer; font-size: 1rem;
        display: flex; align-items: center; justify-content: center;
        transition: background 0.2s;
    }
    .btn-close-modal:hover { background: rgba(255,255,255,0.2); }
    .payment-modal-body { padding: 1.6rem; }
    .total-pill {
        background: #fef3c7;
        border: 2px solid var(--coffee-amber);
        border-radius: 14px;
        padding: 1rem 1.4rem;
        text-align: center;
        margin-bottom: 1.4rem;
    }
    .total-pill .tp-label { color: #9a7c60; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px; }
    .total-pill .tp-name  { color: #374151; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px; }
    .total-pill .tp-amount {
        color: var(--coffee-dark);
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        font-weight: 800;
    }
    .btn-pay-midtrans {
        width: 100%;
        background: var(--coffee-amber);
        color: var(--coffee-dark);
        border: none;
        border-radius: 14px;
        padding: 15px;
        font-weight: 800;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.2s;
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: flex; align-items: center; justify-content: center; gap: 8px;
    }
    .btn-pay-midtrans:hover {
        background: #f59e0b;
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(217,119,6,0.35);
    }
    .btn-pay-midtrans:disabled {
        background: #d1d5db; color: #9ca3af;
        cursor: not-allowed; transform: none; box-shadow: none;
    }
    .btn-pay-cash {
        width: 100%;
        background: white;
        color: var(--coffee-dark);
        border: 2px solid #e5e7eb;
        border-radius: 14px;
        padding: 13px;
        font-weight: 700;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.2s;
        font-family: 'Plus Jakarta Sans', sans-serif;
        margin-top: 0.75rem;
        display: flex; align-items: center; justify-content: center; gap: 8px;
    }
    .btn-pay-cash:hover { border-color: var(--coffee-amber); background: #fffbf5; }
    .pay-divider {
        text-align: center;
        color: #9ca3af;
        font-size: 0.75rem;
        margin: 0.75rem 0;
        position: relative;
    }
    .pay-divider::before, .pay-divider::after {
        content: '';
        position: absolute; top: 50%;
        width: 40%; height: 1px;
        background: #e5e7eb;
    }
    .pay-divider::before { left: 0; }
    .pay-divider::after  { right: 0; }

    /* Toast notifikasi */
    .toast-notif {
        position: fixed;
        bottom: 2rem; right: 2rem;
        background: var(--coffee-dark);
        color: white;
        padding: 1rem 1.4rem;
        border-radius: 14px;
        font-size: 0.875rem;
        font-weight: 600;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        z-index: 999999;
        transform: translateY(100px);
        opacity: 0;
        transition: all 0.3s ease;
        display: flex; align-items: center; gap: 10px;
        max-width: 340px;
    }
    .toast-notif.show { transform: translateY(0); opacity: 1; }
    .toast-notif.success { border-left: 4px solid #10b981; }
    .toast-notif.error   { border-left: 4px solid #ef4444; }
    .toast-notif.loading { border-left: 4px solid var(--coffee-amber); }

    /* Spinner */
    .spin {
        display: inline-block;
        width: 18px; height: 18px;
        border: 2px solid rgba(255,255,255,0.3);
        border-top-color: white;
        border-radius: 50%;
        animation: spin 0.7s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
</style>

{{-- ── KASIR HEADER ──────────────────────────────────────────────────────────── --}}
<div class="kasir-header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h1><i class="bi bi-display me-2"></i>Halaman Kasir</h1>
                <p>{{ now()->isoFormat('dddd, D MMMM YYYY') }}</p>
            </div>
            <a href="{{ route('pesanan.riwayat') }}"
               style="background:rgba(217,119,6,0.15);color:var(--coffee-amber);
                      border:1px solid rgba(217,119,6,0.3);border-radius:10px;
                      padding:8px 20px;font-size:0.85rem;font-weight:600;
                      text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:all 0.2s;"
               onmouseover="this.style.background='#d97706';this.style.color='#1a0a00'"
               onmouseout="this.style.background='rgba(217,119,6,0.15)';this.style.color='#d97706'">
                <i class="bi bi-clock-history"></i> Riwayat Pesanan
            </a>
        </div>
    </div>
</div>

<div class="container pb-5">
<div class="kasir-grid">

    {{-- ====== LEFT: MENU PICKER ====== --}}
    <div>
        {{-- SEARCH & DROPDOWN FILTER --}}
        <div class="kafe-card filter-card mb-3">
            <div class="kafe-card-body">
                <div class="row g-3 align-items-center">
                    {{-- SEARCH --}}
                    <div class="col-md-7">
                        <label class="form-label-kafe"><i class="bi bi-search me-1"></i> Cari Menu</label>
                        <input type="text" id="menuSearch" class="kafe-input"
                               placeholder="Ketik nama menu...">
                    </div>
                    {{-- DROPDOWN KATEGORI --}}
                    <div class="col-md-5">
                        <label class="form-label-kafe"><i class="bi bi-funnel me-1"></i> Kategori</label>
                        <div style="position:relative; z-index: 100;" id="catWrapper">
                            <button type="button" class="cat-dropdown-btn" id="catDropdownBtn"
                                    onclick="toggleDropdown()">
                                <span id="catDropdownLabel">🗂️ Semua Kategori</span>
                                <i class="bi bi-chevron-down" id="catChevron"
                                   style="transition:transform 0.2s;font-size:0.75rem;"></i>
                            </button>
                            <div class="cat-dropdown-menu" id="catDropdownMenu">
                                <button type="button" class="cat-option active"
                                        data-cat="all" data-label="🗂️ Semua Kategori"
                                        onclick="selectCat(this)">
                                    <i class="bi bi-grid me-2"></i> Semua Kategori
                                </button>
                                @foreach($kategoris as $kat)
                                <button type="button" class="cat-option"
                                        data-cat="{{ $kat->id }}"
                                        data-label="☕ {{ $kat->nama }}"
                                        onclick="selectCat(this)">
                                    <i class="bi bi-tag me-2"></i> {{ $kat->nama }}
                                </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MENU GRID --}}
        <div class="menu-grid" id="menuGrid">
            @foreach($kategoris as $kat)
                @foreach($kat->menus as $menu)
                <div class="menu-item-card {{ !$menu->tersedia ? 'out-of-stock' : '' }}"
                     data-id="{{ $menu->id }}"
                     data-name="{{ $menu->nama }}"
                     data-price="{{ $menu->harga }}"
                     data-cat="{{ $kat->id }}"
                     onclick="{{ $menu->tersedia ? 'addToCart(this)' : '' }}">
                    <div class="menu-img">
                        @if($menu->gambar)
                            <img src="{{ Storage::url($menu->gambar) }}" alt="{{ $menu->nama }}">
                        @else
                            ☕
                        @endif
                    </div>
                    @if(!$menu->tersedia)
                        <span class="menu-unavailable-badge">Habis</span>
                    @endif
                    <div class="menu-info">
                        <div class="menu-name">{{ $menu->nama }}</div>
                        <div class="menu-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
                    </div>
                </div>
                @endforeach
            @endforeach
        </div>
    </div>

    {{-- ====== RIGHT: ORDER PANEL ====== --}}
    <div class="order-panel">
        <div class="kafe-card">
            <div class="kafe-card-header">
                <h6><i class="bi bi-cart3 me-2 text-warning"></i>Pesanan Baru</h6>
                <span id="cartCount"
                      style="background:var(--coffee-amber);color:var(--coffee-dark);
                             font-size:0.75rem;font-weight:700;padding:3px 10px;border-radius:50px;">
                    0 item
                </span>
            </div>
            <div class="kafe-card-body">
                {{-- Form ini hanya disubmit via JS (fetch), bukan submit biasa --}}
                <div id="orderForm">
                    {{-- NAMA PELANGGAN --}}
                    <div class="mb-3">
                        <label class="form-label-kafe">👤 Nama Pelanggan</label>
                        <input type="text" id="namaPelanggan" class="kafe-input"
                               placeholder="Masukkan nama pelanggan..." required>
                    </div>

                    {{-- CATATAN --}}
                    <div class="mb-3">
                        <label class="form-label-kafe">📝 Catatan (opsional)</label>
                        <textarea id="catatan" class="kafe-input" rows="2"
                                  placeholder="Contoh: tanpa gula, es sedikit..."></textarea>
                    </div>

                    {{-- CART ITEMS --}}
                    <div class="mb-2">
                        <label class="form-label-kafe"><i class="bi bi-bag me-1"></i> Item Pesanan</label>
                        <div id="cartItems">
                            <div class="empty-cart" id="emptyCart">
                                <div style="font-size:3rem;opacity:0.3;">🛒</div>
                                <p style="color:#9ca3af;font-size:0.85rem;margin-top:0.75rem;">
                                    Klik menu untuk menambahkan
                                </p>
                            </div>
                            <div id="cartList"></div>
                        </div>
                    </div>

                    {{-- TOTAL BOX --}}
                    <div class="total-box" id="totalBox" style="display:none;">
                        <div class="total-row">
                            <span class="total-label">Subtotal</span>
                            <span class="total-value" id="subtotalDisplay">Rp 0</span>
                        </div>
                        <div class="total-row">
                            <span class="total-label">PPN (11%)</span>
                            <span class="total-value" id="pajakDisplay">Rp 0</span>
                        </div>
                        <hr style="border-color:rgba(255,255,255,0.1);margin:8px 0;">
                        <div class="total-row mb-0">
                            <span class="grand-total-label">TOTAL</span>
                            <span class="grand-total-value" id="totalDisplay">Rp 0</span>
                        </div>
                    </div>

                    {{-- TOMBOL BUAT PESANAN → membuka modal bayar --}}
                    <button type="button" class="btn-order" id="submitBtn"
                            disabled onclick="buatPesananDanBayar()">
                        <i class="bi bi-credit-card me-2"></i> Buat Pesanan & Bayar
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ====== PESANAN HARI INI ====== --}}
<div class="kafe-card mt-4">
    <div class="kafe-card-header">
        <div>
            <h6><i class="bi bi-receipt me-2 text-warning"></i>Pesanan Hari Ini</h6>
            <small style="color:#9a7c60;">{{ now()->format('d F Y') }}</small>
        </div>
        <a href="{{ route('pesanan.riwayat') }}"
           style="background:rgba(217,119,6,0.2);color:var(--coffee-amber);
                  border:1px solid rgba(217,119,6,0.3);border-radius:8px;
                  padding:5px 14px;font-size:0.8rem;font-weight:600;
                  text-decoration:none;transition:all 0.2s;"
           onmouseover="this.style.background='#d97706';this.style.color='#1a0a00'"
           onmouseout="this.style.background='rgba(217,119,6,0.2)';this.style.color='#d97706'">
            Lihat Semua →
        </a>
    </div>

    @if($pesanans->count() > 0)
    <div class="table-responsive">
        <table class="table today-table mb-0 align-middle">
            <thead>
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Pelanggan</th>
                    <th class="text-end">Total</th>
                    <th class="text-center">Metode Bayar</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pesanans as $pesanan)
                <tr>
                    <td><span class="order-code">{{ $pesanan->kode_pesanan }}</span></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar-circle">
                                {{ strtoupper(substr($pesanan->nama_pelanggan, 0, 1)) }}
                            </div>
                            <span style="font-weight:500;">{{ $pesanan->nama_pelanggan }}</span>
                        </div>
                    </td>
                    <td class="text-end fw-bold" style="color:var(--coffee-dark);">
                        Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}
                    </td>
                    <td class="text-center">
                        @if($pesanan->metode_bayar)
                            <span style="background:#e0f2fe;color:#075985;border-radius:20px;padding:3px 10px;font-size:0.75rem;font-weight:600;">
                                {{ strtoupper($pesanan->metode_bayar) }}
                            </span>
                        @else
                            <span style="color:#9ca3af;font-size:0.78rem;">—</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <form method="POST" action="{{ route('pesanan.status', $pesanan) }}" style="display:inline;">
                            @csrf @method('PATCH')
                            <select name="status" onchange="this.form.submit()"
                                    class="status-select {{
                                        $pesanan->status == 'selesai'    ? 'badge-selesai'    :
                                       ($pesanan->status == 'diproses'   ? 'badge-diproses'   :
                                       ($pesanan->status == 'dibatalkan' ? 'badge-dibatalkan' : 'badge-menunggu'))
                                    }}">
                                <option value="menunggu"   {{ $pesanan->status=='menunggu'   ? 'selected':'' }}>⏳ Menunggu</option>
                                <option value="diproses"   {{ $pesanan->status=='diproses'   ? 'selected':'' }}>⚙️ Diproses</option>
                                <option value="selesai"    {{ $pesanan->status=='selesai'    ? 'selected':'' }}>✅ Selesai</option>
                                <option value="dibatalkan" {{ $pesanan->status=='dibatalkan' ? 'selected':'' }}>❌ Dibatalkan</option>
                            </select>
                        </form>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('pesanan.struk', $pesanan) }}" target="_blank" class="btn-struk-sm">
                            <i class="bi bi-printer"></i> Struk
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div style="padding:3rem;text-align:center;">
        <div style="font-size:3rem;opacity:0.3;">🧾</div>
        <p style="color:#9ca3af;font-size:0.875rem;margin-top:1rem;">Belum ada pesanan hari ini</p>
    </div>
    @endif
</div>

</div>{{-- end container --}}

{{-- ══════════════════════════════════════════════════════════════════════════
     MODAL PEMBAYARAN
     Muncul setelah pesanan berhasil dibuat di backend.
     Berisi 2 pilihan: bayar via Midtrans Snap atau tandai sebagai Cash.
═══════════════════════════════════════════════════════════════════════════ --}}
<div class="payment-overlay" id="paymentOverlay">
    <div class="payment-modal">
        <div class="payment-modal-header">
            <div>
                <h5><i class="bi bi-wallet2 me-2"></i>Pilih Metode Bayar</h5>
                <p id="modalPelangganInfo">Pesanan untuk: —</p>
            </div>
            <button class="btn-close-modal" onclick="tutupModal()">✕</button>
        </div>
        <div class="payment-modal-body">
            {{-- Total pill --}}
            <div class="total-pill">
                <div class="tp-label">Total yang harus dibayar</div>
                <div class="tp-name" id="modalNamaPelanggan">—</div>
                <div class="tp-amount" id="modalTotalBayar">Rp 0</div>
            </div>

            {{-- Tombol Midtrans --}}
            <button class="btn-pay-midtrans" id="btnMidtrans" onclick="bayarMidtrans()">
                <i class="bi bi-qr-code"></i>
                Bayar via QRIS / GoPay / Transfer / Kartu
            </button>

            <div class="pay-divider">atau</div>

            {{-- Tombol Cash --}}
            <button class="btn-pay-cash" onclick="bayarCash()">
                <i class="bi bi-cash-coin"></i>
                Tandai sebagai Bayar Tunai (Cash)
            </button>
        </div>
    </div>
</div>

{{-- Toast notifikasi --}}
<div class="toast-notif" id="toastNotif"></div>

@push('scripts')
<script>
// ══════════════════════════════════════════════════════════════════
// CART STATE
// ══════════════════════════════════════════════════════════════════
const cart = {};

// Simpan pesanan_id setelah pesanan berhasil dibuat di backend
let currentPesananId   = null;
let currentPesananKode = null;
let currentTotalBayar  = 0;

// ──────────────────────────────────────────────────────────────────
// TOAST HELPER
// ──────────────────────────────────────────────────────────────────
function showToast(msg, type = 'success', duration = 3500) {
    const el = document.getElementById('toastNotif');
    const icon = type === 'success' ? '✅' : type === 'error' ? '❌' : '⏳';
    el.innerHTML = `<span>${icon}</span> <span>${msg}</span>`;
    el.className = `toast-notif ${type} show`;
    setTimeout(() => { el.classList.remove('show'); }, duration);
}

// ──────────────────────────────────────────────────────────────────
// TAMBAH ITEM KE CART
// ──────────────────────────────────────────────────────────────────
function addToCart(el) {
    const id    = String(el.dataset.id);
    const name  = el.dataset.name;
    const price = parseInt(el.dataset.price, 10);

    if (cart[id]) {
        cart[id].qty++;
    } else {
        cart[id] = { name, price, qty: 1 };
    }

    el.style.transform = 'scale(0.95)';
    setTimeout(() => { el.style.transform = ''; }, 150);

    renderCart();
    updateMenuCardBadge(id);
}

// ──────────────────────────────────────────────────────────────────
// UBAH QTY
// ──────────────────────────────────────────────────────────────────
function changeQty(id, delta) {
    id = String(id);
    if (!cart[id]) return;
    cart[id].qty += delta;
    if (cart[id].qty <= 0) delete cart[id];
    renderCart();
    updateMenuCardBadge(id);
}

// ──────────────────────────────────────────────────────────────────
// BADGE JUMLAH DI MENU CARD
// ──────────────────────────────────────────────────────────────────
function updateMenuCardBadge(id) {
    const card = document.querySelector(`.menu-item-card[data-id="${id}"]`);
    if (!card) return;
    let badge = card.querySelector('.cart-qty-badge');
    const qty = cart[id] ? cart[id].qty : 0;
    if (qty > 0) {
        if (!badge) {
            badge = document.createElement('span');
            badge.className = 'cart-qty-badge';
            badge.style.cssText = `
                position:absolute;top:6px;right:6px;
                background:var(--coffee-amber);color:#1a0a00;
                font-size:0.7rem;font-weight:800;
                width:22px;height:22px;border-radius:50%;
                display:flex;align-items:center;justify-content:center;
                z-index:10;box-shadow:0 2px 6px rgba(0,0,0,0.2);`;
            card.appendChild(badge);
        }
        badge.textContent = qty;
    } else {
        if (badge) badge.remove();
    }
}

// ──────────────────────────────────────────────────────────────────
// RENDER CART
// ──────────────────────────────────────────────────────────────────
const PPN_RATE = 0.11;

function renderCart() {
    const keys      = Object.keys(cart);
    const listEl    = document.getElementById('cartList');
    const emptyEl   = document.getElementById('emptyCart');
    const totalBox  = document.getElementById('totalBox');
    const submitBtn = document.getElementById('submitBtn');
    const countEl   = document.getElementById('cartCount');

    if (keys.length === 0) {
        listEl.innerHTML      = '';
        emptyEl.style.display = 'block';
        totalBox.style.display = 'none';
        submitBtn.disabled    = true;
        countEl.textContent   = '0 item';
        return;
    }

    emptyEl.style.display = 'none';
    let html = '', total = 0;

    keys.forEach((id) => {
        const item     = cart[id];
        const subtotal = item.price * item.qty;
        total += subtotal;
        html += `
        <div class="cart-item" data-item-id="${id}">
            <div style="flex:1;min-width:0;">
                <div class="cart-item-name">${escHtml(item.name)}</div>
                <div class="cart-item-price">Rp ${item.price.toLocaleString('id-ID')} / item</div>
            </div>
            <div class="qty-control">
                <button type="button" class="qty-btn qty-btn-minus"
                        data-id="${id}" data-delta="-1">−</button>
                <span class="qty-num">${item.qty}</span>
                <button type="button" class="qty-btn qty-btn-plus"
                        data-id="${id}" data-delta="1">+</button>
            </div>
            <div class="cart-item-total">Rp ${subtotal.toLocaleString('id-ID')}</div>
        </div>`;
    });

    listEl.innerHTML = html;

    const pajak      = Math.round(total * PPN_RATE);
    const grandTotal = total + pajak;

    document.getElementById('subtotalDisplay').textContent = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('pajakDisplay').textContent    = 'Rp ' + pajak.toLocaleString('id-ID');
    document.getElementById('totalDisplay').textContent    = 'Rp ' + grandTotal.toLocaleString('id-ID');
    totalBox.style.display = 'block';
    submitBtn.disabled     = false;
    countEl.textContent    = keys.length + ' item';
}

function escHtml(str) {
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// Event delegation untuk tombol +/-
document.getElementById('cartItems').addEventListener('click', function(e) {
    const btn = e.target.closest('[data-id][data-delta]');
    if (!btn) return;
    e.preventDefault();
    changeQty(btn.dataset.id, parseInt(btn.dataset.delta, 10));
});

// ══════════════════════════════════════════════════════════════════
// STEP 1: BUAT PESANAN DI BACKEND → LALU BUKA MODAL BAYAR
// Tombol "Buat Pesanan & Bayar" memanggil ini.
// ══════════════════════════════════════════════════════════════════
async function buatPesananDanBayar() {
    const nama = document.getElementById('namaPelanggan').value.trim();
    if (!nama) {
        showToast('Masukkan nama pelanggan dulu!', 'error');
        document.getElementById('namaPelanggan').focus();
        return;
    }
    if (Object.keys(cart).length === 0) {
        showToast('Tambahkan item dulu!', 'error');
        return;
    }

    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spin"></span> Memproses...';
    showToast('Membuat pesanan...', 'loading', 99999);

    // Susun payload
    const items = Object.keys(cart).map((id, i) => ({
        menu_id : id,
        qty     : cart[id].qty,
        harga   : cart[id].price,
    }));

    try {
        const res = await fetch('{{ route('pesanan.store') }}', {
            method  : 'POST',
            headers : {
                'Content-Type' : 'application/json',
                'X-CSRF-TOKEN' : '{{ csrf_token() }}',
                'Accept'       : 'application/json',
            },
            body: JSON.stringify({
                nama_pelanggan : nama,
                catatan        : document.getElementById('catatan').value,
                items,
            }),
        });

        const data = await res.json();

        if (!res.ok || !data.success) {
            throw new Error(data.message || 'Gagal membuat pesanan');
        }

        // Simpan data pesanan untuk dipakai modal
        currentPesananId   = data.pesanan.id;
        currentPesananKode = data.pesanan.kode_pesanan;
        currentTotalBayar  = data.pesanan.total_bayar;

        showToast('Pesanan berhasil dibuat!', 'success');
        bukaModalBayar(nama, data.pesanan.total_bayar);

    } catch (err) {
        showToast(err.message || 'Terjadi kesalahan!', 'error');
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="bi bi-credit-card me-2"></i> Buat Pesanan & Bayar';
    }
}

// ══════════════════════════════════════════════════════════════════
// MODAL BAYAR
// ══════════════════════════════════════════════════════════════════
function bukaModalBayar(nama, total) {
    document.getElementById('modalNamaPelanggan').textContent = nama;
    document.getElementById('modalPelangganInfo').textContent = 'Pesanan untuk: ' + nama;
    document.getElementById('modalTotalBayar').textContent    = 'Rp ' + parseInt(total).toLocaleString('id-ID');
    document.getElementById('paymentOverlay').classList.add('active');
}

function tutupModal() {
    document.getElementById('paymentOverlay').classList.remove('active');
    // Reset form & cart setelah modal ditutup (pesanan sudah tersimpan)
    resetForm();
}

// ══════════════════════════════════════════════════════════════════
// STEP 2A: BAYAR VIA MIDTRANS SNAP
// ══════════════════════════════════════════════════════════════════
async function bayarMidtrans() {
    const btn = document.getElementById('btnMidtrans');
    btn.disabled = true;
    btn.innerHTML = '<span class="spin"></span> Memuat payment...';

    try {
        const res = await fetch('{{ route('midtrans.token') }}', {
            method  : 'POST',
            headers : {
                'Content-Type' : 'application/json',
                'X-CSRF-TOKEN' : '{{ csrf_token() }}',
                'Accept'       : 'application/json',
            },
            body: JSON.stringify({ pesanan_id: currentPesananId }),
        });

        const data = await res.json();
        if (!data.token) throw new Error('Token tidak diterima');

        // Tutup overlay kita, buka Snap Midtrans
        document.getElementById('paymentOverlay').classList.remove('active');

        snap.pay(data.token, {
            onSuccess: function(result) {
                showToast('Pembayaran berhasil! ' + (result.payment_type || ''), 'success');
                setTimeout(() => { window.location.reload(); }, 1500);
            },
            onPending: function(result) {
                showToast('Menunggu pembayaran...', 'loading');
                setTimeout(() => { window.location.reload(); }, 2000);
            },
            onError: function(result) {
                showToast('Pembayaran gagal. Coba lagi atau pilih metode lain.', 'error');
                document.getElementById('paymentOverlay').classList.add('active');
            },
            onClose: function() {
                // User menutup popup tanpa bayar
                document.getElementById('paymentOverlay').classList.add('active');
                showToast('Popup ditutup. Pilih metode lain atau coba lagi.', 'loading');
            }
        });

    } catch (err) {
        showToast('Gagal memuat payment: ' + err.message, 'error');
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-qr-code"></i> Bayar via QRIS / GoPay / Transfer / Kartu';
    }
}

// ══════════════════════════════════════════════════════════════════
// STEP 2B: BAYAR TUNAI (CASH)
// Update metode_bayar di backend, reload halaman
// ══════════════════════════════════════════════════════════════════
async function bayarCash() {
    try {
        await fetch(`/kasir/pesanan/${currentPesananId}/bayar-cash`, {
            method  : 'POST',
            headers : {
                'Content-Type' : 'application/json',
                'X-CSRF-TOKEN' : '{{ csrf_token() }}',
                'Accept'       : 'application/json',
            },
        });
        showToast('Pesanan dicatat sebagai Cash!', 'success');
        tutupModal();
        setTimeout(() => { window.location.reload(); }, 1200);
    } catch (err) {
        showToast('Gagal menyimpan metode cash.', 'error');
    }
}

// ══════════════════════════════════════════════════════════════════
// RESET FORM & CART
// ══════════════════════════════════════════════════════════════════
function resetForm() {
    // Kosongkan cart
    Object.keys(cart).forEach(id => {
        delete cart[id];
        updateMenuCardBadge(id);
    });
    renderCart();

    // Reset input
    document.getElementById('namaPelanggan').value = '';
    document.getElementById('catatan').value       = '';

    // Reset tombol
    const btn = document.getElementById('submitBtn');
    btn.disabled  = false;
    btn.innerHTML = '<i class="bi bi-credit-card me-2"></i> Buat Pesanan & Bayar';
}

// ══════════════════════════════════════════════════════════════════
// SEARCH & DROPDOWN KATEGORI
// ══════════════════════════════════════════════════════════════════
document.getElementById('menuSearch').addEventListener('input', filterMenus);

function toggleDropdown() {
    const menu    = document.getElementById('catDropdownMenu');
    const chevron = document.getElementById('catChevron');
    const btn     = document.getElementById('catDropdownBtn');
    const isOpen  = menu.style.display === 'block';
    menu.style.display      = isOpen ? 'none' : 'block';
    chevron.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(180deg)';
    btn.style.borderColor   = isOpen ? '#e5e7eb' : 'var(--coffee-amber)';
}

function selectCat(el) {
    document.querySelectorAll('.cat-option').forEach(o => o.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('catDropdownLabel').textContent  = el.dataset.label;
    document.getElementById('catDropdownMenu').style.display = 'none';
    document.getElementById('catChevron').style.transform    = 'rotate(0deg)';
    document.getElementById('catDropdownBtn').style.borderColor = '#e5e7eb';
    filterMenus();
}

document.addEventListener('click', function(e) {
    const wrapper = document.getElementById('catWrapper');
    if (wrapper && !wrapper.contains(e.target)) {
        document.getElementById('catDropdownMenu').style.display = 'none';
        document.getElementById('catChevron').style.transform    = 'rotate(0deg)';
        document.getElementById('catDropdownBtn').style.borderColor = '#e5e7eb';
    }
});

function filterMenus() {
    const query     = document.getElementById('menuSearch').value.toLowerCase();
    const activeCat = document.querySelector('.cat-option.active')?.dataset.cat || 'all';
    document.querySelectorAll('#menuGrid .menu-item-card').forEach(card => {
        const matchName = card.dataset.name.toLowerCase().includes(query);
        const matchCat  = activeCat === 'all' || card.dataset.cat === activeCat;
        card.style.display = (matchName && matchCat) ? '' : 'none';
    });
}
</script>
@endpush

@endsection
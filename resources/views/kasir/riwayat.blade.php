@extends('layouts.app')

@section('content')
<style>
    :root {
        --coffee-dark: #1a0a00;
        --coffee-amber: #d97706;
        --coffee-light: #fffbf5;
    }

    /* PAGE HEADER */
    .page-header {
        background: linear-gradient(135deg, var(--coffee-dark), #2d1200);
        padding: 2.5rem 0;
        margin-bottom: 2rem;
    }
    .page-header h1 {
        font-family: 'Playfair Display', serif;
        color: var(--coffee-amber);
        font-size: 2rem;
        margin-bottom: 0.25rem;
    }
    .page-header p { color: #9a7c60; font-size: 0.9rem; margin: 0; }

    /* STAT CARDS */
    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 1.4rem;
        border: 1px solid #f0e6d3;
        transition: all 0.3s;
        height: 100%;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(61,26,0,0.1);
    }
    .stat-icon {
        width: 46px; height: 46px;
        border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.3rem; flex-shrink: 0;
    }
    .stat-number {
        font-family: 'Playfair Display', serif;
        font-size: 1.7rem;
        font-weight: 700;
        color: var(--coffee-dark);
        line-height: 1.1;
    }
    .stat-label { color: #9ca3af; font-size: 0.78rem; margin-top: 2px; }

    /* FILTER BAR */
    .filter-bar {
        background: white;
        border-radius: 16px;
        padding: 1.25rem 1.5rem;
        border: 1px solid #f0e6d3;
        margin-bottom: 1.5rem;
    }
    .filter-input {
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        padding: 8px 14px;
        font-size: 0.85rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
        outline: none;
        transition: border-color 0.2s;
        width: 100%;
    }
    .filter-input:focus { border-color: var(--coffee-amber); }

    /* TABLE CARD */
    .table-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        border: 1px solid #f0e6d3;
        box-shadow: 0 4px 20px rgba(61,26,0,0.06);
    }
    .table-card-header {
        background: linear-gradient(135deg, var(--coffee-dark), #2d1200);
        padding: 1.25rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
    }
    .table thead th {
        background: #fafafa;
        color: #6b7280;
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
        padding: 14px 16px;
        border-bottom: 2px solid #f0e6d3 !important;
        white-space: nowrap;
    }
    .table tbody td {
        padding: 14px 16px;
        font-size: 0.875rem;
        color: #374151;
        border-bottom: 1px solid #f9f5f0 !important;
        vertical-align: middle;
    }
    .table tbody tr:last-child td { border-bottom: none !important; }
    .table tbody tr:hover td { background: #fffbf5; }

    /* ORDER CODE */
    .order-code {
        font-family: 'Playfair Display', serif;
        color: var(--coffee-amber);
        font-weight: 700;
        font-size: 0.9rem;
    }

    /* AVATAR */
    .avatar-circle {
        width: 34px; height: 34px;
        background: #fef3c7;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.8rem; font-weight: 700;
        color: #92400e; flex-shrink: 0;
    }

    /* STATUS BADGES */
    .badge-status {
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .badge-selesai    { background: #d1fae5; color: #065f46; }
    .badge-diproses   { background: #fef3c7; color: #92400e; }
    .badge-dibatalkan { background: #fee2e2; color: #991b1b; }
    .badge-menunggu   { background: #e0f2fe; color: #075985; }

    /* ACTION BUTTONS */
    .btn-struk {
        background: #fef3c7; color: #92400e;
        border: none; border-radius: 8px;
        padding: 6px 14px; font-size: 0.8rem; font-weight: 600;
        text-decoration: none;
        display: inline-flex; align-items: center; gap: 4px;
        transition: all 0.2s;
    }
    .btn-struk:hover { background: var(--coffee-amber); color: var(--coffee-dark); }

    .btn-back-page {
        background: rgba(217,119,6,0.15);
        color: var(--coffee-amber);
        border: 1px solid rgba(217,119,6,0.3);
        border-radius: 10px;
        padding: 8px 20px;
        font-size: 0.85rem; font-weight: 600;
        text-decoration: none;
        display: inline-flex; align-items: center; gap: 6px;
        transition: all 0.2s;
    }
    .btn-back-page:hover { background: var(--coffee-amber); color: var(--coffee-dark); }

    /* EMPTY STATE */
    .empty-state {
        padding: 4rem 2rem;
        text-align: center;
    }

    /* PAGINATION */
    .pagination .page-link {
        border-radius: 8px !important;
        margin: 0 2px;
        color: var(--coffee-amber);
        border-color: #f0e6d3;
        font-size: 0.85rem;
    }
    .pagination .page-item.active .page-link {
        background: var(--coffee-amber);
        border-color: var(--coffee-amber);
        color: var(--coffee-dark);
        font-weight: 700;
    }
</style>

{{-- PAGE HEADER --}}
<div class="page-header">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h1><i class="bi bi-clock-history me-2"></i>Riwayat Pesanan</h1>
                <p>Semua transaksi yang telah dilakukan</p>
            </div>
            <a href="{{ route('kasir.index') }}" class="btn-back-page">
                <i class="bi bi-arrow-left"></i> Kembali ke Kasir
            </a>
        </div>
    </div>
</div>

<div class="container pb-5">

    {{-- STAT CARDS --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#fef3c7;">📋</div>
                    <div>
                        <div class="stat-number">{{ $pesanans->total() }}</div>
                        <div class="stat-label">Total Pesanan</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#d1fae5;">✅</div>
                    <div>
                        <div class="stat-number" style="color:#065f46;">
                            {{ $pesanans->getCollection()->where('status','selesai')->count() }}
                        </div>
                        <div class="stat-label">Selesai</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#fee2e2;">❌</div>
                    <div>
                        <div class="stat-number" style="color:#991b1b;">
                            {{ $pesanans->getCollection()->where('status','dibatalkan')->count() }}
                        </div>
                        <div class="stat-label">Dibatalkan</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon" style="background:#ede9fe;">💰</div>
                    <div>
                        <div class="stat-number" style="color:#5b21b6;font-size:1.1rem;">
                            Rp {{ number_format($pesanans->getCollection()->where('status','selesai')->sum('total'), 0, ',', '.') }}
                        </div>
                        <div class="stat-label">Pendapatan (halaman ini)</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- FILTER BAR --}}
    <div class="filter-bar">
        <form method="GET" action="{{ route('pesanan.riwayat') }}">
            <div class="row g-3 align-items-end">
                <div class="col-lg-5">
                    <label style="font-size:0.75rem;font-weight:600;color:#6b7280;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;display:block;">
                        <i class="bi bi-search me-1"></i> Cari Pesanan
                    </label>
                    <input type="text" name="search" class="filter-input"
                           placeholder="Cari kode pesanan atau nama pelanggan..."
                           value="{{ request('search') }}">
                </div>
                <div class="col-lg-3">
                    <label style="font-size:0.75rem;font-weight:600;color:#6b7280;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;display:block;">
                        <i class="bi bi-funnel me-1"></i> Status
                    </label>
                    <select name="status" class="filter-input" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="menunggu"   {{ request('status')=='menunggu'   ? 'selected' : '' }}>⏳ Menunggu</option>
                        <option value="diproses"   {{ request('status')=='diproses'   ? 'selected' : '' }}>⚙️ Diproses</option>
                        <option value="selesai"    {{ request('status')=='selesai'    ? 'selected' : '' }}>✅ Selesai</option>
                        <option value="dibatalkan" {{ request('status')=='dibatalkan' ? 'selected' : '' }}>❌ Dibatalkan</option>
                    </select>
                </div>
                <div class="col-lg-2">
                    <label style="font-size:0.75rem;font-weight:600;color:#6b7280;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;display:block;">
                        <i class="bi bi-calendar me-1"></i> Tanggal
                    </label>
                    <input type="date" name="tanggal" class="filter-input"
                           value="{{ request('tanggal') }}" onchange="this.form.submit()">
                </div>
                <div class="col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn w-100" style="background:var(--coffee-amber);color:var(--coffee-dark);font-weight:700;border-radius:10px;font-size:0.85rem;padding:9px;">
                        <i class="bi bi-search"></i> Cari
                    </button>
                    <a href="{{ route('pesanan.riwayat') }}" class="btn w-100" style="background:#f3f4f6;color:#6b7280;border-radius:10px;font-size:0.85rem;padding:9px;" title="Reset">
                        <i class="bi bi-x-circle"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- TABLE CARD --}}
    <div class="table-card">
        <div class="table-card-header">
            <div>
                <h6 class="mb-0 text-white fw-semibold">
                    <i class="bi bi-table me-2 text-warning"></i> Daftar Riwayat Pesanan
                </h6>
                <small style="color:#9a7c60;">{{ $pesanans->total() }} total pesanan ditemukan</small>
            </div>
        </div>

        @if($pesanans->count() > 0)
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Kasir</th>
                        <th class="text-end">Total</th>
                        <th class="text-center">Status</th>
                        <th>Tanggal</th>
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
                        <td style="color:#9ca3af;">{{ $pesanan->kasir->name ?? '-' }}</td>
                        <td class="text-end fw-bold" style="color:var(--coffee-dark);">
                            Rp {{ number_format($pesanan->total, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            @php
                                $cls = match($pesanan->status) {
                                    'selesai'    => 'badge-selesai',
                                    'diproses'   => 'badge-diproses',
                                    'dibatalkan' => 'badge-dibatalkan',
                                    default      => 'badge-menunggu',
                                };
                                $ico = match($pesanan->status) {
                                    'selesai'    => '✅',
                                    'diproses'   => '⚙️',
                                    'dibatalkan' => '❌',
                                    default      => '⏳',
                                };
                            @endphp
                            <span class="badge-status {{ $cls }}">{{ $ico }} {{ ucfirst($pesanan->status) }}</span>
                        </td>
                        <td>
                            <div style="font-size:0.85rem;color:#374151;">{{ $pesanan->created_at->format('d M Y') }}</div>
                            <div style="font-size:0.78rem;color:#9ca3af;">{{ $pesanan->created_at->format('H:i') }} WIB</div>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('pesanan.struk', $pesanan) }}" target="_blank" class="btn-struk">
                                <i class="bi bi-printer"></i> Struk
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($pesanans->hasPages())
        <div class="p-4" style="border-top:1px solid #f0e6d3;">
            {{ $pesanans->links() }}
        </div>
        @endif

        @else
        <div class="empty-state">
            <div style="font-size:4rem;opacity:0.3;">📋</div>
            <h5 style="font-family:'Playfair Display',serif;color:#6b7280;margin-top:1rem;">
                Belum Ada Riwayat Pesanan
            </h5>
            <p style="color:#9ca3af;font-size:0.9rem;">Pesanan yang selesai akan muncul di sini</p>
            <a href="{{ route('kasir.index') }}" class="btn-back-page mt-2">
                <i class="bi bi-plus-circle"></i> Buat Pesanan Baru
            </a>
        </div>
        @endif
    </div>

</div>
@endsection
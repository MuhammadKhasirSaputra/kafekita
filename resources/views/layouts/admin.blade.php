<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin - {{ config('app.name', 'Kafe Kita') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-display { font-family: 'Playfair Display', serif; }

        #sidebar { width: 256px; transition: width 0.25s cubic-bezier(.4,0,.2,1); }
        #sidebar.collapsed { width: 56px; }

        .sidebar-hide { opacity: 1; transition: opacity 0.15s; white-space: nowrap; overflow: hidden; }
        #sidebar.collapsed .sidebar-hide { opacity: 0; pointer-events: none; }

        .sidebar-tooltip {
            display: none;
            position: absolute;
            left: 52px;
            top: 50%;
            transform: translateY(-50%);
            background: #292524;
            color: #e7e5e4;
            font-size: 12px;
            padding: 4px 10px;
            border-radius: 6px;
            white-space: nowrap;
            z-index: 50;
            border: 1px solid #3f3f3e;
            pointer-events: none;
        }
        #sidebar.collapsed .nav-item:hover .sidebar-tooltip { display: block; }
        .nav-item { position: relative; }
    </style>
    @stack('styles')
</head>
<body class="bg-stone-100">
<div class="flex h-screen overflow-hidden">

    {{-- SIDEBAR --}}
    <aside id="sidebar" class="bg-stone-900 flex flex-col flex-shrink-0 overflow-hidden">

        {{-- LOGO + TOGGLE --}}
        <div class="p-5 border-b border-stone-700 flex items-center gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2 min-w-0">
                <span class="text-2xl flex-shrink-0">☕</span>
                <span class="font-display text-2xl text-amber-400 sidebar-hide">Kafe Kita</span>
            </a>
            <button id="sidebarToggle" aria-label="Toggle sidebar"
                    class="ml-auto flex-shrink-0 text-stone-500 hover:text-white hover:bg-stone-800 p-1.5 rounded-lg transition">
                <svg id="toggleIcon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18"/><path d="m14 9 3 3-3 3"/>
                </svg>
            </button>
        </div>

        {{-- NAVIGATION --}}
        <nav class="flex-1 p-4 overflow-y-auto space-y-1">

            <p class="sidebar-hide text-stone-500 text-xs uppercase tracking-widest px-3 py-2">Menu Utama</p>

            <a href="{{ route('admin.laporan') }}"
               class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
               {{ request()->routeIs('admin.laporan*') ? 'bg-amber-500 text-stone-900' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                <span class="flex-shrink-0 w-5 text-center">📊</span>
                <span class="sidebar-hide">Laporan</span>
                <span class="sidebar-tooltip">Laporan</span>
            </a>

            <a href="{{ route('admin.pesanan.index') }}"
               class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
               {{ request()->routeIs('admin.pesanan*') ? 'bg-amber-500 text-stone-900' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                <span class="flex-shrink-0 w-5 text-center">🧾</span>
                <span class="sidebar-hide">Pesanan</span>
                <span class="sidebar-tooltip">Pesanan</span>
            </a>

            <p class="sidebar-hide text-stone-500 text-xs uppercase tracking-widest px-3 py-2 pt-4">Manajemen</p>

            <a href="{{ route('admin.menu.index') }}"
               class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
               {{ request()->routeIs('admin.menu*') ? 'bg-amber-500 text-stone-900' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                <span class="flex-shrink-0 w-5 text-center">🍵</span>
                <span class="sidebar-hide">Menu</span>
                <span class="sidebar-tooltip">Menu</span>
            </a>

            <a href="{{ route('admin.kategori.index') }}"
               class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
               {{ request()->routeIs('admin.kategori*') ? 'bg-amber-500 text-stone-900' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                <span class="flex-shrink-0 w-5 text-center">🗂️</span>
                <span class="sidebar-hide">Kategori</span>
                <span class="sidebar-tooltip">Kategori</span>
            </a>

            <a href="{{ route('admin.user.index') }}"
               class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
               {{ request()->routeIs('admin.user*') ? 'bg-amber-500 text-stone-900' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                <span class="flex-shrink-0 w-5 text-center">👥</span>
                <span class="sidebar-hide">Pengguna</span>
                <span class="sidebar-tooltip">Pengguna</span>
            </a>

            <p class="sidebar-hide text-stone-500 text-xs uppercase tracking-widest px-3 py-2 pt-4">Lainnya</p>

            <a href="{{ route('kasir.index') }}"
               class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-stone-300 hover:bg-stone-800 hover:text-white transition">
                <span class="flex-shrink-0 w-5 text-center">🖥️</span>
                <span class="sidebar-hide">Halaman Kasir</span>
                <span class="sidebar-tooltip">Halaman Kasir</span>
            </a>

            <a href="{{ route('home') }}"
               class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium text-stone-300 hover:bg-stone-800 hover:text-white transition">
                <span class="flex-shrink-0 w-5 text-center">🏠</span>
                <span class="sidebar-hide">Halaman Depan</span>
                <span class="sidebar-tooltip">Halaman Depan</span>
            </a>

        </nav>

        {{-- USER INFO --}}
        <div class="p-4 border-t border-stone-700">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-full bg-amber-900 flex items-center justify-center text-amber-300 text-xs font-bold flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="sidebar-hide min-w-0">
                    <p class="text-stone-500 text-xs">Login sebagai:</p>
                    <p class="text-amber-400 text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                    <p class="text-stone-500 text-xs">{{ ucfirst(auth()->user()->role) }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit"
                        class="w-full bg-stone-800 hover:bg-red-900 text-stone-400 hover:text-red-400 text-xs py-2 px-3 rounded-lg transition flex items-center gap-2">
                    <span class="flex-shrink-0">→</span>
                    <span class="sidebar-hide">Logout</span>
                </button>
            </form>
        </div>

    </aside>

    {{-- MAIN CONTENT --}}
    <div class="flex-1 flex flex-col overflow-hidden">

        {{-- HEADER --}}
        <header class="bg-white border-b border-stone-200 px-6 py-4 flex items-center justify-between flex-shrink-0">
            <h1 class="text-lg font-semibold text-stone-800">@yield('title')</h1>
            <span class="text-sm text-stone-400">{{ now()->isoFormat('D MMMM YYYY') }}</span>
        </header>

        {{-- FLASH MESSAGES --}}
        @if(session('success'))
        <div class="mx-6 mt-4 bg-green-50 border border-green-300 text-green-800 px-4 py-3 rounded-xl flex justify-between items-center text-sm">
            <span>✅ {{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800 font-bold ml-4">✕</button>
        </div>
        @endif

        @if(session('error'))
        <div class="mx-6 mt-4 bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-xl flex justify-between items-center text-sm">
            <span>❌ {{ session('error') }}</span>
            <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800 font-bold ml-4">✕</button>
        </div>
        @endif

        {{-- PAGE CONTENT --}}
        <main class="flex-1 overflow-y-auto p-6">
            @yield('content')
        </main>

    </div>
</div>

<script>
    const sidebar   = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('sidebarToggle');
    const icon      = document.getElementById('toggleIcon');

    const iconOpen   = `<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18"/><path d="m14 9 3 3-3 3"/>`;
    const iconClosed = `<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18"/><path d="m10 9-3 3 3 3"/>`;

    let collapsed = localStorage.getItem('sb_collapsed') === 'true';

    function applyState() {
        sidebar.classList.toggle('collapsed', collapsed);
        icon.innerHTML = collapsed ? iconClosed : iconOpen;
        localStorage.setItem('sb_collapsed', collapsed);
    }

    applyState();
    toggleBtn.addEventListener('click', () => { collapsed = !collapsed; applyState(); });
</script>

@stack('scripts')
</body>
</html>
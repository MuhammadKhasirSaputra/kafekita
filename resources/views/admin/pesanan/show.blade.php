@extends('layouts.admin')
@section('title', 'Detail Pesanan')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="font-mono text-lg font-bold text-amber-600">{{ $pesanan->kode_pesanan }}</p>
                <p class="text-stone-500 text-sm">{{ $pesanan->created_at->format('d F Y, H:i') }}</p>
            </div>
            <a href="{{ route('admin.pesanan.struk', $pesanan) }}" target="_blank"
               class="bg-amber-500 hover:bg-amber-600 text-stone-900 font-semibold px-4 py-2 rounded-lg text-sm transition">
                🖨️ Cetak Struk
            </a>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="bg-stone-50 rounded-lg p-3">
                <p class="text-xs text-stone-500">Pelanggan</p>
                <p class="font-semibold">{{ $pesanan->nama_pelanggan }}</p>
            </div>
            <div class="bg-stone-50 rounded-lg p-3">
                <p class="text-xs text-stone-500">Kasir</p>
                <p class="font-semibold">{{ $pesanan->user->name }}</p>
            </div>
            <div class="bg-stone-50 rounded-lg p-3">
                <p class="text-xs text-stone-500">Status</p>
                <p class="font-semibold capitalize">{{ str_replace('_', ' ', $pesanan->status) }}</p>
            </div>
            <div class="bg-stone-50 rounded-lg p-3">
                <p class="text-xs text-stone-500">Catatan</p>
                <p class="font-semibold">{{ $pesanan->catatan ?? '-' }}</p>
            </div>
        </div>

        <h3 class="font-semibold text-stone-800 mb-3">Item Pesanan</h3>
        <div class="divide-y divide-stone-100 mb-6">
            @foreach($pesanan->detailPesanans as $item)
            <div class="flex items-center justify-between py-3">
                <div>
                    <p class="font-medium">{{ $item->menu->nama }}</p>
                    <p class="text-stone-500 text-xs">
                        {{ $item->qty }} x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                    </p>
                </div>
                <p class="font-semibold text-amber-600">
                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                </p>
            </div>
            @endforeach
        </div>

        <div class="border-t border-stone-200 pt-4 space-y-2">
            <div class="flex justify-between text-sm">
                <span class="text-stone-500">Subtotal</span>
                <span>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="text-stone-500">Pajak (10%)</span>
                <span>Rp {{ number_format($pesanan->pajak, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between font-bold text-lg border-t border-stone-200 pt-2">
                <span>Total Bayar</span>
                <span class="text-amber-600">Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="mt-6">
            <a href="{{ route('admin.pesanan.index') }}"
               class="text-stone-500 hover:text-stone-700 text-sm transition">
                ← Kembali ke Daftar Pesanan
            </a>
        </div>
    </div>
</div>
@endsection
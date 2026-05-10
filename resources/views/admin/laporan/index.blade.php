@extends('layouts.admin')
@section('title', 'Laporan Transaksi')

@section('content')
{{-- FILTER --}}
<div class="bg-white rounded-2xl shadow-sm p-6 mb-6">
    <form method="GET" action="{{ route('admin.laporan') }}" class="flex flex-wrap gap-4 items-end">
        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" value="{{ $mulai }}"
                   class="border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
        </div>
        <div>
            <label class="block text-sm font-medium text-stone-700 mb-1">Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" value="{{ $selesai }}"
                   class="border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400">
        </div>
        <button type="submit"
                class="bg-amber-500 hover:bg-amber-600 text-stone-900 font-semibold px-5 py-2 rounded-lg text-sm transition">
            Filter
        </button>
        <a href="{{ route('admin.laporan.pdf', ['tanggal_mulai' => $mulai, 'tanggal_selesai' => $selesai]) }}"
           target="_blank"
           class="bg-red-500 hover:bg-red-600 text-white font-semibold px-5 py-2 rounded-lg text-sm transition">
            🖨️ Cetak PDF
        </a>
        <a href="{{ route('admin.laporan.excel', ['tanggal_mulai' => $mulai, 'tanggal_selesai' => $selesai]) }}"
           class="bg-green-500 hover:bg-green-600 text-white font-semibold px-5 py-2 rounded-lg text-sm transition">
            📊 Export Excel
        </a>
    </form>
</div>

{{-- SUMMARY --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl shadow-sm p-5">
        <p class="text-stone-500 text-sm">Total Transaksi</p>
        <p class="font-display text-3xl font-bold text-stone-800 mt-1">{{ $pesanans->count() }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm p-5">
        <p class="text-stone-500 text-sm">Total Pendapatan</p>
        <p class="font-display text-3xl font-bold text-amber-600 mt-1">
            Rp {{ number_format($total_pendapatan, 0, ',', '.') }}
        </p>
    </div>
    <div class="bg-white rounded-2xl shadow-sm p-5">
        <p class="text-stone-500 text-sm">Rata-rata per Transaksi</p>
        <p class="font-display text-3xl font-bold text-stone-800 mt-1">
            Rp {{ $pesanans->count() > 0 ? number_format($total_pendapatan / $pesanans->count(), 0, ',', '.') : 0 }}
        </p>
    </div>
</div>

{{-- TABEL --}}
<div class="bg-white rounded-2xl shadow-sm p-6">
    <h2 class="font-semibold text-stone-800 mb-4">
        Detail Transaksi ({{ $mulai }} s/d {{ $selesai }})
    </h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-stone-50 text-stone-600">
                    <th class="px-4 py-3 text-left rounded-l-lg">No</th>
                    <th class="px-4 py-3 text-left">Kode</th>
                    <th class="px-4 py-3 text-left">Pelanggan</th>
                    <th class="px-4 py-3 text-left">Kasir</th>
                    <th class="px-4 py-3 text-right">Subtotal</th>
                    <th class="px-4 py-3 text-right">Pajak</th>
                    <th class="px-4 py-3 text-right">Total Bayar</th>
                    <th class="px-4 py-3 text-center rounded-r-lg">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($pesanans as $i => $pesanan)
                <tr class="hover:bg-amber-50 transition">
                    <td class="px-4 py-3 text-stone-500">{{ $i + 1 }}</td>
                    <td class="px-4 py-3 font-mono text-xs font-semibold text-amber-700">
                        {{ $pesanan->kode_pesanan }}
                    </td>
                    <td class="px-4 py-3 font-medium">{{ $pesanan->nama_pelanggan }}</td>
                    <td class="px-4 py-3 text-stone-500">{{ $pesanan->user->name }}</td>
                    <td class="px-4 py-3 text-right">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right">Rp {{ number_format($pesanan->pajak, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-right font-semibold text-amber-600">
                        Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-3 text-center text-stone-500 text-xs">
                        {{ $pesanan->created_at->format('d/m/Y H:i') }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-stone-400">
                        Tidak ada transaksi pada periode ini
                    </td>
                </tr>
                @endforelse
            </tbody>
            @if($pesanans->count() > 0)
            <tfoot>
                <tr class="bg-amber-50 font-bold">
                    <td colspan="6" class="px-4 py-3 text-right">Total Pendapatan:</td>
                    <td class="px-4 py-3 text-right text-amber-600">
                        Rp {{ number_format($total_pendapatan, 0, ',', '.') }}
                    </td>
                    <td></td>
                </tr>
            </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
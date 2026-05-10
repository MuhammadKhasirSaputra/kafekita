@extends('layouts.admin')
@section('title', 'Daftar Pesanan')

@section('content')
<div class="bg-white rounded-2xl shadow-sm p-6">
    <div class="flex items-center justify-between mb-6">
        <h2 class="font-semibold text-stone-800">Semua Pesanan</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-stone-50 text-stone-600">
                    <th class="px-4 py-3 text-left rounded-l-lg">Kode</th>
                    <th class="px-4 py-3 text-left">Pelanggan</th>
                    <th class="px-4 py-3 text-left">Kasir</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-center">Tanggal</th>
                    <th class="px-4 py-3 text-center rounded-r-lg">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse($pesanans as $pesanan)
                <tr class="hover:bg-amber-50 transition">
                    <td class="px-4 py-3 font-mono text-xs font-semibold text-amber-700">
                        {{ $pesanan->kode_pesanan }}
                    </td>
                    <td class="px-4 py-3 font-medium">{{ $pesanan->nama_pelanggan }}</td>
                    <td class="px-4 py-3 text-stone-500">{{ $pesanan->user->name }}</td>
                    <td class="px-4 py-3 text-right font-semibold">
                        Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}
                    </td>
                    <td class="px-4 py-3 text-center">
                        @php
                            $statusColor = [
                                'pending'      => 'bg-yellow-100 text-yellow-700',
                                'diproses'     => 'bg-blue-100 text-blue-700',
                                'sedang_dibuat'=> 'bg-orange-100 text-orange-700',
                                'selesai'      => 'bg-green-100 text-green-700',
                                'dibatalkan'   => 'bg-red-100 text-red-700',
                            ][$pesanan->status] ?? 'bg-stone-100 text-stone-700';
                        @endphp
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $statusColor }}">
                            {{ ucfirst(str_replace('_', ' ', $pesanan->status)) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center text-stone-500 text-xs">
                        {{ $pesanan->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex gap-2 justify-center">
                            <a href="{{ route('admin.pesanan.show', $pesanan) }}"
                               class="bg-amber-100 hover:bg-amber-200 text-amber-700 px-3 py-1 rounded-lg text-xs font-medium transition">
                                Detail
                            </a>
                            <a href="{{ route('admin.pesanan.struk', $pesanan) }}" target="_blank"
                               class="bg-stone-100 hover:bg-stone-200 text-stone-700 px-3 py-1 rounded-lg text-xs font-medium transition">
                                🖨️ Struk
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-8 text-center text-stone-400">Belum ada pesanan</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $pesanans->links() }}</div>
</div>
@endsection
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Courier New', monospace; font-size: 11px; padding: 10px; color: #000; }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .divider { border-top: 1px dashed #000; margin: 6px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 1px 0; vertical-align: top; }
        .shop-name { font-size: 16px; font-weight: bold; letter-spacing: 2px; }
        .total-row td { font-weight: bold; font-size: 13px; padding-top: 4px; }
    </style>
</head>
<body>
    <div class="center">
        <p class="shop-name">KAFE KITA</p>
        <p>Jl. Kopi Nikmat No. 1</p>
        <p>Telp: (021) 123-4567</p>
    </div>

    <div class="divider"></div>

    <table>
        <tr>
            <td>No Pesanan</td>
            <td class="right">{{ $pesanan->kode_pesanan }}</td>
        </tr>
        <tr>
            <td>Pelanggan</td>
            <td class="right">{{ $pesanan->nama_pelanggan }}</td>
        </tr>
        <tr>
            <td>Kasir</td>
            <td class="right">{{ $pesanan->user->name }}</td>
        </tr>
        <tr>
            <td>Tanggal</td>
            <td class="right">{{ $pesanan->created_at->format('d/m/Y H:i') }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <table>
        @foreach($pesanan->detailPesanans as $item)
        <tr>
            <td colspan="2" class="bold">{{ $item->menu->nama }}</td>
        </tr>
        <tr>
            <td>{{ $item->qty }} x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
            <td class="right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>

    <div class="divider"></div>

    <table>
        <tr>
            <td>Subtotal</td>
            <td class="right">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Pajak (10%)</td>
            <td class="right">Rp {{ number_format($pesanan->pajak, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="divider"></div>

    <table>
        <tr class="total-row">
            <td>TOTAL BAYAR</td>
            <td class="right">Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</td>
        </tr>
    </table>

    @if($pesanan->catatan)
    <div class="divider"></div>
    <p><span class="bold">Catatan:</span> {{ $pesanan->catatan }}</p>
    @endif

    <div class="divider"></div>
    <div class="center">
        <p>Terima kasih telah berkunjung!</p>
        <p>Sampai jumpa kembali ☕</p>
    </div>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #d97706; padding-bottom: 15px; }
        .header h1 { font-size: 20px; color: #92400e; letter-spacing: 1px; }
        .header p { color: #666; font-size: 10px; margin-top: 4px; }
        .info-box { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .info-item { background: #fef3c7; padding: 8px 12px; border-radius: 6px; }
        .info-item .label { font-size: 9px; color: #92400e; text-transform: uppercase; }
        .info-item .value { font-size: 14px; font-weight: bold; color: #78350f; margin-top: 2px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #78350f; color: white; padding: 8px 6px; text-align: left; font-size: 10px; }
        td { padding: 6px; border-bottom: 1px solid #e5e7eb; font-size: 10px; }
        tr:nth-child(even) td { background: #fef9f0; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        tfoot td { background: #fef3c7 !important; font-weight: bold; border-top: 2px solid #d97706; }
        .footer { margin-top: 20px; text-align: center; color: #999; font-size: 9px; border-top: 1px solid #e5e7eb; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>☕ KAFE KITA</h1>
        <p>Laporan Transaksi Periode {{ \Carbon\Carbon::parse($mulai)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($selesai)->format('d F Y') }}</p>
        <p>Dicetak: {{ now()->format('d F Y, H:i') }}</p>
    </div>

    <div class="info-box">
        <div class="info-item">
            <div class="label">Total Transaksi</div>
            <div class="value">{{ $pesanans->count() }}</div>
        </div>
        <div class="info-item">
            <div class="label">Total Pendapatan</div>
            <div class="value">Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</div>
        </div>
        <div class="info-item">
            <div class="label">Rata-rata</div>
            <div class="value">Rp {{ $pesanans->count() > 0 ? number_format($total_pendapatan / $pesanans->count(), 0, ',', '.') : 0 }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Pesanan</th>
                <th>Pelanggan</th>
                <th>Kasir</th>
                <th class="text-right">Subtotal</th>
                <th class="text-right">Pajak</th>
                <th class="text-right">Total Bayar</th>
                <th class="text-center">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesanans as $i => $pesanan)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $pesanan->kode_pesanan }}</td>
                <td>{{ $pesanan->nama_pelanggan }}</td>
                <td>{{ $pesanan->user->name }}</td>
                <td class="text-right">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($pesanan->pajak, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($pesanan->total_bayar, 0, ',', '.') }}</td>
                <td class="text-center">{{ $pesanan->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center" style="padding:20px">Tidak ada transaksi</td>
            </tr>
            @endforelse
        </tbody>
        @if($pesanans->count() > 0)
        <tfoot>
            <tr>
                <td colspan="6" class="text-right">Total Pendapatan:</td>
                <td class="text-right">Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">
        <p>© {{ date('Y') }} Kafe Kita - Dokumen ini digenerate otomatis oleh sistem</p>
    </div>
</body>
</html>
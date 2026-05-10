<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Exports\LaporanExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class PesananController extends Controller
{
    public function index()
    {
        $pesanans = Pesanan::with('user', 'detailPesanans.menu')
                           ->latest()->paginate(15);
        return view('admin.pesanan.index', compact('pesanans'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load('detailPesanans.menu', 'user');
        return view('admin.pesanan.show', compact('pesanan'));
    }

    public function laporan(Request $request)
    {
        $mulai   = $request->tanggal_mulai ?? now()->format('Y-m-d');
        $selesai = $request->tanggal_selesai ?? now()->format('Y-m-d');

        $pesanans = Pesanan::whereBetween('created_at', [
                        $mulai . ' 00:00:00',
                        $selesai . ' 23:59:59'
                    ])
                    ->where('status', 'selesai')
                    ->with('user', 'detailPesanans.menu')
                    ->get();

        $total_pendapatan = $pesanans->sum('total_bayar');

        return view('admin.laporan.index', compact('pesanans', 'total_pendapatan', 'mulai', 'selesai'));
    }

    public function cetakStruk(Pesanan $pesanan)
    {
        $pesanan->load('detailPesanans.menu', 'user');
        $pdf = Pdf::loadView('pdf.struk', compact('pesanan'))
                  ->setPaper([0, 0, 226.77, 500], 'portrait');
        return $pdf->stream('struk-' . $pesanan->kode_pesanan . '.pdf');
    }

    public function cetakLaporan(Request $request)
    {
        $mulai   = $request->tanggal_mulai ?? now()->format('Y-m-d');
        $selesai = $request->tanggal_selesai ?? now()->format('Y-m-d');

        $pesanans = Pesanan::whereBetween('created_at', [
                        $mulai . ' 00:00:00',
                        $selesai . ' 23:59:59'
                    ])
                    ->where('status', 'selesai')
                    ->with('user', 'detailPesanans.menu')
                    ->get();

        $total_pendapatan = $pesanans->sum('total_bayar');

        $pdf = Pdf::loadView('pdf.laporan', compact('pesanans', 'total_pendapatan', 'mulai', 'selesai'))
                  ->setPaper('a4', 'portrait');
        return $pdf->stream('laporan-' . $mulai . '-sd-' . $selesai . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $mulai   = $request->tanggal_mulai ?? now()->format('Y-m-d');
        $selesai = $request->tanggal_selesai ?? now()->format('Y-m-d');
        return Excel::download(new LaporanExport($mulai, $selesai), 'laporan-' . $mulai . '-sd-' . $selesai . '.xlsx');
    }

    public function create() {}
    public function store(Request $request) {}
    public function edit(Pesanan $pesanan) {}
    public function update(Request $request, Pesanan $pesanan) {}
    public function destroy(Pesanan $pesanan) {}
}
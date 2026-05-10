<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\Kategori;
use App\Models\DetailPesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KasirController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::with('menus')->get();
        $menus     = Menu::where('tersedia', true)->with('kategori')->get();
        $pesanans  = Pesanan::with('detailPesanans.menu')
                            ->whereDate('created_at', today())
                            ->latest()
                            ->get();

        return view('kasir.index', compact('kategoris', 'menus', 'pesanans'));
    }

    /**
     * Buat pesanan baru.
     * Dipanggil via fetch() dari kasir blade — wajib return JSON.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan'  => 'required|string|max:100',
            'items'           => 'required|array|min:1',
            'items.*.menu_id' => 'required|exists:menus,id',
            'items.*.qty'     => 'required|integer|min:1',
        ]);

        $total = 0;
        $items = [];

        foreach ($request->items as $item) {
            $menu     = Menu::findOrFail($item['menu_id']);
            $subtotal = $menu->harga * $item['qty'];
            $total   += $subtotal;
            $items[]  = [
                'menu_id'      => $menu->id,
                'qty'          => $item['qty'],
                'harga_satuan' => $menu->harga,
                'subtotal'     => $subtotal,
            ];
        }

        // PPN 11%
        $pajak       = (int) round($total * 0.11);
        $total_bayar = $total + $pajak;

        $pesanan = Pesanan::create([
            'user_id'        => auth()->id(),
            'kode_pesanan'   => 'ORD-' . strtoupper(Str::random(8)),
            'nama_pelanggan' => $request->nama_pelanggan,
            'catatan'        => $request->catatan,
            'status'         => 'menunggu',
            'total'          => $total,
            'pajak'          => $pajak,
            'total_bayar'    => $total_bayar,
        ]);

        foreach ($items as $item) {
            $pesanan->detailPesanans()->create($item);
        }

        // ✅ Return JSON — karena dipanggil via fetch() dari blade
        return response()->json([
            'success' => true,
            'message' => "Pesanan {$pesanan->kode_pesanan} berhasil dibuat!",
            'pesanan' => $pesanan->load('detailPesanans.menu'),
        ]);
    }

    /**
     * Tandai pesanan sebagai bayar tunai (Cash).
     * Dipanggil via fetch() dari modal pembayaran.
     */
    public function bayarCash(Pesanan $pesanan)
    {
        $pesanan->update([
            'metode_bayar' => 'cash',
            'status'       => 'diproses',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pesanan dicatat sebagai bayar tunai.',
        ]);
    }

    /**
     * Update status pesanan dari dropdown tabel.
     * Dipanggil via form POST biasa — return redirect.
     */
    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai,dibatalkan',
        ]);

        $pesanan->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function riwayat(Request $request)
    {
        $pesanans = Pesanan::with('detailPesanans.menu', 'user')
                           ->latest()
                           ->paginate(15);

        return view('kasir.riwayat', compact('pesanans'));
    }

    public function struk(Pesanan $pesanan)
    {
        $pesanan->load('detailPesanans.menu');
        return view('pdf.struk', compact('pesanan'));
    }
}
<?php
namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class MidtransController extends Controller
{
    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    // Generate Snap Token untuk popup pembayaran
    public function getToken(Request $request)
    {
        $pesanan = Pesanan::with('detailPesanans.menu')->findOrFail($request->pesanan_id);

        $params = [
            'transaction_details' => [
                'order_id'     => $pesanan->kode_pesanan,
                'gross_amount' => (int) $pesanan->total_bayar,
            ],
            'customer_details' => [
                'first_name' => $pesanan->nama_pelanggan,
            ],
            'item_details' => $pesanan->detailPesanans->map(fn($d) => [
                'id'       => $d->menu_id,
                'price'    => (int) $d->harga_satuan,
                'quantity' => $d->qty,
                'name'     => $d->menu->nama,
            ])->toArray(),
        ];

        $snapToken = Snap::getSnapToken($params);

        $pesanan->update(['payment_token' => $snapToken]);

        return response()->json(['token' => $snapToken]);
    }

    // Webhook — Midtrans panggil ini otomatis setelah bayar
    public function webhook(Request $request)
    {
        $notif = new Notification();

        $transactionStatus = $notif->transaction_status;
        $orderId           = $notif->order_id;
        $paymentType       = $notif->payment_type;

        $pesanan = Pesanan::where('kode_pesanan', $orderId)->first();
        if (!$pesanan) return response('not found', 404);

        if (in_array($transactionStatus, ['capture', 'settlement'])) {
            $pesanan->update([
                'status'       => 'diproses',
                'metode_bayar' => $paymentType,
            ]);
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $pesanan->update(['status' => 'dibatalkan']);
        }

        return response('OK', 200);
    }
}
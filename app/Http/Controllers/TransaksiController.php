<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\CoreApi;
use Midtrans\Transaction;
use Illuminate\Support\Facades\Log;

class TransaksiController extends Controller
{
    public function store(Request $request) {
    Config::$serverKey = config('midtrans.server_key');
    Config::$isProduction = config('midtrans.is_production');
    Config::$isSanitized = true;
    Config::$is3ds = true;


    $request->validate([
        'metode' => 'required|string',
        'cart' => 'required|array|min:1'
    ]);

    DB::beginTransaction();

    try {

        $total = 0;

        foreach ($request->cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        $transaksi = Transaksi::create([
            'kode_transaksi' => 'TRX-' . time(),
            'id_user' => auth()->user()->id,
            'total' => $total,
            'metode_bayar' => $request->metode,
            'tanggal' => now(), 
            'status_pembayaran' => 'paid'
        ]);

        foreach ($request->cart as $item) {
            DetailTransaksi::create([
                'id_transaksi' => $transaksi->id,
                'id_menu' => $item['id'],
                'harga' => $item['harga'],
                'qty' => $item['qty'],
                'subtotal' => $item['harga'] * $item['qty']
            ]);
        }

        if($request->metode == 'cash') {

            DB::commit();

            return response()->json([
                'success' => true,
                'type' => 'cash',
                'transaksi' => $transaksi->load('detailTransaksi.menu')
            ]);
        }
        
        if($request->metode == 'qris') {

            $response = CoreApi::charge([
                'payment_type' => 'qris',
                'transaction_details' => [
                    'order_id' => $transaksi->kode_transaksi,
                    'gross_amount' => (int) $transaksi->total
                ]
            ]);

            $qrUrl = null;

            foreach($response->actions as $action)
            {
                if($action->name === 'generate-qr-code-v2')
                {
                    $qrUrl = $action->url;
                    break;
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'type' => 'qris',
                'transaksi_id' => $transaksi->id,
                'kode_transaksi' => $transaksi->kode_transaksi,
                'qr_url' => $qrUrl,
                'expiry_time' => $response->expiry_time,
                'transaksi' => $transaksi->load('detailTransaksi.menu')
            ]);
        }

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'error' => $e->getMessage()
        ], 500);
    }
}

    public function testQris() {
        
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $response = CoreApi::charge([
            'payment_type' => 'qris',
            'transaction_details' => [
                'order_id' => 'TEST-' . time(),
                'gross_amount' => 10000
            ]
        ]);

        $qrUrl = null;

        foreach ($response->actions as $action) {

            if ($action->name === 'generate-qr-code-v2') {
                $qrUrl = $action->url;
                break;
            }

        }
    }

    public function callback(Request $request) {
        
        Log::info('========================');
        Log::info('CALLBACK MASUK');
        Log::info($request->all());

        // $transaksi = Transaksi::where(
        //     'kode_transaksi',
        //     $request->order_id
        // )->first();

        // if (!$transaksi) {
        //     return response()->json([
        //         'message' => 'Transaction not found'
        //     ], 404);
        // }

        // switch ($request->transaction_status) {
        //     case 'settlement':
        //         $transaksi->status_pembayaran = 'paid';
        //         break;

        //     case 'expire':
        //         $transaksi->status_pembayaran = 'expired';
        //         break;

        //     case 'cancel':
        //         $transaksi->status_pembayaran = 'cancelled';
        //         break;

        //     default:
        //         $transaksi->status_pembayaran = 'pending';
        //         break;
        // }

        // $transaksi->save();

        return response()->json([
            'success' => true
        ], 200);
    }

    public function status($id) {
         $transaksi = Transaksi::find($id);

        if (!$transaksi) {
            return response()->json([
                'message' => 'Not found'
            ], 404);
        }

        return response()->json([
            'status' => $transaksi->status_pembayaran
        ]);
    }


    public function cancel($id) {
        $transaksi = Transaksi::findOrFail($id);
    
        if ($transaksi->status_pembayaran == 'pending') {
    
            $transaksi->status_pembayaran = 'cancelled';
            $transaksi->save();
    
        }
    
        return response()->json([
            'success' => true
        ]);
    }

    public function simulatePaid($id)
{
    $transaksi = Transaksi::findOrFail($id);

    $transaksi->update([
        'status_pembayaran' => 'paid'
    ]);

    return response()->json([
        'success' => true
    ]);
}

public function receipt($id)
{
    $transaksi = Transaksi::with('detailTransaksi.menu')
        ->findOrFail($id);

    return response()->json($transaksi);
}
}

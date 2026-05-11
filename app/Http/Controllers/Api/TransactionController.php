<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Vanmart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function history()
    {
        // Ambil transaksi beserta data barangnya (vanmart)
        $transactions = Transaction::with('vanmart')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $transactions
        ]);
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:vanmarts,id',
            'quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:COD,Transfer',
        ]);

        $product = Vanmart::findOrFail($request->product_id);

        if ($product->stok < $request->quantity) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient stock'
            ], 400);
        }

        $transaction = Transaction::create([
            'user_id' => Auth::id(),
            'vanmart_id' => $product->id,
            'jumlah' => $request->quantity,
            'total_harga' => $product->harga * $request->quantity,
            'status_pembayaran' => 'Pending',
            'metode_pembayaran' => $request->payment_method,
            'status' => 'Processing',
        ]);

        $product->decrement('stok', $request->quantity);

        event(new \App\Events\NewTransaction($transaction));

        return response()->json([
            'success' => true,
          'message' => 'Purchase successful',
            'data' => $transaction
        ]);
    }
}

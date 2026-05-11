<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vanmart;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class BuyerController extends Controller
{
    public function show($id)
    {
        $product = Vanmart::findOrFail($id);
        return view('buyer.show', compact('product'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:vanmarts,id',
            'metode_pembayaran' => 'required|in:COD,Transfer',
            'jumlah' => 'required|integer|min:1',
        ]);

        $product = Vanmart::findOrFail($request->product_id);

        Transaction::create([
            'user_id' => Auth::id(),
            'vanmart_id' => $product->id,
            'jumlah' => $request->jumlah,
            'total_harga' => $product->harga * $request->jumlah,
            'status_pembayaran' => 'Pending',
            'metode_pembayaran' => $request->metode_pembayaran,
        ]);

        // Reduce stock
        $product->decrement('stok', $request->jumlah);

        return redirect()->route('history')->with('success', 'Purchase successful! Check your history.');
    }
    public function history()
    {
        $transactions = Transaction::with('vanmart')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
            
        return view('history', compact('transactions'));
    }

    public function showTransaction($id)
    {
        $transaction = Transaction::with('vanmart')
            ->where('user_id', Auth::id())
            ->findOrFail($id);
            
        return view('buyer.history_show', compact('transaction'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'tiktok' => 'nullable|string',
        ]);

        $user->update([
            'name' => $request->name,
            'alamat' => $request->alamat,
            'tiktok' => $request->tiktok,
        ]);

        return back()->with('success', 'Profile updated successfully!');
    }
}

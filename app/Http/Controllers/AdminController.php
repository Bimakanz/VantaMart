<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Vanmart;
use App\Models\Transaction;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $totalProducts = Vanmart::count();
        $totalOrders = Transaction::count();
        $totalRevenue = Transaction::where('status', 'Completed')->sum('total_harga');

        return view('admin.dashboard', compact('totalProducts', 'totalOrders', 'totalRevenue'));
    }

    public function products()
    {
        $products = Vanmart::all();
        return view('admin.products', compact('products'));
    }

    public function orders()
    {
        $transactions = Transaction::with(['user', 'vanmart'])->latest()->paginate(5);
        return view('admin.orders', compact('transactions'));
    }

    public function showOrder($id)
    {
        $order = Transaction::with(['user', 'vanmart'])->findOrFail($id);
        return view('admin.orders_show', compact('order'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Processing,Packing,Shipping,Completed'
        ]);

        $order = Transaction::findOrFail($id);
        $order->update(['status' => $request->status]);

        event(new \App\Events\OrderStatusUpdated($order));

        return redirect()->back()->with('success', 'Order status updated successfully!');
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'img_source' => 'required|in:file,url',
            'gambar_file' => 'required_if:img_source,file|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar_url' => 'required_if:img_source,url|nullable|url',
        ]);

        $productData = $request->only(['nama_barang', 'deskripsi', 'harga', 'stok']);

        if ($request->img_source === 'file') {
            $path = $request->file('gambar_file')->store('products', 'public');
            $productData['gambar'] = $path;
        } else {
            $productData['gambar'] = $request->gambar_url;
        }

        Vanmart::create($productData);

        return back()->with('success', 'Product added successfully!');
    }

    public function showProduct($id)
    {
        $product = Vanmart::findOrFail($id);
        return view('admin.show', compact('product'));
    }

    public function editProduct($id)
    {
        $product = Vanmart::findOrFail($id);
        return view('admin.edit', compact('product'));
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Vanmart::findOrFail($id);
        
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'img_source' => 'required|in:file,url,current',
            'gambar_file' => 'required_if:img_source,file|image|mimes:jpeg,png,jpg,gif|max:2048',
            'gambar_url' => 'required_if:img_source,url|nullable|url',
        ]);

        $productData = $request->only(['nama_barang', 'deskripsi', 'harga', 'stok']);

        if ($request->img_source === 'file') {
            $path = $request->file('gambar_file')->store('products', 'public');
            $productData['gambar'] = $path;
        } elseif ($request->img_source === 'url') {
            $productData['gambar'] = $request->gambar_url;
        }
        // If current, 'gambar' stays the same

        $product->update($productData);

        return redirect()->route('admin.products')->with('success', 'Product updated successfully!');
    }

    public function destroyProduct($id)
    {
        $product = Vanmart::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Product deleted successfully!');
    }
}

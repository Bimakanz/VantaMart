<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vanmart;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Vanmart::all()->map(function ($product) {
            $image = $product->gambar;
            if ($image && str_starts_with($image, 'products/')) {
                $image = asset('storage/' . $image);
            }

            return [
                'id' => $product->id,
                'name' => $product->nama_barang,
                'description' => $product->deskripsi,
                'price' => $product->harga,
                'stock' => $product->stok,
                'image' => $image,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    public function show($id)
    {
        $product = Vanmart::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $image = $product->gambar;
        if ($image && str_starts_with($image, 'products/')) {
            $image = asset('storage/' . $image);
        }

        return response()->json([
            'success' => true,
            'product' => [
                'id' => $product->id,
                'name' => $product->nama_barang,
                'description' => $product->deskripsi,
                'price' => $product->harga,
                'stock' => $product->stok,
                'image' => $image,
            ]
        ]);
    }
}

@extends('layouts.user')

@section('title', 'Katalog Produk')

@section('content')
<div class="header">
    <h1>Product<br>Catalog</h1>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 40px;">
    @forelse($products as $product)
    <div class="vanta-card">
        <div style="width: 100%; height: 200px; background: #222; border: 3px solid #fff; margin-bottom: 20px; position: relative; overflow: hidden;">
            @if($product->gambar)
                @if(Str::startsWith($product->gambar, 'products/'))
                    <img src="{{ asset('storage/' . $product->gambar) }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <img src="{{ $product->gambar }}" style="width: 100%; height: 100%; object-fit: cover;">
                @endif
            @else
                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-weight: 900; opacity: 0.2; font-size: 2rem;">NO IMAGE</div>
            @endif
            <div style="position: absolute; bottom: 10px; right: 10px; background: var(--primary); color: #000; padding: 5px 10px; font-weight: 900; font-size: 0.8rem; border: 2px solid #000;">
                {{ $product->jenis_pembayaran }}
            </div>
        </div>
        <h3 style="font-size: 1.5rem; text-transform: uppercase; margin-bottom: 10px;">{{ $product->nama_barang }}</h3>
        <p style="opacity: 0.7; font-size: 0.9rem; margin-bottom: 20px; line-height: 1.4;">{{ Str::limit($product->deskripsi, 80) }}</p>
        
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div style="font-size: 1.2rem; font-weight: 900; color: var(--primary);">BTC {{ number_format($product->harga, 0, ',', '.') }}</div>
            <a href="{{ route('buyer.products.show', $product->id) }}" class="btn" style="padding: 8px 15px; font-size: 0.8rem; text-decoration: none;">Detail</a>
        </div>
    </div>
    @empty
    <div style="grid-column: 1/-1; text-align: center; padding: 100px; border: 4px dashed #333;">
        <h2 style="opacity: 0.3; text-transform: uppercase;">No Product Yet.</h2>
    </div>
    @endforelse
</div>
@endsection

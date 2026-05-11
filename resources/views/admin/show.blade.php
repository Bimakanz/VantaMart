@extends('layouts.admin')

@section('title', 'Product Details')

@section('content')
<div style="margin-bottom: 40px;">
    <a href="{{ route('admin.products') }}" class="btn" style="background: var(--primary); color: #fff; text-decoration: none; font-size: 0.8rem; box-shadow: 4px 4px 0px #fff; border: 2px solid #fff; padding: 10px 20px;">BACK TO LIST</a>
</div>

<div class="header">
    <h1>Product<br>Details</h1>
</div>

<div style="display: grid; grid-template-columns: 400px 1fr; gap: 40px;">
    <div class="vanta-card" style="padding: 10px;">
        <div style="width: 100%; height: 400px; background: #000; border: 4px solid #fff; position: relative; overflow: hidden;">
            @if(Str::startsWith($product->gambar, 'products/'))
                <img src="{{ asset('storage/' . $product->gambar) }}" style="width: 100%; height: 100%; object-fit: cover;">
            @else
                <img src="{{ $product->gambar }}" style="width: 100%; height: 100%; object-fit: cover;">
            @endif
        </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: 30px;">
        <div class="vanta-card" style="position: relative;">
            <!-- Floating Payment Badge -->
            <div style="position: absolute; top: -15px; right: -15px; background: var(--primary); color: #000; padding: 8px 20px; font-weight: 900; text-transform: uppercase; border: 3px solid #fff; box-shadow: 5px 5px 0px #000; font-size: 0.8rem; z-index: 10;">
                {{ $product->jenis_pembayaran }}
            </div>

            <h2 style="font-size: 3rem; text-transform: uppercase; margin-bottom: 20px; line-height: 1;">{{ $product->nama_barang }}</h2>
            
            <p style="font-size: 1.1rem; line-height: 1.6; opacity: 0.8; margin-bottom: 30px;">
                {{ $product->deskripsi ?: 'No description provided.' }}
            </p>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div style="border-left: 5px solid var(--primary); padding-left: 15px;">
                    <span style="display: block; font-size: 0.8rem; font-weight: 900; text-transform: uppercase; opacity: 0.6;">Price</span>
                    <span style="font-size: 2rem; font-weight: 900;">BTC {{ number_format($product->harga, 0, ',', '.') }}</span>
                </div>
                <div style="border-left: 5px solid #fff; padding-left: 15px;">
                    <span style="display: block; font-size: 0.8rem; font-weight: 900; text-transform: uppercase; opacity: 0.6;">Stock Available</span>
                    <span style="font-size: 2rem; font-weight: 900;">{{ $product->stok }} Unit</span>
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 20px; align-items: stretch;">
            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn" style="flex: 1; display: flex; align-items: center; justify-content: center; text-decoration: none; background: var(--primary); color: #fff; box-shadow: 6px 6px 0px #fff; border: 3px solid #fff; padding: 15px; font-family: 'Space Grotesk', sans-serif; font-size: 1rem; font-weight: 900; letter-spacing: 1px;">EDIT PRODUCT</a>
            <button type="button" onclick="openDeleteModal()" class="btn" style="flex: 1; background: #fff; color: #000; box-shadow: 6px 6px 0px var(--primary); border: 3px solid var(--primary); padding: 15px; font-family: 'Space Grotesk', sans-serif; font-size: 1rem; font-weight: 900; letter-spacing: 1px;">DELETE PRODUCT</button>
        </div>
    </div>
</div>

<!-- Custom Brutalist Delete Modal -->
<div id="deleteModal" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); z-index: 9999; justify-content: center; align-items: center;">
    <div style="background: #111; border: 4px solid #fff; padding: 40px; max-width: 450px; width: 90%; box-shadow: 15px 15px 0px var(--primary); position: relative;">
        <h2 style="font-size: 2.5rem; text-transform: uppercase; margin-bottom: 20px; line-height: 1;">Terminate<br>Product?</h2>
        <p style="margin-bottom: 30px; opacity: 0.8; font-weight: 700;">Are you sure you want to delete <span style="color: var(--primary)">{{ $product->nama_barang }}</span>? This action cannot be undone.</p>
        <div style="display: flex; gap: 20px;">
            <button onclick="closeDeleteModal()" class="btn" style="flex: 1; margin: 0;">Cancel</button>
            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="flex: 1;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn" style="width: 100%; margin: 0; background: var(--primary); color: #000; box-shadow: 4px 4px 0px #fff;">Confirm</button>
            </form>
        </div>
    </div>
</div>

<script>
    function openDeleteModal() {
        document.getElementById('deleteModal').style.display = 'flex';
    }
    function closeDeleteModal() {
        document.getElementById('deleteModal').style.display = 'none';
    }
</script>
@endsection

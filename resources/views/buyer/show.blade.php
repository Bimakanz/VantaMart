@extends('layouts.user')

@section('title', 'Product Detail')

@section('content')
<div style="margin-bottom: 40px;">
    <a href="{{ route('dashboard') }}" class="btn" style="background: var(--primary); color: #fff; text-decoration: none; font-size: 0.8rem; box-shadow: 4px 4px 0px #fff; border: 2px solid #fff; padding: 10px 20px;">BACK TO CATALOG</a>
</div>

<div class="header">
    <h1>Product<br>Details</h1>
</div>

<div style="display: grid; grid-template-columns: 400px 1fr; gap: 40px;">
    <div class="vanta-card" style="padding: 10px;">
        <div style="width: 100%; height: 400px; background: #000; border: 4px solid #fff; position: relative; overflow: hidden;">
            @if($product->gambar)
                @if(Str::startsWith($product->gambar, 'products/'))
                    <img src="{{ asset('storage/' . $product->gambar) }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <img src="{{ $product->gambar }}" style="width: 100%; height: 100%; object-fit: cover;">
                @endif
            @else
                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-weight: 900; opacity: 0.2; font-size: 2rem;">NO IMAGE</div>
            @endif
        </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: 30px;">
        <div class="vanta-card" style="position: relative;">
            <h2 style="font-size: 3rem; text-transform: uppercase; margin-bottom: 20px; line-height: 1;">{{ $product->nama_barang }}</h2>
            
            <p style="font-size: 1.1rem; line-height: 1.6; opacity: 0.8; margin-bottom: 30px;">
                {{ $product->deskripsi ?: 'This product has no description. Buy at your own risk.' }}
            </p>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 40px;">
                <div style="border-left: 5px solid var(--primary); padding-left: 15px;">
                    <span style="display: block; font-size: 0.8rem; font-weight: 900; text-transform: uppercase; opacity: 0.6;">Price</span>
                    <span style="font-size: 2rem; font-weight: 900; color: var(--primary);">BTC {{ number_format($product->harga, 0, ',', '.') }}</span>
                </div>
                <div style="border-left: 5px solid #fff; padding-left: 15px;">
                    <span style="display: block; font-size: 0.8rem; font-weight: 900; text-transform: uppercase; opacity: 0.6;">Stock</span>
                    <span style="font-size: 2rem; font-weight: 900;">{{ $product->stok }} Available</span>
                </div>
            </div>

            <form action="{{ route('buyer.checkout') }}" method="POST" style="border-top: 3px solid rgba(255,255,255,0.1); pt: 30px;">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <label style="font-weight: 900; text-transform: uppercase; font-size: 0.7rem;">Quantity</label>
                        <input name="jumlah" value="1" min="1" max="{{ $product->stok }}" style="padding: 15px; background: #000; border: 3px solid #fff; color: #fff; font-weight: 900; font-size: 1.2rem;">
                    </div>
                    
                    <div style="display: flex; flex-direction: column; gap: 8px;">
                        <label style="font-weight: 900; text-transform: uppercase; font-size: 0.7rem;">Payment Method</label>
                        <div style="display: flex; gap: 10px;">
                            <label class="pay-option active" style="flex: 1; border: 3px solid #fff; padding: 12px; text-align: center; cursor: pointer; font-weight: 900; transition: all 0.2s;">
                                <input type="radio" name="metode_pembayaran" value="COD" checked style="display: none;"> COD
                            </label>
                            <label class="pay-option" style="flex: 1; border: 3px solid #fff; padding: 12px; text-align: center; cursor: pointer; font-weight: 900; transition: all 0.2s;">
                                <input type="radio" name="metode_pembayaran" value="Transfer" style="display: none;"> TRANSFER
                            </label>
                        </div>
                    </div>
                </div>

                @if($product->stok > 0)
                    <button type="submit" class="btn" style="width: 100%; padding: 25px; font-size: 1.5rem; background: var(--primary); color: #000; box-shadow: 8px 8px 0px #fff; border: 4px solid #fff;">
                        BUY NOW
                    </button>
                @else
                    <button type="button" disabled class="btn" style="width: 100%; padding: 25px; font-size: 1.5rem; background: #333; color: #666; border: 4px solid #444; cursor: not-allowed; box-shadow: none;">
                        OUT OF STOCK
                    </button>
                @endif
            </form>
        </div>
    </div>
</div>

<style>
    .pay-option.active {
        background: #fff;
        color: #000;
        box-shadow: 4px 4px 0px var(--primary);
        transform: translate(-2px, -2px);
    }
    input:focus { outline: none; border-color: var(--primary) !important; }
</style>

<script>
    document.querySelectorAll('.pay-option').forEach(opt => {
        opt.onclick = function() {
            document.querySelectorAll('.pay-option').forEach(o => o.classList.remove('active'));
            this.classList.add('active');
            this.querySelector('input').checked = true;
        }
    });
</script>
@endsection

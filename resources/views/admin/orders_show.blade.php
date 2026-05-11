@extends('layouts.admin')

@section('title', 'Order Detail')

@section('content')
<div style="margin-bottom: 40px;">
    <a href="{{ route('admin.orders') }}" class="btn" style="background: var(--primary); color: #fff; text-decoration: none; font-size: 0.8rem; box-shadow: 4px 4px 0px #fff; border: 2px solid #fff; padding: 10px 20px;">BACK TO ORDERS</a>
</div>

<div class="header">
    <h1>Order<br>Detail</h1>
</div>

<div style="display: grid; grid-template-columns: 350px 1fr; gap: 40px;">
    <div class="vanta-card" style="padding: 10px;">
        <div style="width: 100%; height: 350px; background: #000; border: 4px solid #fff; position: relative; overflow: hidden;">
            @if($order->vanmart->gambar)
                @if(Str::startsWith($order->vanmart->gambar, 'products/'))
                    <img src="{{ asset('storage/' . $order->vanmart->gambar) }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <img src="{{ $order->vanmart->gambar }}" style="width: 100%; height: 100%; object-fit: cover;">
                @endif
            @else
                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-weight: 900; opacity: 0.2; font-size: 2rem;">NO IMAGE</div>
            @endif
        </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: 20px;">
        <div class="vanta-card" style="position: relative; box-shadow: 10px 10px 0px var(--primary);">
            <div style="position: absolute; top: 20px; right: 20px; background: var(--primary); color: #000; padding: 10px 20px; font-weight: 900; text-transform: uppercase; border: 3px solid #fff;">
                {{ $order->status }}
            </div>

            <h2 style="font-size: 2.5rem; text-transform: uppercase; margin-bottom: 5px;">{{ $order->vanmart->nama_barang }}</h2>
            <p style="opacity: 0.6; font-size: 0.9rem; margin-bottom: 30px;">Order ID: #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }} | Customer: <strong>{{ $order->user->name }}</strong></p>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; border-top: 3px solid rgba(255,255,255,0.2); padding-top: 30px;">
                <div>
                    <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; opacity: 0.5; margin-bottom: 5px;">Quantity</label>
                    <div style="font-size: 1.8rem; font-weight: 900;">x{{ $order->jumlah }}</div>
                </div>
                <div>
                    <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; opacity: 0.5; margin-bottom: 5px;">Payment Method</label>
                    <div style="font-size: 1.8rem; font-weight: 900; text-transform: uppercase;">{{ $order->metode_pembayaran }}</div>
                </div>
                <div style="grid-column: 1 / -1; background: #222; padding: 25px; border: 3px solid #fff; box-shadow: 6px 6px 0px var(--primary);">
                    <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; opacity: 0.7; margin-bottom: 5px;">Total Amount</label>
                    <div style="font-size: 2.5rem; font-weight: 900; color: var(--primary);">BTC {{ number_format($order->total_harga, 0, ',', '.') }}</div>
                </div>
            </div>

            <div style="margin-top: 40px; border-top: 3px solid #fff; padding-top: 30px;">
                <label style="display: block; font-size: 0.9rem; font-weight: 900; text-transform: uppercase; margin-bottom: 20px;">Quick Update Status</label>
                <div style="display: flex; gap: 10px;">
                    @foreach(['Processing', 'Packing', 'Shipping', 'Completed'] as $status)
                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" style="flex: 1;">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="status" value="{{ $status }}">
                        <button type="submit" class="btn {{ $order->status === $status ? 'active-status' : '' }}" style="width: 100%; padding: 10px; font-size: 0.7rem; background: {{ $order->status === $status ? '#fff' : 'transparent' }}; color: {{ $order->status === $status ? '#000' : '#fff' }};">
                            {{ $status }}
                        </button>
                    </form>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .active-status {
        background: #fff !important;
        color: #000 !important;
        box-shadow: 4px 4px 0px var(--primary) !important;
    }
</style>
@endsection

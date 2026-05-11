@extends('layouts.user')

@section('title', 'Transaction Detail')

@section('content')
<div style="margin-bottom: 40px;">
    <a href="{{ route('history') }}" class="btn" style="background: var(--primary); color: #fff; text-decoration: none; font-size: 0.8rem; box-shadow: 4px 4px 0px #fff; border: 2px solid #fff; padding: 10px 20px;">BACK TO HISTORY</a>
</div>

<div class="header">
    <h1>Transaction<br>Detail</h1>
</div>

<div style="display: grid; grid-template-columns: 350px 1fr; gap: 40px;">
    <div class="vanta-card" style="padding: 10px;">
        <div style="width: 100%; height: 350px; background: #000; border: 4px solid #fff; position: relative; overflow: hidden;">
            @if($transaction->vanmart->gambar)
                @if(Str::startsWith($transaction->vanmart->gambar, 'products/'))
                    <img src="{{ asset('storage/' . $transaction->vanmart->gambar) }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <img src="{{ $transaction->vanmart->gambar }}" style="width: 100%; height: 100%; object-fit: cover;">
                @endif
            @else
                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-weight: 900; opacity: 0.2; font-size: 2rem;">NO IMAGE</div>
            @endif
        </div>
    </div>

    <div style="display: flex; flex-direction: column; gap: 20px;">
        <div class="vanta-card" style="position: relative; box-shadow: 10px 10px 0px var(--primary);">
            <div style="position: absolute; top: 20px; right: 20px; background: {{ $transaction->status_pembayaran === 'Pending' ? '#555' : 'var(--primary)' }}; color: {{ $transaction->status_pembayaran === 'Pending' ? '#fff' : '#000' }}; padding: 10px 20px; font-weight: 900; text-transform: uppercase; border: 3px solid #fff;">
                {{ $transaction->status_pembayaran }}
            </div>

            <h2 style="font-size: 2.5rem; text-transform: uppercase; margin-bottom: 5px;">{{ $transaction->vanmart->nama_barang }}</h2>
            <p style="opacity: 0.6; font-size: 0.9rem; margin-bottom: 30px;">Transaction ID: #TRX-{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }} | {{ $transaction->created_at->format('d M Y, H:i') }}</p>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px; border-top: 3px solid rgba(255,255,255,0.2); padding-top: 40px; margin-top: 20px;">
                <div>
                    <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; opacity: 0.5; margin-bottom: 5px;">Quantity Purchased</label>
                    <div style="font-size: 1.8rem; font-weight: 900;">x{{ $transaction->jumlah }}</div>
                </div>
                <div>
                    <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; opacity: 0.5; margin-bottom: 5px;">Payment Method</label>
                    <div style="font-size: 1.8rem; font-weight: 900; text-transform: uppercase;">{{ $transaction->metode_pembayaran }}</div>
                </div>
                <div style="grid-column: 1 / -1; background: #222; padding: 25px; border: 3px solid #fff; box-shadow: 6px 6px 0px var(--primary);">
                    <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; opacity: 0.7; margin-bottom: 5px;">Total Paid</label>
                    <div style="font-size: 2.5rem; font-weight: 900; color: var(--primary);">BTC {{ number_format($transaction->total_harga, 0, ',', '.') }}</div>
                </div>
            </div>

            <div style="margin-top: 30px; padding: 20px; border: 2px solid rgba(255,255,255,0.1); background: rgba(0,0,0,0.3);">
                <label style="display: block; font-size: 0.7rem; font-weight: 900; text-transform: uppercase; opacity: 0.5; margin-bottom: 10px;">Product Description</label>
                <p style="line-height: 1.6; opacity: 0.9;">
                    {{ $transaction->vanmart->deskripsi ?: 'No description available for this item.' }}
                </p>
            </div>

            <div style="margin-top: 30px; padding: 20px; background: rgba(255,255,255,0.05); border-left: 5px solid #fff;">
                <p style="font-size: 0.9rem; font-style: italic; opacity: 0.8;">
                    *Please contact admin if you have issues with your transaction. Your order will be processed shortly.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.user')

@section('title', 'Riwayat Belanja')

@section('content')
<div class="header">
    <h1>Shopping<br>History</h1>
</div>

<div class="vanta-card" style="box-shadow: 10px 10px 0px var(--primary);">
    <h2 style="font-size: 2rem; text-transform: uppercase; margin-bottom: 20px;">Order List</h2>
    
    @if(session('success'))
        <div style="background: var(--primary); color: #000; padding: 15px; font-weight: 700; margin-bottom: 20px; border: 3px solid #fff;">
            {{ session('success') }}
        </div>
    @endif

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 3px solid #fff; text-transform: uppercase; font-size: 0.8rem; text-align: left;">
                <th style="padding: 15px;">Item</th>
                <th style="padding: 15px;">Date</th>
                <th style="padding: 15px;">Qty</th>
                <th style="padding: 15px;">Total</th>
                <th style="padding: 15px;">Method</th>
                <th style="padding: 15px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $trx)
            <tr onclick="window.location='{{ route('history.show', $trx->id) }}'" style="cursor: pointer;" onmouseover="this.style.background='rgba(255,255,255,0.05)'" onmouseout="this.style.background='transparent'">
                <td style="padding: 15px;"><strong>{{ $trx->vanmart->nama_barang }}</strong></td>
                <td style="padding: 15px;">{{ $trx->created_at->format('d M Y') }}</td>
                <td style="padding: 15px;">x{{ $trx->jumlah }}</td>
                <td style="padding: 15px;"><strong>BTC {{ number_format($trx->total_harga, 0, ',', '.') }}</strong></td>
                <td style="padding: 15px;">{{ $trx->metode_pembayaran }}</td>
                <td style="padding: 15px;">
                    <span style="background: {{ $trx->status_pembayaran === 'Pending' ? '#555' : 'var(--primary)' }}; color: {{ $trx->status_pembayaran === 'Pending' ? '#fff' : '#000' }}; padding: 3px 8px; font-size: 0.7rem; font-weight: 900; text-transform: uppercase;">
                        {{ $trx->status_pembayaran }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 50px; opacity: 0.3;">
                    <h3 style="text-transform: uppercase;">You haven't bought anything yet.</h3>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

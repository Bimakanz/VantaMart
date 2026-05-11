@extends('layouts.admin')

@section('title', 'Daftar Pesanan')

@section('content')
<div class="header">
    <h1>Order<br>List</h1>
</div>

<div class="vanta-card">
    <h2>Incoming Transactions</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Buyer</th>
                <th>Product</th>
                <th>Total</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $trx)
            <tr style="border-bottom: 1px solid rgba(255,255,255,0.1); cursor: pointer;" onclick="window.location='{{ route('admin.orders.show', $trx->id) }}'" onmouseover="this.style.background='rgba(255,255,255,0.05)'" onmouseout="this.style.background='transparent'">
                <td style="padding: 15px;">#{{ $trx->id }}</td>
                <td style="padding: 15px;">{{ $trx->user->name }}</td>
                <td style="padding: 15px;">{{ $trx->vanmart->nama_barang }} x{{ $trx->jumlah }}</td>
                <td style="padding: 15px;"><strong>BTC {{ number_format($trx->total_harga, 0, ',', '.') }}</strong></td>
                <td style="padding: 15px;">
                    <span style="background: var(--primary); color: #000; padding: 5px 10px; font-weight: 900; text-transform: uppercase; font-size: 0.7rem;">
                        {{ $trx->status }}
                    </span>
                </td>
                <td style="padding: 15px;" onclick="event.stopPropagation()">
                    <div style="position: relative;">
                        <button onclick="toggleStatusMenu({{ $trx->id }})" class="btn" style="padding: 5px 10px; font-size: 0.7rem; background: #fff; color: #000;">UPDATE STATUS</button>
                        
                        <div id="status-menu-{{ $trx->id }}" style="display: none; position: absolute; right: 0; top: 100%; background: #111; border: 3px solid #fff; z-index: 100; box-shadow: 8px 8px 0px var(--primary); width: 150px; margin-top: 10px;">
                            @foreach(['Processing', 'Packing', 'Shipping', 'Completed'] as $status)
                            <form action="{{ route('admin.orders.updateStatus', $trx->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="{{ $status }}">
                                <button type="submit" style="width: 100%; padding: 10px; background: none; border: none; color: #fff; font-weight: 700; text-transform: uppercase; font-size: 0.7rem; text-align: left; cursor: pointer; border-bottom: 1px solid rgba(255,255,255,0.1);" onmouseover="this.style.background='var(--primary)'; this.style.color='#000'" onmouseout="this.style.background='none'; this.style.color='#fff'">
                                    {{ $status }}
                                </button>
                            </form>
                            @endforeach
                        </div>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 50px; opacity: 0.3;">NO ORDERS YET.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div style="margin-top: 30px; border-top: 3px solid #fff; padding-top: 20px;">
        {{ $transactions->links('vendor.pagination.brutalist') }}
    </div>
</div>

<script>
    function toggleStatusMenu(id) {
        const menu = document.getElementById('status-menu-' + id);
        const allMenus = document.querySelectorAll('[id^="status-menu-"]');
        allMenus.forEach(m => { if(m !== menu) m.style.display = 'none'; });
        menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
    }
    // Close menu when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('[onclick^="toggleStatusMenu"]')) {
            document.querySelectorAll('[id^="status-menu-"]').forEach(m => m.style.display = 'none');
        }
    });
</script>
@endsection

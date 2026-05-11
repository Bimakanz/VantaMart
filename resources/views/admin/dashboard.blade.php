@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="header">
    <h1>Dashboard<br>Overview</h1>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Products</h3>
        <div class="value">{{ $totalProducts }}</div>
    </div>
    <div class="stat-card">
        <h3>Orders Received</h3>
        <div class="value">{{ $totalOrders }}</div>
    </div>
    <div class="stat-card" style="box-shadow: 10px 10px 0px var(--primary);">
        <h3>Total Revenue</h3>
        <div class="value">BTC {{ number_format($totalRevenue, 0, ',', '.') }}</div>
    </div>
</div>

<div class="vanta-card">
    <h2>Quick Actions</h2>
    <div style="display: flex; gap: 20px; margin-top: 20px;">
        <a href="{{ route('admin.products') }}" class="btn">Manage Products</a>
        <a href="{{ route('admin.orders') }}" class="btn btn-primary">View Orders</a>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Super Admin Dashboard')

@section('sidebar')
<ul class="nav flex-column">
    <li class="nav-item"><a class="nav-link active" href="{{ route('super.dashboard') }}"><i class="bi bi-grid me-2"></i>Dashboard</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('super.areas.index') }}"><i class="bi bi-geo me-2"></i>Areas</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('super.users.index') }}"><i class="bi bi-people me-2"></i>Users</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('super.products.index') }}"><i class="bi bi-box-seam me-2"></i>Products</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('super.categories.index') }}"><i class="bi bi-tags me-2"></i>Categories</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('super.wallets.index') }}"><i class="bi bi-wallet2 me-2"></i>Wallets</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('super.loans.index') }}"><i class="bi bi-cash-stack me-2"></i>Loans</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('super.reports.index') }}"><i class="bi bi-graph-up me-2"></i>Reports</a></li>
</ul>
@endsection

@section('content')
<h5 class="mb-4">Super Admin Dashboard</h5>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card stat-card"><div class="card-body"><h6 class="text-muted">Areas</h6><h4>{{ $stats['areas'] }}</h4></div></div></div>
    <div class="col-md-3"><div class="card stat-card"><div class="card-body"><h6 class="text-muted">Total Users</h6><h4>{{ $stats['users'] }}</h4></div></div></div>
    <div class="col-md-3"><div class="card stat-card"><div class="card-body"><h6 class="text-muted">Orders Today</h6><h4>{{ $stats['orders_today'] }}</h4></div></div></div>
    <div class="col-md-3"><div class="card stat-card"><div class="card-body"><h6 class="text-muted">Revenue (Coins) Today</h6><h4>{{ number_format($stats['revenue_today']) }}</h4></div></div></div>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card stat-card"><div class="card-body"><h6 class="text-muted">Total Orders</h6><h4>{{ $stats['orders_total'] }}</h4></div></div></div>
    <div class="col-md-3"><div class="card stat-card"><div class="card-body"><h6 class="text-muted">Total Revenue (Coins)</h6><h4>{{ number_format($stats['revenue_total']) }}</h4></div></div></div>
    <div class="col-md-3"><div class="card stat-card"><div class="card-body"><h6 class="text-muted">Loans Pending</h6><h4>{{ $stats['loans_pending'] }}</h4></div></div></div>
    <div class="col-md-3"><div class="card stat-card"><div class="card-body"><h6 class="text-muted">Loans Active</h6><h4>{{ $stats['loans_active'] }}</h4></div></div></div>
</div>
<div class="row">
    <div class="col-lg-8">
        <div class="card"><div class="card-header">Recent Orders</div><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Order #</th><th>Customer</th><th>Area</th><th>Status</th><th>Total</th></tr></thead><tbody>@foreach($recentOrders as $o)<tr><td>{{ $o->order_number }}</td><td>{{ $o->customer->name ?? '-' }}</td><td>{{ $o->area->name ?? '-' }}</td><td><span class="badge bg-secondary">{{ $o->status }}</span></td><td>{{ $o->total_coins }} coins</td></tr>@endforeach</tbody></table></div></div></div></div>
    </div>
    <div class="col-lg-4">
        <div class="card"><div class="card-header">Sales by Area</div><div class="card-body"><ul class="list-group list-group-flush">@foreach($areaSummary as $a)<li class="list-group-item d-flex justify-content-between"><span>{{ $a->area->name ?? 'N/A' }}</span><span>{{ $a->total }} orders, {{ number_format($a->coins) }} coins</span></li>@endforeach</ul></div></div>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'My Dashboard')
@section('sidebar')
<ul class="nav flex-column">
    <li class="nav-item"><a class="nav-link active" href="{{ route('customer.dashboard') }}"><i class="bi bi-grid me-2"></i>Dashboard</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('customer.orders.index') }}"><i class="bi bi-cart me-2"></i>Orders</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('customer.wallet.index') }}"><i class="bi bi-wallet2 me-2"></i>Wallet</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('customer.loans.index') }}"><i class="bi bi-cash-stack me-2"></i>Loans</a></li>
</ul>
@endsection

@section('content')
<h5 class="mb-4">Welcome, {{ auth()->user()->name }}</h5>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card stat-card"><div class="card-body"><h6 class="text-muted">Wallet Balance</h6><h4>{{ $wallet ? number_format($wallet->balance) : 0 }} coins</h4><a href="{{ route('customer.wallet.index') }}" class="small">View wallet</a></div></div></div>
    <div class="col-md-4"><div class="card stat-card"><div class="card-body"><h6 class="text-muted">Active Loans</h6><h4>{{ $activeLoans->count() }}</h4><a href="{{ route('customer.loans.index') }}" class="small">View loans</a></div></div></div>
</div>
<div class="card"><div class="card-header">Recent Orders</div><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Order #</th><th>Date</th><th>Status</th><th>Total</th><th></th></tr></thead><tbody>@foreach($recentOrders as $o)<tr><td>{{ $o->order_number }}</td><td>{{ $o->order_date->format('Y-m-d') }}</td><td><span class="badge bg-secondary">{{ $o->status }}</span></td><td>{{ $o->total_coins }} coins</td><td><a href="{{ route('customer.orders.show', $o) }}" class="btn btn-sm btn-outline-primary">View</a></td></tr>@endforeach</tbody></table></div></div></div>
@endsection

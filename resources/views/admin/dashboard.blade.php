@extends('layouts.app')
@section('title', 'Area Admin Dashboard')
@section('sidebar')
<ul class="nav flex-column">
    <li class="nav-item"><a class="nav-link active" href="{{ route('admin.dashboard') }}"><i class="bi bi-grid me-2"></i>Dashboard</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.orders.index') }}"><i class="bi bi-cart me-2"></i>Orders</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.members.index') }}"><i class="bi bi-people me-2"></i>Members</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.wallets.index') }}"><i class="bi bi-wallet2 me-2"></i>Wallets</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('admin.loans.index') }}"><i class="bi bi-cash-stack me-2"></i>Loans</a></li>
</ul>
@endsection

@section('content')
<h5 class="mb-4">Area Admin Dashboard</h5>
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card stat-card"><div class="card-body"><h6 class="text-muted">Orders Today</h6><h4>{{ $stats['orders_today'] }}</h4></div></div></div>
    <div class="col-md-3"><div class="card stat-card"><div class="card-body"><h6 class="text-muted">Pending</h6><h4>{{ $stats['orders_pending'] }}</h4></div></div></div>
    <div class="col-md-3"><div class="card stat-card"><div class="card-body"><h6 class="text-muted">Preparing</h6><h4>{{ $stats['orders_preparing'] }}</h4></div></div></div>
    <div class="col-md-3"><div class="card stat-card"><div class="card-body"><h6 class="text-muted">Delivered Today</h6><h4>{{ $stats['orders_delivered_today'] }}</h4></div></div></div>
</div>
<div class="card"><div class="card-header">Recent Orders</div><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Order #</th><th>Customer</th><th>Field Member</th><th>Status</th><th>Total</th><th></th></tr></thead><tbody>@foreach($recentOrders as $o)<tr><td>{{ $o->order_number }}</td><td>{{ $o->customer->name }}</td><td>{{ $o->fieldMember->name ?? '-' }}</td><td><span class="badge bg-secondary">{{ $o->status }}</span></td><td>{{ $o->total_coins }} coins</td><td><a href="{{ route('admin.orders.show', $o) }}" class="btn btn-sm btn-outline-primary">View</a></td></tr>@endforeach</tbody></table></div></div></div>
@endsection

@extends('layouts.app')
@section('title', 'Field Member Dashboard')
@section('sidebar')
<ul class="nav flex-column">
    <li class="nav-item"><a class="nav-link active" href="{{ route('field.dashboard') }}"><i class="bi bi-grid me-2"></i>Dashboard</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('field.orders.index') }}"><i class="bi bi-cart me-2"></i>Orders</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('field.orders.create') }}"><i class="bi bi-plus-circle me-2"></i>New Order</a></li>
</ul>
@endsection

@section('content')
<h5 class="mb-4">Field Member Dashboard</h5>
<div class="row g-3 mb-4">
    <div class="col-md-6"><div class="card stat-card"><div class="card-body"><h6 class="text-muted">Orders Today</h6><h4>{{ $ordersToday }}</h4></div></div></div>
</div>
<div class="row">
    <div class="col-lg-6">
        <div class="card"><div class="card-header">Recent Orders</div><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Order #</th><th>Customer</th><th>Status</th><th>Total</th><th></th></tr></thead><tbody>@foreach($recentOrders as $o)<tr><td>{{ $o->order_number }}</td><td>{{ $o->customer->name }}</td><td><span class="badge bg-secondary">{{ $o->status }}</span></td><td>{{ $o->total_coins }} coins</td><td><a href="{{ route('field.orders.index') }}" class="btn btn-sm btn-outline-primary">List</a></td></tr>@endforeach</tbody></table></div></div></div>
    </div>
    <div class="col-lg-6">
        <div class="card"><div class="card-header">Customers in Area</div><div class="card-body p-0"><ul class="list-group list-group-flush">@foreach($customers->take(15) as $c)<li class="list-group-item d-flex justify-content-between"><span>{{ $c->name }}</span><a href="{{ route('field.orders.create', ['customer_id' => $c->id]) }}" class="btn btn-sm btn-primary">New Order</a></li>@endforeach</ul></div></div>
    </div>
</div>
@endsection

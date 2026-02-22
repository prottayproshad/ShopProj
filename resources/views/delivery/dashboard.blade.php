@extends('layouts.app')
@section('title', 'Delivery Dashboard')
@section('sidebar')
<ul class="nav flex-column">
    <li class="nav-item"><a class="nav-link active" href="{{ route('delivery.dashboard') }}"><i class="bi bi-grid me-2"></i>Dashboard</a></li>
    <li class="nav-item"><a class="nav-link" href="{{ route('delivery.orders.index') }}"><i class="bi bi-cart me-2"></i>My Deliveries</a></li>
</ul>
@endsection

@section('content')
<h5 class="mb-4">Delivery Dashboard</h5>
<div class="row g-3 mb-4"><div class="col-md-4"><div class="card stat-card"><div class="card-body"><h6 class="text-muted">Delivered Today</h6><h4>{{ $deliveredToday }}</h4></div></div></div></div>
<div class="card"><div class="card-header">Assigned Deliveries</div><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Order #</th><th>Customer</th><th>Address</th><th>Status</th><th></th></tr></thead><tbody>@foreach($assigned as $o)<tr><td>{{ $o->order_number }}</td><td>{{ $o->customer->name }}</td><td>{{ Str::limit($o->delivery_address ?? $o->customer->address ?? '-', 40) }}</td><td><span class="badge bg-secondary">{{ $o->status }}</span></td><td><a href="{{ route('delivery.orders.show', $o) }}" class="btn btn-sm btn-primary">View / Confirm</a></td></tr>@endforeach</tbody></table></div></div></div>
@endsection

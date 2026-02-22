@extends('layouts.app')
@section('title', 'My Deliveries')
@section('sidebar')@include('delivery.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">My Deliveries</h5>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Order #</th><th>Customer</th><th>Date</th><th>Status</th><th></th></tr></thead><tbody>@foreach($orders as $o)<tr><td>{{ $o->order_number }}</td><td>{{ $o->customer->name }}</td><td>{{ $o->order_date->format('Y-m-d') }}</td><td><span class="badge bg-secondary">{{ $o->status }}</span></td><td><a href="{{ route('delivery.orders.show', $o) }}" class="btn btn-sm btn-outline-primary">View</a></td></tr>@endforeach</tbody></table></div></div></div>
{{ $orders->links() }}
@endsection

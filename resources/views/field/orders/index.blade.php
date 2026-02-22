@extends('layouts.app')
@section('title', 'My Orders')
@section('sidebar')@include('field.partials.sidebar')@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><h5>My Orders</h5><a href="{{ route('field.orders.create') }}" class="btn btn-primary">New Order</a></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Order #</th><th>Customer</th><th>Date</th><th>Status</th><th>Total</th></tr></thead><tbody>@foreach($orders as $o)<tr><td>{{ $o->order_number }}</td><td>{{ $o->customer->name }}</td><td>{{ $o->order_date->format('Y-m-d') }}</td><td><span class="badge bg-secondary">{{ $o->status }}</span></td><td>{{ $o->total_coins }} coins</td></tr>@endforeach</tbody></table></div></div></div>
{{ $orders->links() }}
@endsection

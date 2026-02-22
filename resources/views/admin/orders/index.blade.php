@extends('layouts.app')
@section('title', 'Orders')
@section('sidebar')@include('admin.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Orders</h5>
<form class="row g-2 mb-3"><div class="col-auto"><select name="status" class="form-select form-select-sm"><option value="">All statuses</option>@foreach(\App\Models\Order::STATUSES as $k => $v)<option value="{{ $k }}" {{ request('status') == $k ? 'selected' : '' }}>{{ $v }}</option>@endforeach</select></div><div class="col-auto"><input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}"></div><div class="col-auto"><button type="submit" class="btn btn-sm btn-secondary">Filter</button></div></form>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Order #</th><th>Customer</th><th>Field Member</th><th>Delivery</th><th>Status</th><th>Total</th><th></th></tr></thead><tbody>@foreach($orders as $o)<tr><td>{{ $o->order_number }}</td><td>{{ $o->customer->name }}</td><td>{{ $o->fieldMember->name ?? '-' }}</td><td>{{ $o->deliveryStaff->name ?? '-' }}</td><td><span class="badge bg-secondary">{{ $o->status }}</span></td><td>{{ $o->total_coins }} coins</td><td><a href="{{ route('admin.orders.show', $o) }}" class="btn btn-sm btn-outline-primary">View</a></td></tr>@endforeach</tbody></table></div></div></div>
{{ $orders->links() }}
@endsection

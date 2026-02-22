@extends('layouts.app')
@section('title', 'Order ' . $order->order_number)
@section('sidebar')@include('admin.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Order {{ $order->order_number }}</h5>
<div class="card mb-3"><div class="card-body">
    <p><strong>Customer:</strong> {{ $order->customer->name }} | <strong>Address:</strong> {{ $order->delivery_address ?? $order->customer->address }}</p>
    <p><strong>Field Member:</strong> {{ $order->fieldMember->name }} | <strong>Status:</strong> <span class="badge bg-secondary">{{ $order->status }}</span> | <strong>Total:</strong> {{ $order->total_coins }} coins</p>
    <table class="table table-sm mb-0"><thead><tr><th>Product</th><th>Qty</th><th>Unit price</th><th>Total</th></tr></thead><tbody>@foreach($order->items as $i)<tr><td>{{ $i->product->name }}</td><td>{{ $i->quantity }} {{ $i->product->unit }}</td><td>{{ $i->unit_price }}</td><td>{{ $i->total_price }}</td></tr>@endforeach</tbody></table>
</div></div>
<div class="card mb-3"><div class="card-header">Actions</div><div class="card-body">
    <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}" class="d-inline me-2">@csrf @method('PATCH')<select name="status" class="form-select form-select-sm d-inline-block w-auto">@foreach(\App\Models\Order::STATUSES as $k => $v)<option value="{{ $k }}" {{ $order->status == $k ? 'selected' : '' }}>{{ $v }}</option>@endforeach</select><button type="submit" class="btn btn-sm btn-primary">Update Status</button></form>
    @if(!$order->assigned_delivery_id)
    <form method="POST" action="{{ route('admin.orders.assignDelivery', $order) }}" class="d-inline">@csrf<select name="assigned_delivery_id" class="form-select form-select-sm d-inline-block w-auto" required><option value="">Select delivery</option>@foreach(\App\Models\User::where('area_id', $order->area_id)->where('role', 'delivery_staff')->get() as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach</select><button type="submit" class="btn btn-sm btn-success">Assign Delivery</button></form>
    @else
    <form method="POST" action="{{ route('admin.orders.generateOtp', $order) }}" class="d-inline">@csrf<button type="submit" class="btn btn-sm btn-info">Generate OTP</button></form>
    @endif
</div></div>
<a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Back</a>
@endsection

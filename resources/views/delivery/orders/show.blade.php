@extends('layouts.app')
@section('title', 'Order ' . $order->order_number)
@section('sidebar')@include('delivery.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Order {{ $order->order_number }}</h5>
<div class="card mb-3"><div class="card-body">
    <p><strong>Customer:</strong> {{ $order->customer->name }} | <strong>Phone:</strong> {{ $order->customer->phone ?? '-' }}</p>
    <p><strong>Delivery address:</strong> {{ $order->delivery_address ?? $order->customer->address ?? '-' }}</p>
    <p><strong>Status:</strong> <span class="badge bg-secondary">{{ $order->status }}</span> | <strong>Total:</strong> {{ $order->total_coins }} coins</p>
    <table class="table table-sm mb-0"><thead><tr><th>Product</th><th>Qty</th><th>Total</th></tr></thead><tbody>@foreach($order->items as $i)<tr><td>{{ $i->product->name }}</td><td>{{ $i->quantity }} {{ $i->product->unit }}</td><td>{{ $i->total_price }}</td></tr>@endforeach</tbody></table>
</div></div>
@if($order->status !== 'delivered')
<div class="card"><div class="card-header">Confirm Delivery</div><div class="card-body">
    <form method="POST" action="{{ route('delivery.orders.confirm', $order) }}">
        @csrf
        <div class="mb-3"><label class="form-label">Verification method</label><select name="verification_method" id="vm" class="form-select"><option value="otp">OTP</option><option value="fingerprint">Fingerprint</option></select></div>
        <div class="mb-3" id="otpField"><label class="form-label">OTP (from admin)</label><input type="text" name="otp" class="form-control" maxlength="6" placeholder="6 digits"></div>
        <button type="submit" class="btn btn-success">Confirm Delivery</button>
    </form>
</div></div>
@else
<p class="text-success">This order has been delivered.</p>
@endif
<a href="{{ route('delivery.dashboard') }}" class="btn btn-secondary mt-3">Back</a>
@endsection

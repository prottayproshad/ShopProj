@extends('layouts.app')
@section('title', 'Order ' . $order->order_number)
@section('sidebar')@include('customer.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Order {{ $order->order_number }}</h5>
<div class="card"><div class="card-body">
    <p><strong>Status:</strong> <span class="badge bg-secondary">{{ $order->status }}</span> | <strong>Date:</strong> {{ $order->order_date->format('Y-m-d') }} | <strong>Total:</strong> {{ $order->total_coins }} coins</p>
    <p><strong>Collected by:</strong> {{ $order->fieldMember->name ?? '-' }} @if($order->deliveryStaff)<br><strong>Delivery:</strong> {{ $order->deliveryStaff->name }}@endif</p>
    <table class="table table-sm mb-0"><thead><tr><th>Product</th><th>Qty</th><th>Unit price</th><th>Total</th></tr></thead><tbody>@foreach($order->items as $i)<tr><td>{{ $i->product->name }}</td><td>{{ $i->quantity }} {{ $i->product->unit }}</td><td>{{ $i->unit_price }}</td><td>{{ $i->total_price }}</td></tr>@endforeach</tbody></table>
</div></div>
<a href="{{ route('customer.orders.index') }}" class="btn btn-secondary mt-3">Back</a>
@endsection

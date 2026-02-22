@extends('layouts.app')
@section('title', 'Create Order')
@section('sidebar')@include('field.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Create Order</h5>
<form method="POST" action="{{ route('field.orders.store') }}">@csrf
    <div class="card mb-3"><div class="card-header">Customer</div><div class="card-body">
        <label class="form-label">Select Customer</label>
        <select name="customer_id" id="customer_id" class="form-select" required>
            <option value="">-- Select --</option>
            @foreach($customers as $c)<option value="{{ $c->id }}" {{ ($customer && $customer->id == $c->id) ? 'selected' : '' }}>{{ $c->name }} ({{ $c->email }}) - {{ $c->wallet ? number_format($c->wallet->balance) : 0 }} coins</option>@endforeach
        </select>
        <div class="mt-2"><label class="form-label">Delivery Address (optional)</label><input type="text" name="delivery_address" class="form-control" value="{{ $customer->address ?? '' }}" placeholder="Leave blank to use customer address"></div>
        <div class="mt-2"><label class="form-label">Notes</label><input type="text" name="notes" class="form-control"></div>
    </div></div>
    <div class="card mb-3"><div class="card-header">Items</div><div class="card-body">
        @foreach($categories as $cat)
        @if(isset($products[$cat->id]) && $products[$cat->id]->isNotEmpty())
        <h6 class="mt-2">{{ $cat->name }}</h6>
        @foreach($products[$cat->id] as $p)
        <div class="row g-2 align-items-center mb-2">
            <div class="col">{{ $p->name }} ({{ $p->price_per_unit }} coins/{{ $p->unit }})</div>
            <div class="col-auto"><input type="hidden" name="items[{{ $p->id }}][product_id]" value="{{ $p->id }}"><input type="number" step="0.01" name="items[{{ $p->id }}][quantity]" class="form-control form-control-sm" style="width:80px" placeholder="0" min="0"></div>
        </div>
        @endforeach
        @endif
        @endforeach
    </div></div>
    <button type="submit" class="btn btn-primary">Submit Order</button>
    <a href="{{ route('field.orders.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection

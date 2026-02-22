@extends('layouts.app')
@section('title', 'Add Product')
@section('sidebar')@include('super.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Add Product</h5>
<div class="card" style="max-width: 500px;"><div class="card-body">
<form method="POST" action="{{ route('super.products.store') }}">@csrf
    <div class="mb-3"><label class="form-label">Category</label><select name="category_id" class="form-select"><option value="">None</option>@foreach($categories as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
    <div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">SKU</label><input type="text" name="sku" class="form-control"></div>
    <div class="row"><div class="col-6 mb-3"><label class="form-label">Unit</label><select name="unit" class="form-select">@foreach(\App\Models\Product::units() as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></div><div class="col-6 mb-3"><label class="form-label">Price (coins)</label><input type="number" step="0.01" name="price_per_unit" class="form-control" required></div></div>
    <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
    <div class="mb-3 form-check"><input type="checkbox" name="is_active" value="1" class="form-check-input" checked><label class="form-check-label">Active</label></div>
    <button type="submit" class="btn btn-primary">Create</button><a href="{{ route('super.products.index') }}" class="btn btn-secondary">Cancel</a>
</form></div></div>
@endsection

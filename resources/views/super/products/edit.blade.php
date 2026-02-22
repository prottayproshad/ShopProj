@extends('layouts.app')
@section('title', 'Edit Product')
@section('sidebar')@include('super.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Edit Product</h5>
<div class="card" style="max-width: 500px;"><div class="card-body">
<form method="POST" action="{{ route('super.products.update', $product) }}">@csrf @method('PUT')
    <div class="mb-3"><label class="form-label">Category</label><select name="category_id" class="form-select"><option value="">None</option>@foreach($categories as $c)<option value="{{ $c->id }}" {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></div>
    <div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required></div>
    <div class="mb-3"><label class="form-label">SKU</label><input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku) }}"></div>
    <div class="row"><div class="col-6 mb-3"><label class="form-label">Unit</label><select name="unit" class="form-select">@foreach(\App\Models\Product::units() as $k => $v)<option value="{{ $k }}" {{ old('unit', $product->unit) == $k ? 'selected' : '' }}>{{ $v }}</option>@endforeach</select></div><div class="col-6 mb-3"><label class="form-label">Price (coins)</label><input type="number" step="0.01" name="price_per_unit" class="form-control" value="{{ old('price_per_unit', $product->price_per_unit) }}" required></div></div>
    <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2">{{ old('description', $product->description) }}</textarea></div>
    <div class="mb-3 form-check"><input type="checkbox" name="is_active" value="1" class="form-check-input" {{ $product->is_active ? 'checked' : '' }}><label class="form-check-label">Active</label></div>
    <button type="submit" class="btn btn-primary">Update</button><a href="{{ route('super.products.index') }}" class="btn btn-secondary">Cancel</a>
</form></div></div>
@endsection

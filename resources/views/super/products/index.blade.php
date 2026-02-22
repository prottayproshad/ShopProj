@extends('layouts.app')
@section('title', 'Products')
@section('sidebar')@include('super.partials.sidebar')@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><h5>Products</h5><a href="{{ route('super.products.create') }}" class="btn btn-primary">Add Product</a></div>
<form class="mb-3"><select name="category_id" class="form-select form-select-sm w-auto d-inline-block" onchange="this.form.submit()"><option value="">All categories</option>@foreach($categories as $c)<option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach</select></form>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Name</th><th>Category</th><th>Unit</th><th>Price (coins)</th><th>Status</th><th></th></tr></thead><tbody>@foreach($products as $p)<tr><td>{{ $p->name }}</td><td>{{ $p->category->name ?? '-' }}</td><td>{{ $p->unit }}</td><td>{{ $p->price_per_unit }}</td><td>@if($p->is_active)<span class="badge bg-success">Active</span>@else<span class="badge bg-secondary">Inactive</span>@endif</td><td><a href="{{ route('super.products.edit', $p) }}" class="btn btn-sm btn-outline-primary">Edit</a></td></tr>@endforeach</tbody></table></div></div></div>
{{ $products->links() }}
@endsection

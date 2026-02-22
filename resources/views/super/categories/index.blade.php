@extends('layouts.app')
@section('title', 'Categories')
@section('sidebar')@include('super.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Product Categories</h5>
<div class="row">
    <div class="col-md-5">
        <div class="card"><div class="card-header">Add Category</div><div class="card-body">
        <form method="POST" action="{{ route('super.categories.store') }}">@csrf
            <div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Slug</label><input type="text" name="slug" class="form-control" placeholder="optional"></div>
            <div class="mb-3"><label class="form-label">Sort order</label><input type="number" name="sort_order" class="form-control" value="0"></div>
            <button type="submit" class="btn btn-primary">Add</button>
        </form></div></div>
    </div>
    <div class="col-md-7">
        <div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Name</th><th>Slug</th><th>Products</th><th></th></tr></thead><tbody>@foreach($categories as $c)<tr><td>{{ $c->name }}</td><td>{{ $c->slug }}</td><td>{{ $c->products_count }}</td><td><a href="#" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editCat{{ $c->id }}">Edit</a> @if($c->products_count == 0)<form action="{{ route('super.categories.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?');">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-outline-danger">Delete</button></form>@endif</td></tr>@endforeach</tbody></table></div></div></div>
    </div>
</div>
@foreach($categories as $c)
<div class="modal fade" id="editCat{{ $c->id }}" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><form method="POST" action="{{ route('super.categories.update', $c) }}">@csrf @method('PUT')<div class="modal-header"><h6 class="modal-title">Edit {{ $c->name }}</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" value="{{ $c->name }}" required></div><div class="mb-3"><label class="form-label">Slug</label><input type="text" name="slug" class="form-control" value="{{ $c->slug }}"></div><div class="mb-3"><label class="form-label">Sort order</label><input type="number" name="sort_order" class="form-control" value="{{ $c->sort_order }}"></div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Update</button></div></form></div></div></div>
@endforeach
@endsection

@extends('layouts.app')
@section('title', 'Add Area')
@section('sidebar')@include('super.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Add Area</h5>
<div class="card" style="max-width: 500px;"><div class="card-body">
<form method="POST" action="{{ route('super.areas.store') }}">@csrf
    <div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Code</label><input type="text" name="code" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
    <div class="mb-3 form-check"><input type="checkbox" name="is_active" value="1" class="form-check-input" checked><label class="form-check-label">Active</label></div>
    <button type="submit" class="btn btn-primary">Create</button>
    <a href="{{ route('super.areas.index') }}" class="btn btn-secondary">Cancel</a>
</form></div></div>
@endsection

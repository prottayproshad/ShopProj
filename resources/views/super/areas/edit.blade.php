@extends('layouts.app')
@section('title', 'Edit Area')
@section('sidebar')@include('super.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Edit Area</h5>
<div class="card" style="max-width: 500px;"><div class="card-body">
<form method="POST" action="{{ route('super.areas.update', $area) }}">@csrf @method('PUT')
    <div class="mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" value="{{ old('name', $area->name) }}" required></div>
    <div class="mb-3"><label class="form-label">Code</label><input type="text" name="code" class="form-control" value="{{ old('code', $area->code) }}" required></div>
    <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2">{{ old('description', $area->description) }}</textarea></div>
    <div class="mb-3 form-check"><input type="checkbox" name="is_active" value="1" class="form-check-input" {{ $area->is_active ? 'checked' : '' }}><label class="form-check-label">Active</label></div>
    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('super.areas.index') }}" class="btn btn-secondary">Cancel</a>
</form></div></div>
@endsection

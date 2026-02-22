@extends('layouts.app')
@section('title', 'Add User')
@section('sidebar')@include('super.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Add User</h5>
<div class="card" style="max-width: 560px;"><div class="card-body">
<form method="POST" action="{{ route('super.users.store') }}">@csrf
    <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" required></div><div class="col-md-6 mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div></div>
    <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div><div class="col-md-6 mb-3"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control" required></div></div>
    <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control"></div><div class="col-md-6 mb-3"><label class="form-label">Role</label><select name="role" class="form-select" required><option value="">Select</option>@foreach(\App\Models\User::ROLES as $k => $v)@if($k !== 'super_admin')<option value="{{ $k }}">{{ $v }}</option>@endif @endforeach</select></div></div>
    <div class="mb-3"><label class="form-label">Area</label><select name="area_id" class="form-select"><option value="">None</option>@foreach($areas as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach</select></div>
    <div class="mb-3"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2"></textarea></div>
    <div class="mb-3 form-check"><input type="checkbox" name="is_active" value="1" class="form-check-input" checked><label class="form-check-label">Active</label></div>
    <button type="submit" class="btn btn-primary">Create</button><a href="{{ route('super.users.index') }}" class="btn btn-secondary">Cancel</a>
</form></div></div>
@endsection

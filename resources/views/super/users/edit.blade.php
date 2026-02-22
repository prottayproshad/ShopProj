@extends('layouts.app')
@section('title', 'Edit User')
@section('sidebar')@include('super.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Edit User</h5>
<div class="card" style="max-width: 560px;"><div class="card-body">
<form method="POST" action="{{ route('super.users.update', $user) }}">@csrf @method('PUT')
    <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Name</label><input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required></div><div class="col-md-6 mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required></div></div>
    <div class="row"><div class="col-md-6 mb-3"><label class="form-label">New Password (leave blank to keep)</label><input type="password" name="password" class="form-control"></div><div class="col-md-6 mb-3"><label class="form-label">Confirm Password</label><input type="password" name="password_confirmation" class="form-control"></div></div>
    <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}"></div><div class="col-md-6 mb-3"><label class="form-label">Role</label><select name="role" class="form-select" required>@foreach(\App\Models\User::ROLES as $k => $v)@if($k !== 'super_admin')<option value="{{ $k }}" {{ old('role', $user->role) == $k ? 'selected' : '' }}>{{ $v }}</option>@endif @endforeach</select></div></div>
    <div class="mb-3"><label class="form-label">Area</label><select name="area_id" class="form-select"><option value="">None</option>@foreach($areas as $a)<option value="{{ $a->id }}" {{ old('area_id', $user->area_id) == $a->id ? 'selected' : '' }}>{{ $a->name }}</option>@endforeach</select></div>
    @if($user->role === 'field_member' && $areaAdmins->isNotEmpty())<div class="mb-3"><label class="form-label">Assigned Admin</label><select name="assigned_admin_id" class="form-select"><option value="">None</option>@foreach($areaAdmins as $admin)<option value="{{ $admin->id }}" {{ old('assigned_admin_id', $user->assigned_admin_id) == $admin->id ? 'selected' : '' }}>{{ $admin->name }}</option>@endforeach</select></div>@endif
    <div class="mb-3"><label class="form-label">Address</label><textarea name="address" class="form-control" rows="2">{{ old('address', $user->address) }}</textarea></div>
    <div class="mb-3 form-check"><input type="checkbox" name="is_active" value="1" class="form-check-input" {{ $user->is_active ? 'checked' : '' }}><label class="form-check-label">Active</label></div>
    <button type="submit" class="btn btn-primary">Update</button><a href="{{ route('super.users.index') }}" class="btn btn-secondary">Cancel</a>
</form></div></div>
@endsection

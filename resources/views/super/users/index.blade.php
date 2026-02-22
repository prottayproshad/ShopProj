@extends('layouts.app')
@section('title', 'Users')
@section('sidebar')@include('super.partials.sidebar')@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><h5>Users</h5><a href="{{ route('super.users.create') }}" class="btn btn-primary">Add User</a></div>
<form class="row g-2 mb-3"><div class="col-auto"><select name="role" class="form-select form-select-sm"><option value="">All roles</option>@foreach(\App\Models\User::ROLES as $k => $v)@if($k !== 'super_admin')<option value="{{ $k }}" {{ request('role') == $k ? 'selected' : '' }}>{{ $v }}</option>@endif @endforeach</select></div><div class="col-auto"><select name="area_id" class="form-select form-select-sm"><option value="">All areas</option>@foreach($areas as $a)<option value="{{ $a->id }}" {{ request('area_id') == $a->id ? 'selected' : '' }}>{{ $a->name }}</option>@endforeach</select></div><div class="col-auto"><button type="submit" class="btn btn-sm btn-secondary">Filter</button></div></form>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Area</th><th>Status</th><th></th></tr></thead><tbody>@foreach($users as $u)<tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td><span class="badge bg-info">{{ \App\Models\User::ROLES[$u->role] ?? $u->role }}</span></td><td>{{ $u->area->name ?? '-' }}</td><td>@if($u->is_active)<span class="badge bg-success">Active</span>@else<span class="badge bg-secondary">Inactive</span>@endif</td><td><a href="{{ route('super.users.edit', $u) }}" class="btn btn-sm btn-outline-primary">Edit</a></td></tr>@endforeach</tbody></table></div></div></div>
{{ $users->links() }}
@endsection

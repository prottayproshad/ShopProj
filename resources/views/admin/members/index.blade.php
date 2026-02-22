@extends('layouts.app')
@section('title', 'Members')
@section('sidebar')@include('admin.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Members</h5>
<form class="mb-3"><select name="role" class="form-select form-select-sm w-auto d-inline-block" onchange="this.form.submit()"><option value="">All roles</option><option value="field_member" {{ request('role') == 'field_member' ? 'selected' : '' }}>Field Member</option><option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>Customer</option><option value="delivery_staff" {{ request('role') == 'delivery_staff' ? 'selected' : '' }}>Delivery Staff</option></select></form>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Phone</th></tr></thead><tbody>@foreach($members as $m)<tr><td>{{ $m->name }}</td><td>{{ $m->email }}</td><td><span class="badge bg-info">{{ \App\Models\User::ROLES[$m->role] ?? $m->role }}</span></td><td>{{ $m->phone ?? '-' }}</td></tr>@endforeach</tbody></table></div></div></div>
{{ $members->links() }}
@endsection

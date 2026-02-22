@extends('layouts.app')

@section('title', 'Areas')
@section('sidebar')@include('super.partials.sidebar')@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5>Areas</h5>
    <a href="{{ route('super.areas.create') }}" class="btn btn-primary">Add Area</a>
</div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Name</th><th>Code</th><th>Users</th><th>Orders</th><th>Status</th><th></th></tr></thead><tbody>@foreach($areas as $a)<tr><td>{{ $a->name }}</td><td>{{ $a->code }}</td><td>{{ $a->users_count }}</td><td>{{ $a->orders_count }}</td><td>@if($a->is_active)<span class="badge bg-success">Active</span>@else<span class="badge bg-secondary">Inactive</span>@endif</td><td><a href="{{ route('super.areas.edit', $a) }}" class="btn btn-sm btn-outline-primary">Edit</a> @if($a->orders_count == 0 && $a->users_count == 0)<form action="{{ route('super.areas.destroy', $a) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete?');">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-outline-danger">Delete</button></form>@endif</td></tr>@endforeach</tbody></table></div></div></div>
<div class="mt-3">{{ $areas->links() }}</div>
@endsection

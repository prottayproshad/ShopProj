@extends('layouts.app')
@section('title', 'Customers')
@section('sidebar')@include('admin.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Customers</h5>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Name</th><th>Email</th><th>Balance (coins)</th></tr></thead><tbody>@foreach($customers as $c)<tr><td>{{ $c->name }}</td><td>{{ $c->email }}</td><td>{{ $c->wallet ? number_format($c->wallet->balance) : '0' }}</td></tr>@endforeach</tbody></table></div></div></div>
{{ $customers->links() }}
@endsection

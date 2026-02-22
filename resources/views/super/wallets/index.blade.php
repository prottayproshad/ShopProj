@extends('layouts.app')
@section('title', 'Wallets')
@section('sidebar')@include('super.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Wallet & Coins</h5>
<form class="mb-3"><input type="text" name="search" class="form-control form-control-sm w-auto d-inline-block" placeholder="Search user..." value="{{ request('search') }}"><button type="submit" class="btn btn-sm btn-secondary">Search</button></form>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>User</th><th>Email</th><th>Balance (coins)</th><th>Total deposited</th><th>Total spent</th></tr></thead><tbody>@foreach($wallets as $w)<tr><td>{{ $w->user->name }}</td><td>{{ $w->user->email }}</td><td><strong>{{ number_format($w->balance) }}</strong></td><td>{{ number_format($w->total_deposited) }}</td><td>{{ number_format($w->total_spent) }}</td></tr>@endforeach</tbody></table></div></div></div>
{{ $wallets->links() }}
<p class="text-muted small">Recharge and adjust from user edit or a dedicated recharge form. (Add modal or separate page as needed.)</p>
@endsection

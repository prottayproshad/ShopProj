@extends('layouts.app')
@section('title', 'Wallets')
@section('sidebar')@include('admin.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Wallets</h5>
<form class="mb-3" method="GET"><input type="text" name="search" class="form-control form-control-sm w-auto d-inline-block" placeholder="Search..." value="{{ request('search') }}"><button type="submit" class="btn btn-sm btn-secondary">Search</button></form>
<div class="card mb-3"><div class="card-header">Recharge Coins</div><div class="card-body"><form method="POST" action="{{ route('admin.wallets.recharge') }}">@csrf<select name="user_id" class="form-select form-select-sm w-auto d-inline-block" required><option value="">Select customer</option>@foreach(\App\Models\User::where('area_id', auth()->user()->area_id)->where('role', 'customer')->get() as $u)<option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>@endforeach</select><input type="number" step="0.01" name="amount" class="form-control form-control-sm w-auto d-inline-block" placeholder="Amount" required><input type="text" name="notes" class="form-control form-control-sm w-auto d-inline-block" placeholder="Notes"><button type="submit" class="btn btn-sm btn-primary">Recharge</button></form></div></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>User</th><th>Balance (coins)</th></tr></thead><tbody>@foreach($wallets as $w)<tr><td>{{ $w->user->name }} ({{ $w->user->email }})</td><td>{{ number_format($w->balance) }}</td></tr>@endforeach</tbody></table></div></div></div>
{{ $wallets->links() }}
@endsection

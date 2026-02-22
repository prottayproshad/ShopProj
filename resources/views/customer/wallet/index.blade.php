@extends('layouts.app')
@section('title', 'My Wallet')
@section('sidebar')@include('customer.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">My Wallet</h5>
<div class="card mb-4"><div class="card-body"><h4>{{ number_format($wallet->balance) }} coins</h4><p class="text-muted small mb-0">Recharge coins from the office. 1 Taka = 1 coin.</p></div></div>
<div class="card"><div class="card-header">Transaction History</div><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Date</th><th>Type</th><th>Amount</th><th>Balance after</th></tr></thead><tbody>@foreach($transactions as $t)<tr><td>{{ $t->created_at->format('Y-m-d H:i') }}</td><td>{{ $t->type }}</td><td>{{ $t->amount > 0 ? '+' : '' }}{{ number_format($t->amount) }}</td><td>{{ $t->balance_after !== null ? number_format($t->balance_after) : '-' }}</td></tr>@endforeach</tbody></table></div></div></div>
{{ $transactions->links() }}
@endsection

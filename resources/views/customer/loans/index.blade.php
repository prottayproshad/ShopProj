@extends('layouts.app')
@section('title', 'My Loans')
@section('sidebar')@include('customer.partials.sidebar')@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><h5>My Loans</h5><a href="{{ route('customer.loans.create') }}" class="btn btn-primary">Request Loan</a></div>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Amount</th><th>Remaining</th><th>Status</th><th>Date</th><th></th></tr></thead><tbody>@foreach($loans as $l)<tr><td>{{ number_format($l->amount) }}</td><td>{{ number_format($l->amount_remaining) }}</td><td><span class="badge bg-secondary">{{ $l->status }}</span></td><td>{{ $l->created_at->format('Y-m-d') }}</td><td><a href="{{ route('customer.loans.show', $l) }}" class="btn btn-sm btn-outline-primary">View</a></td></tr>@endforeach</tbody></table></div></div></div>
{{ $loans->links() }}
@endsection

@extends('layouts.app')
@section('title', 'Loan Details')
@section('sidebar')@include('admin.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Loan #{{ $loan->id }}</h5>
<div class="card mb-3"><div class="card-body">
    <p><strong>Customer:</strong> {{ $loan->customer->name }} ({{ $loan->customer->email }})</p>
    <p><strong>Amount:</strong> {{ number_format($loan->amount) }} | <strong>Remaining:</strong> {{ number_format($loan->amount_remaining) }} | <strong>Status:</strong> {{ $loan->status }}</p>
    @if($loan->status === 'pending')
    <form method="POST" action="{{ route('admin.loans.approve', $loan) }}" class="d-inline">@csrf<input type="text" name="admin_notes" class="form-control form-control-sm d-inline-block w-25 me-2" placeholder="Notes"><button type="submit" class="btn btn-success btn-sm">Approve & Disburse</button></form>
    <form method="POST" action="{{ route('admin.loans.reject', $loan) }}" class="d-inline">@csrf<input type="text" name="admin_notes" class="form-control form-control-sm d-inline-block w-25 me-2" placeholder="Notes"><button type="submit" class="btn btn-danger btn-sm">Reject</button></form>
    @endif
</div></div>
<div class="card"><div class="card-header">Repayments</div><div class="card-body p-0"><table class="table table-hover mb-0"><thead><tr><th>Date</th><th>Amount</th></tr></thead><tbody>@foreach($loan->repayments as $r)<tr><td>{{ $r->paid_at->format('Y-m-d') }}</td><td>{{ number_format($r->amount) }}</td></tr>@endforeach</tbody></table></div></div>
<a href="{{ route('admin.loans.index') }}" class="btn btn-secondary mt-3">Back</a>
@endsection

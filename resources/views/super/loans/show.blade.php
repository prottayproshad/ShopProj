@extends('layouts.app')
@section('title', 'Loan Details')
@section('sidebar')@include('super.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Loan #{{ $loan->id }}</h5>
<div class="card mb-3"><div class="card-body">
    <p><strong>Customer:</strong> {{ $loan->customer->name }} ({{ $loan->customer->email }})</p>
    <p><strong>Amount:</strong> {{ number_format($loan->amount) }} coins | <strong>Remaining:</strong> {{ number_format($loan->amount_remaining) }}</p>
    <p><strong>Status:</strong> {{ $loan->status }} | <strong>Frequency:</strong> {{ $loan->repayment_frequency }} | <strong>Installments:</strong> {{ $loan->installment_count }}</p>
    @if($loan->status === 'pending')
    <form method="POST" action="{{ route('super.loans.approve', $loan) }}" class="d-inline">@csrf<input type="text" name="admin_notes" class="form-control form-control-sm d-inline-block w-25 me-2" placeholder="Notes"><button type="submit" class="btn btn-success btn-sm">Approve & Disburse</button></form>
    <form method="POST" action="{{ route('super.loans.reject', $loan) }}" class="d-inline">@csrf<input type="text" name="admin_notes" class="form-control form-control-sm d-inline-block w-25 me-2" placeholder="Notes"><button type="submit" class="btn btn-danger btn-sm">Reject</button></form>
    @endif
</div></div>
<div class="card"><div class="card-header">Repayments</div><div class="card-body p-0"><table class="table table-hover mb-0"><thead><tr><th>Date</th><th>Amount</th><th>Method</th></tr></thead><tbody>@foreach($loan->repayments as $r)<tr><td>{{ $r->paid_at->format('Y-m-d') }}</td><td>{{ number_format($r->amount) }}</td><td>{{ $r->payment_method }}</td></tr>@endforeach</tbody></table></div></div>
<a href="{{ route('super.loans.index') }}" class="btn btn-secondary mt-3">Back</a>
@endsection

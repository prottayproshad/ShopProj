@extends('layouts.app')
@section('title', 'Loan Details')
@section('sidebar')@include('customer.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Loan #{{ $loan->id }}</h5>
<div class="card mb-3"><div class="card-body">
    <p><strong>Amount:</strong> {{ number_format($loan->amount) }} coins | <strong>Remaining:</strong> {{ number_format($loan->amount_remaining) }}</p>
    <p><strong>Status:</strong> {{ $loan->status }} | <strong>Frequency:</strong> {{ $loan->repayment_frequency }} | <strong>Installment:</strong> {{ number_format($loan->installment_amount ?? 0) }} per period</p>
</div></div>
<div class="card"><div class="card-header">Repayments</div><div class="card-body p-0"><table class="table table-hover mb-0"><thead><tr><th>Date</th><th>Amount</th></tr></thead><tbody>@foreach($loan->repayments as $r)<tr><td>{{ $r->paid_at->format('Y-m-d') }}</td><td>{{ number_format($r->amount) }}</td></tr>@endforeach</tbody></table></div></div>
<a href="{{ route('customer.loans.index') }}" class="btn btn-secondary mt-3">Back</a>
@endsection

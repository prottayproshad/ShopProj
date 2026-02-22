@extends('layouts.app')
@section('title', 'Request Loan')
@section('sidebar')@include('customer.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Request Grocery Loan</h5>
<div class="card" style="max-width: 480px;"><div class="card-body">
<form method="POST" action="{{ route('customer.loans.store') }}">@csrf
    <div class="mb-3"><label class="form-label">Amount (coins)</label><input type="number" name="amount" class="form-control" min="100" required placeholder="e.g. 4000"></div>
    <div class="mb-3"><label class="form-label">Repayment frequency</label><select name="repayment_frequency" class="form-select"><option value="weekly">Weekly</option><option value="monthly">Monthly</option></select></div>
    <div class="mb-3"><label class="form-label">Number of installments</label><input type="number" name="installment_count" class="form-control" min="1" max="52" value="4" required></div>
    <button type="submit" class="btn btn-primary">Submit Request</button>
    <a href="{{ route('customer.loans.index') }}" class="btn btn-secondary">Cancel</a>
</form></div></div>
@endsection

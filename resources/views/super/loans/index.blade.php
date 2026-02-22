@extends('layouts.app')
@section('title', 'Loans')
@section('sidebar')@include('super.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Loan Management</h5>
<form class="mb-3"><select name="status" class="form-select form-select-sm w-auto d-inline-block" onchange="this.form.submit()"><option value="">All statuses</option>@foreach(\App\Models\Loan::STATUSES as $k => $v)<option value="{{ $k }}" {{ request('status') == $k ? 'selected' : '' }}>{{ $v }}</option>@endforeach</select></form>
<div class="card"><div class="card-body p-0"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Customer</th><th>Amount</th><th>Remaining</th><th>Status</th><th>Date</th><th></th></tr></thead><tbody>@foreach($loans as $l)<tr><td>{{ $l->customer->name }}</td><td>{{ number_format($l->amount) }}</td><td>{{ number_format($l->amount_remaining) }}</td><td><span class="badge bg-secondary">{{ $l->status }}</span></td><td>{{ $l->created_at->format('Y-m-d') }}</td><td><a href="{{ route('super.loans.show', $l) }}" class="btn btn-sm btn-outline-primary">View</a></td></tr>@endforeach</tbody></table></div></div></div>
{{ $loans->links() }}
@endsection

@extends('layouts.app')
@section('title', 'Reports')
@section('sidebar')@include('super.partials.sidebar')@endsection

@section('content')
<h5 class="mb-4">Sales Reports</h5>
<form method="GET" class="row g-2 mb-4"><div class="col-auto"><label class="form-label">From</label><input type="date" name="from" class="form-control" value="{{ $from }}"></div><div class="col-auto"><label class="form-label">To</label><input type="date" name="to" class="form-control" value="{{ $to }}"></div><div class="col-auto d-flex align-items-end"><button type="submit" class="btn btn-primary">Apply</button></div></form>
<div class="row g-3 mb-4"><div class="col-md-6"><div class="card stat-card"><div class="card-body"><h6 class="text-muted">Total Orders (Delivered)</h6><h4>{{ $totals['orders'] }}</h4></div></div></div><div class="col-md-6"><div class="card stat-card"><div class="card-body"><h6 class="text-muted">Total Revenue (Coins)</h6><h4>{{ number_format($totals['coins']) }}</h4></div></div></div></div>
<div class="card mb-3"><div class="card-header">Daily Sales</div><div class="card-body p-0"><table class="table table-hover mb-0"><thead><tr><th>Date</th><th>Orders</th><th>Coins</th></tr></thead><tbody>@foreach($dailySales as $d)<tr><td>{{ $d->date }}</td><td>{{ $d->orders }}</td><td>{{ number_format($d->coins) }}</td></tr>@endforeach</tbody></table></div></div>
<div class="card"><div class="card-header">By Area</div><div class="card-body p-0"><table class="table table-hover mb-0"><thead><tr><th>Area</th><th>Orders</th><th>Coins</th></tr></thead><tbody>@foreach($byArea as $a)<tr><td>{{ $a->area->name ?? 'N/A' }}</td><td>{{ $a->orders }}</td><td>{{ number_format($a->coins) }}</td></tr>@endforeach</tbody></table></div></div>
@endsection

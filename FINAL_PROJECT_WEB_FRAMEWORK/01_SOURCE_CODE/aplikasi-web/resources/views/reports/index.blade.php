@extends('layouts.app')
@section('title', 'Reports')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2"><h3 class="mb-0">Reports</h3>
<div class="no-print"><button class="btn btn-outline-secondary btn-sm" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
@foreach (['incidents', 'items', 'transactions'] as $t)<a class="btn btn-outline-success btn-sm" href="{{ route('reports.export', $t) }}"><i class="bi bi-filetype-csv"></i> {{ ucfirst($t) }} CSV</a> @endforeach</div></div>
@include('partials.errors')
<form class="row g-2 mb-4 no-print" method="GET"><div class="col-md-3"><label class="form-label small" for="from">From</label><input id="from" type="date" name="from" value="{{ $from }}" class="form-control"></div>
<div class="col-md-3"><label class="form-label small" for="to">To</label><input id="to" type="date" name="to" value="{{ $to }}" class="form-control"></div><div class="col-md-3 d-flex align-items-end"><button class="btn btn-secondary">Apply</button> <a href="{{ route('reports.index') }}" class="btn btn-link">Reset</a></div></form>
<p class="text-muted small">Period: {{ $from ?: 'start' }} to {{ $to ?: 'today' }}. Figures are historical case records and stock movements stored in this system, not savings produced by it. The CSV exports contain all records.</p>
<div class="row g-3">
<div class="col-lg-6"><div class="card shadow-sm"><div class="card-header">Incidents by status</div><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>Status</th><th class="text-end">Count</th><th class="text-end">Downtime (h)</th><th class="text-end">Loss (k USD)</th></tr></thead><tbody>
@forelse ($incidentSummary as $r)<tr><td>{{ $r->status }}</td><td class="text-end">{{ $r->total }}</td><td class="text-end">{{ number_format($r->downtime, 1) }}</td><td class="text-end">{{ number_format($r->loss, 0) }}</td></tr>@empty<tr><td colspan="4" class="text-muted p-3">No data in this period.</td></tr>@endforelse
</tbody></table></div></div></div>
<div class="col-lg-6"><div class="card shadow-sm"><div class="card-header">Incidents by plant</div><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>Plant</th><th class="text-end">Count</th><th class="text-end">Downtime (h)</th><th class="text-end">Loss (k USD)</th></tr></thead><tbody>
@forelse ($plantSummary as $r)<tr><td>{{ $r->plant }}</td><td class="text-end">{{ $r->total }}</td><td class="text-end">{{ number_format($r->downtime, 1) }}</td><td class="text-end">{{ number_format($r->loss, 0) }}</td></tr>@empty<tr><td colspan="4" class="text-muted p-3">No data in this period.</td></tr>@endforelse
</tbody></table></div></div></div>
<div class="col-lg-5"><div class="card shadow-sm"><div class="card-header">Stock movements</div><div class="card-body">
<p class="mb-1">Stock in: <strong>{{ $transactionSummary['in']->total ?? 0 }}</strong> transactions, <strong>{{ $transactionSummary['in']->qty ?? 0 }}</strong> units</p>
<p class="mb-0">Stock out: <strong>{{ $transactionSummary['out']->total ?? 0 }}</strong> transactions, <strong>{{ $transactionSummary['out']->qty ?? 0 }}</strong> units</p></div></div></div>
<div class="col-lg-7"><div class="card shadow-sm"><div class="card-header">Items at or below minimum stock (current)</div><div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>SKU</th><th>Name</th><th>Category</th><th class="text-end">Stock</th><th class="text-end">Min</th></tr></thead><tbody>
@forelse ($lowStock as $i)<tr><td>{{ $i->sku }}</td><td>{{ $i->name }}</td><td>{{ $i->category->name }}</td><td class="text-end text-danger fw-bold">{{ $i->stock }}</td><td class="text-end">{{ $i->min_stock }}</td></tr>@empty<tr><td colspan="5" class="text-muted p-3">No low stock items.</td></tr>@endforelse
</tbody></table></div></div></div>
</div>
@endsection

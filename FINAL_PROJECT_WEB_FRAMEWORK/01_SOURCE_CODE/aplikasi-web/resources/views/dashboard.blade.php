@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h3 class="mb-3">Dashboard</h3>
<div class="row g-3 mb-4">
    @php($cards = [
        ['Incidents', number_format($stats['incidents']), 'bi-exclamation-triangle', 'danger'],
        ['Open incidents', number_format($stats['open_incidents']), 'bi-hourglass-split', 'warning'],
        ['Recorded downtime (h)', number_format($stats['downtime'], 1), 'bi-clock-history', 'info'],
        ['Recorded loss (k USD)', number_format($stats['loss'], 0), 'bi-cash-coin', 'success'],
        ['Spare part items', number_format($stats['items']), 'bi-box-seam', 'primary'],
        ['Low stock items', number_format($stats['low_stock']), 'bi-arrow-down-circle', 'danger'],
        ['Stock value', number_format($stats['stock_value'], 0), 'bi-currency-exchange', 'secondary'],
        ['Open actions', number_format($stats['open_actions']), 'bi-list-check', 'dark'],
    ])
    @foreach ($cards as [$label, $val, $icon, $color])
        <div class="col-6 col-lg-3"><div class="card stat-card shadow-sm border-0 h-100"><div class="card-body">
            <div class="d-flex justify-content-between"><div><div class="text-muted small">{{ $label }}</div><div class="display-6">{{ $val }}</div></div><i class="bi {{ $icon }} fs-2 text-{{ $color }}"></i></div>
        </div></div></div>
    @endforeach
</div>
<div class="row g-3 mb-4">
    <div class="col-lg-4"><div class="card shadow-sm h-100"><div class="card-header">Incidents by status</div><div class="card-body"><canvas id="cStatus" height="220"></canvas></div></div></div>
    <div class="col-lg-4"><div class="card shadow-sm h-100"><div class="card-header">Incidents by plant</div><div class="card-body"><canvas id="cPlant" height="220"></canvas></div></div></div>
    <div class="col-lg-4"><div class="card shadow-sm h-100"><div class="card-header">Incidents per month (latest 12)</div><div class="card-body"><canvas id="cMonth" height="220"></canvas></div></div></div>
</div>
<div class="row g-3">
    <div class="col-lg-6"><div class="card shadow-sm"><div class="card-header d-flex justify-content-between">Latest incidents <a href="{{ route('incidents.index') }}" class="small">All</a></div>
        <div class="table-responsive"><table class="table table-sm mb-0"><tbody>
        @forelse ($latestIncidents as $i)
            <tr><td><a href="{{ route('incidents.show', $i) }}">{{ $i->tag_number }}</a></td><td>{{ \Illuminate\Support\Str::limit($i->title, 45) }}</td><td>@include('partials.badges', ['value' => $i->status])</td><td class="text-nowrap d-none d-md-table-cell">{{ $i->occurred_on?->format('d M Y') }}</td></tr>
        @empty <tr><td class="text-muted p-3">No incidents yet.</td></tr> @endforelse
        </tbody></table></div></div></div>
    <div class="col-lg-6"><div class="card shadow-sm"><div class="card-header d-flex justify-content-between">Low stock <a href="{{ route('items.index', ['low' => 1]) }}" class="small">All</a></div>
        <div class="table-responsive"><table class="table table-sm mb-0"><tbody>
        @forelse ($lowStockItems as $it)
            <tr><td><a href="{{ route('items.show', $it) }}">{{ $it->sku }}</a></td><td>{{ $it->name }}</td><td class="text-danger fw-bold">{{ $it->stock }} / min {{ $it->min_stock }}</td></tr>
        @empty <tr><td class="text-muted p-3">All items are above their minimum stock.</td></tr> @endforelse
        </tbody></table></div></div>
        <div class="card shadow-sm mt-3"><div class="card-header d-flex justify-content-between">Recent stock movements <a href="{{ route('transactions.index') }}" class="small">All</a></div>
        <div class="table-responsive"><table class="table table-sm mb-0"><tbody>
        @forelse ($recentTransactions as $t)
            <tr><td class="text-nowrap">{{ $t->trans_date->format('d M Y') }}</td><td>{{ $t->item->name }}</td><td>@include('partials.badges', ['value' => $t->type])</td><td>{{ $t->quantity }}</td></tr>
        @empty <tr><td class="text-muted p-3">No stock movements yet.</td></tr> @endforelse
        </tbody></table></div></div></div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('lib/chartjs/chart.umd.min.js') }}"></script>
<script>
const colors = ['#0d6efd','#fd7e14','#198754','#dc3545','#6f42c1','#20c997','#ffc107','#6c757d'];
new Chart(document.getElementById('cStatus'), {type:'doughnut', data:{labels:@json($byStatus->keys()), datasets:[{data:@json($byStatus->values()), backgroundColor:colors}]}, options:{plugins:{legend:{position:'bottom'}}}});
new Chart(document.getElementById('cPlant'), {type:'bar', data:{labels:@json($byPlant->keys()), datasets:[{label:'Incidents', data:@json($byPlant->values()), backgroundColor:'#0d6efd'}]}, options:{plugins:{legend:{display:false}}}});
new Chart(document.getElementById('cMonth'), {type:'line', data:{labels:@json($byMonth->keys()), datasets:[{label:'Incidents', data:@json($byMonth->values()), borderColor:'#dc3545', tension:.25}]}, options:{plugins:{legend:{display:false}}}});
</script>
@endpush

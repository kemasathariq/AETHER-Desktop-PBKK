@extends('layouts.app')
@section('title', 'Incident '.$incident->tag_number)
@section('content')
<div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2"><div><h3 class="mb-0">{{ $incident->title }}</h3><span class="text-muted">{{ $incident->plant }} / {{ $incident->tag_number }}</span></div>
<div>@if (auth()->user()->canWrite())<a href="{{ route('incidents.edit', $incident) }}" class="btn btn-outline-primary btn-sm">Edit</a> @include('partials.delete', ['url' => route('incidents.destroy', $incident), 'message' => 'Delete this incident and '.$incident->actions->count().' action(s)?'])@endif <a href="{{ route('incidents.index') }}" class="btn btn-link btn-sm">Back</a></div></div>
<div class="row g-3 mb-3">
 <div class="col-lg-6"><div class="card shadow-sm h-100"><div class="card-header">Details</div><div class="card-body"><dl class="row mb-0">
  <dt class="col-5">Status</dt><dd class="col-7">@include('partials.badges', ['value' => $incident->status])</dd>
  <dt class="col-5">Date</dt><dd class="col-7">{{ $incident->occurred_on?->format('d M Y') ?: '-' }}</dd>
  <dt class="col-5">Asset</dt><dd class="col-7">@if ($incident->asset)<a href="{{ route('assets.show', $incident->asset) }}">{{ $incident->asset->tag }}</a>@else - @endif</dd>
  <dt class="col-5">Component</dt><dd class="col-7">{{ $incident->component ?: '-' }}</dd>
  <dt class="col-5">Failure mechanism</dt><dd class="col-7">{{ $incident->failure_mechanism ?: '-' }}</dd>
  <dt class="col-5">Downtime</dt><dd class="col-7">{{ $incident->downtime_hours !== null ? $incident->downtime_hours.' h' : 'Not recorded' }}</dd>
  <dt class="col-5">Actual loss</dt><dd class="col-7">{{ $incident->actual_loss_kusd !== null ? 'k USD '.number_format($incident->actual_loss_kusd, 2) : 'Not recorded' }}</dd>
  <dt class="col-5">Source Pre-Risk</dt><dd class="col-7">{{ $incident->pre_risk ?: '-' }} <small class="text-muted">(reference only)</small></dd>
  <dt class="col-5">Reported by</dt><dd class="col-7">{{ $incident->reporter?->name ?: 'Imported case data' }}</dd>
  <dt class="col-5">Description</dt><dd class="col-7">{{ $incident->description ?: '-' }}</dd></dl></div></div></div>
 <div class="col-lg-6"><div class="card shadow-sm h-100"><div class="card-header">Priority (rule based, not AI): @include('partials.badges', ['value' => $priority['category']]) {{ $priority['points'] }} / {{ $priority['max'] }} points</div>
  <ul class="list-group list-group-flush">@foreach ($priority['factors'] as $f)<li class="list-group-item d-flex justify-content-between"><span>{{ $f['name'] }}<br><small class="text-muted">{{ $f['note'] }}</small></span><strong>{{ $f['points'] ?? 'n/a' }}</strong></li>@endforeach</ul>
  <div class="card-footer small text-muted">Critical 6, High 4-5, Medium 2-3, Low 0-1. Thresholds: downtime 8 h and 24 h, loss k USD 250 and 1000.</div></div></div>
</div>
<div class="card shadow-sm mb-3"><div class="card-header d-flex justify-content-between align-items-center">Actions @if (auth()->user()->canWrite())<a class="btn btn-sm btn-primary" href="{{ route('actions.create', ['incident' => $incident->id]) }}">Add action</a>@endif</div>
<div class="table-responsive"><table class="table table-sm mb-0 align-middle"><thead><tr><th>Description</th><th>Owner</th><th>Target</th><th>Status</th><th></th></tr></thead><tbody>
@forelse ($incident->actions as $a)<tr><td>{{ $a->description }}</td><td>{{ $a->owner }}</td><td>{{ $a->target_date?->format('d M Y') }}</td><td>@include('partials.badges', ['value' => $a->status])</td>
<td class="text-end text-nowrap">@if (auth()->user()->canWrite())<a class="btn btn-sm btn-outline-primary" href="{{ route('actions.edit', $a) }}"><i class="bi bi-pencil"></i></a>@include('partials.delete', ['url' => route('actions.destroy', $a), 'message' => 'Delete this action?'])@endif</td></tr>
@empty <tr><td colspan="5" class="text-muted p-3">No actions yet.</td></tr> @endforelse</tbody></table></div></div>
<div class="card shadow-sm"><div class="card-header d-flex justify-content-between align-items-center">Spare parts used @if (auth()->user()->canWrite())<a class="btn btn-sm btn-danger" href="{{ route('transactions.create', ['incident' => $incident->id, 'type' => 'out']) }}">Issue part</a>@endif</div>
<div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th>Date</th><th>Item</th><th>Type</th><th>Qty</th></tr></thead><tbody>
@forelse ($incident->stockTransactions as $t)<tr><td>{{ $t->trans_date->format('d M Y') }}</td><td><a href="{{ route('items.show', $t->item) }}">{{ $t->item->name }}</a></td><td>@include('partials.badges', ['value' => $t->type])</td><td>{{ $t->quantity }}</td></tr>
@empty <tr><td colspan="4" class="text-muted p-3">No spare parts linked to this incident.</td></tr> @endforelse</tbody></table></div></div>
@endsection

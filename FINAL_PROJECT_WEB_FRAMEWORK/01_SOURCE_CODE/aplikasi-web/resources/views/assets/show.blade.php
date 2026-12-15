@extends('layouts.app')
@section('title', $asset->tag)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">{{ $asset->tag }} <small class="text-muted">{{ $asset->name }}</small></h3><a href="{{ route('assets.index') }}" class="btn btn-link">Back</a></div>
<div class="card shadow-sm mb-3"><div class="card-body"><dl class="row mb-0">
<dt class="col-sm-3">Type</dt><dd class="col-sm-9">{{ $asset->type ?: '-' }}</dd><dt class="col-sm-3">Plant unit</dt><dd class="col-sm-9">{{ $asset->plant_unit ?: '-' }}</dd><dt class="col-sm-3">Criticality</dt><dd class="col-sm-9">{{ $asset->criticality ?: '-' }}</dd></dl></div></div>
<div class="card shadow-sm"><div class="card-header">Incidents on this asset</div><div class="table-responsive"><table class="table table-sm mb-0">
<thead><tr><th>Date</th><th>Title</th><th>Status</th><th>Downtime (h)</th></tr></thead><tbody>
@forelse ($incidents as $i)<tr><td>{{ $i->occurred_on?->format('d M Y') }}</td><td><a href="{{ route('incidents.show', $i) }}">{{ $i->title }}</a></td><td>@include('partials.badges', ['value' => $i->status])</td><td>{{ $i->downtime_hours }}</td></tr>
@empty <tr><td colspan="4" class="text-muted p-3">No linked incidents.</td></tr> @endforelse</tbody></table></div></div>
<div class="mt-3">{{ $incidents->links('pagination::bootstrap-5') }}</div>
@endsection

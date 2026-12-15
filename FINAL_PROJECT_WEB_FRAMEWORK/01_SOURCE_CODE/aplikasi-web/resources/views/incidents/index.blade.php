@extends('layouts.app')
@section('title', 'Incidents')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">Incidents</h3>@if (auth()->user()->canWrite())<a href="{{ route('incidents.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New incident</a>@endif</div>
<form class="row g-2 mb-3" method="GET">
 <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search title or tag"></div>
 <div class="col-md-3"><select name="status" class="form-select"><option value="">All statuses</option>@foreach (\App\Models\Incident::STATUSES as $s)<option @selected(request('status') === $s)>{{ $s }}</option>@endforeach</select></div>
 <div class="col-md-2"><select name="plant" class="form-select"><option value="">All plants</option>@foreach ($plants as $p)<option @selected(request('plant') === $p)>{{ $p }}</option>@endforeach</select></div>
 <div class="col-md-3"><button class="btn btn-secondary">Filter</button> <a href="{{ route('incidents.index') }}" class="btn btn-link">Reset</a></div>
</form>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
<thead><tr><th>Date</th><th>Plant</th><th>Tag</th><th>Title</th><th>Status</th><th class="text-end">Downtime (h)</th><th class="text-end">Loss (k USD)</th><th>Priority</th><th class="text-end">Actions</th></tr></thead><tbody>
@forelse ($incidents as $i)
@php($p = $i->priority())
<tr><td class="text-nowrap">{{ $i->occurred_on?->format('d M Y') }}</td><td>{{ $i->plant }}</td><td>{{ $i->tag_number }}</td><td><a href="{{ route('incidents.show', $i) }}">{{ \Illuminate\Support\Str::limit($i->title, 50) }}</a></td>
<td>@include('partials.badges', ['value' => $i->status])</td><td class="text-end">{{ $i->downtime_hours }}</td><td class="text-end">{{ $i->actual_loss_kusd !== null ? number_format($i->actual_loss_kusd, 2) : '' }}</td><td>@include('partials.badges', ['value' => $p['category']])</td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="{{ route('incidents.show', $i) }}"><i class="bi bi-eye"></i></a>
@if (auth()->user()->canWrite())<a class="btn btn-sm btn-outline-primary" href="{{ route('incidents.edit', $i) }}"><i class="bi bi-pencil"></i></a>@include('partials.delete', ['url' => route('incidents.destroy', $i), 'message' => 'Delete this incident and its actions?'])@endif</td></tr>
@empty <tr><td colspan="9" class="text-center text-muted p-4">No incidents found.</td></tr> @endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $incidents->links('pagination::bootstrap-5') }}</div>
@endsection

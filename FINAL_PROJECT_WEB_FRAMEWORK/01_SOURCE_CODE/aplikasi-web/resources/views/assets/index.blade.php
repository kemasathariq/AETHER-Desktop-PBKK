@extends('layouts.app')
@section('title', 'Assets')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">Assets</h3>@if (auth()->user()->canWrite())<a href="{{ route('assets.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New asset</a>@endif</div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
<thead><tr><th>Tag</th><th>Name</th><th>Type</th><th>Plant unit</th><th>Criticality</th><th>Incidents</th><th class="text-end">Actions</th></tr></thead><tbody>
@forelse ($assets as $a)
<tr><td><a href="{{ route('assets.show', $a) }}">{{ $a->tag }}</a></td><td>{{ $a->name }}</td><td>{{ $a->type }}</td><td>{{ $a->plant_unit }}</td><td>{{ $a->criticality }}</td><td>{{ $a->incidents_count }}</td>
<td class="text-end text-nowrap">@if (auth()->user()->canWrite())<a class="btn btn-sm btn-outline-primary" href="{{ route('assets.edit', $a) }}"><i class="bi bi-pencil"></i></a>@include('partials.delete', ['url' => route('assets.destroy', $a), 'message' => 'Delete this asset? Linked incidents are kept.'])@endif</td></tr>
@empty <tr><td colspan="7" class="text-center text-muted p-4">No assets yet.</td></tr> @endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $assets->links('pagination::bootstrap-5') }}</div>
@endsection

@extends('layouts.app')
@section('title', 'Actions')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">Action tracker</h3>@if (auth()->user()->canWrite())<a href="{{ route('actions.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New action</a>@endif</div>
<form class="row g-2 mb-3" method="GET"><div class="col-md-3"><select name="status" class="form-select" onchange="this.form.submit()"><option value="">All statuses</option>@foreach (\App\Models\Action::STATUSES as $s)<option @selected(request('status') === $s)>{{ $s }}</option>@endforeach</select></div></form>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
<thead><tr><th>Incident</th><th>Action</th><th>Owner</th><th>Target date</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody>
@forelse ($actions as $a)
<tr><td><a href="{{ route('incidents.show', $a->incident) }}">{{ $a->incident->tag_number }}</a></td><td>{{ $a->description }}</td><td>{{ $a->owner }}</td>
<td class="text-nowrap {{ $a->status !== 'Closed' && $a->target_date?->isPast() ? 'text-danger fw-bold' : '' }}">{{ $a->target_date?->format('d M Y') }}</td><td>@include('partials.badges', ['value' => $a->status])</td>
<td class="text-end text-nowrap">@if (auth()->user()->canWrite())<a class="btn btn-sm btn-outline-primary" href="{{ route('actions.edit', $a) }}"><i class="bi bi-pencil"></i></a>@include('partials.delete', ['url' => route('actions.destroy', $a), 'message' => 'Delete this action?'])@endif</td></tr>
@empty <tr><td colspan="6" class="text-center text-muted p-4">No actions found.</td></tr> @endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $actions->links('pagination::bootstrap-5') }}</div>
@endsection

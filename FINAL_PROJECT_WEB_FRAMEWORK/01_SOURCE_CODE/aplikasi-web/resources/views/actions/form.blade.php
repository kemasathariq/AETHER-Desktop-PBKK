@extends('layouts.app')
@section('title', $action->exists ? 'Edit action' : 'New action')
@section('content')
<h3 class="mb-3">{{ $action->exists ? 'Edit action' : 'New action' }}</h3>
<div class="card shadow-sm"><div class="card-body">
<form method="POST" action="{{ $action->exists ? route('actions.update', $action) : route('actions.store') }}">@csrf @if ($action->exists) @method('PUT') @endif
 @include('partials.select', ['name' => 'incident_id', 'label' => 'Incident', 'options' => $incidents->mapWithKeys(fn ($i) => [$i->id => $i->tag_number.' - '.\Illuminate\Support\Str::limit($i->title, 70)]), 'value' => $action->incident_id, 'blank' => 'Choose incident'])
 @include('partials.field', ['name' => 'description', 'label' => 'Action description', 'value' => $action->description, 'attrs' => 'required maxlength=500'])
 <div class="row"><div class="col-md-4">@include('partials.field', ['name' => 'owner', 'label' => 'Owner', 'value' => $action->owner, 'attrs' => 'required maxlength=100'])</div>
 <div class="col-md-4">@include('partials.field', ['name' => 'target_date', 'label' => 'Target date', 'type' => 'date', 'value' => $action->target_date?->toDateString()])</div>
 <div class="col-md-4">@include('partials.select', ['name' => 'status', 'label' => 'Status', 'options' => array_combine(\App\Models\Action::STATUSES, \App\Models\Action::STATUSES), 'value' => $action->status])</div></div>
 <button class="btn btn-primary">Save</button> <a href="{{ route('actions.index') }}" class="btn btn-link">Cancel</a>
</form></div></div>
@endsection

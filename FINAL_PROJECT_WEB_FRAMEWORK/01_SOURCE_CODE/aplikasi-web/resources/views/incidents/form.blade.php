@extends('layouts.app')
@section('title', $incident->exists ? 'Edit incident' : 'New incident')
@section('content')
<h3 class="mb-3">{{ $incident->exists ? 'Edit incident' : 'New incident' }}</h3>
@include('partials.errors')
<div class="card shadow-sm"><div class="card-body">
<form method="POST" action="{{ $incident->exists ? route('incidents.update', $incident) : route('incidents.store') }}">@csrf @if ($incident->exists) @method('PUT') @endif
<div class="row">
 <div class="col-md-12">@include('partials.field', ['name' => 'title', 'label' => 'Title', 'value' => $incident->title, 'attrs' => 'required maxlength=255'])</div>
 <div class="col-md-3">@include('partials.field', ['name' => 'plant', 'label' => 'Plant', 'value' => $incident->plant, 'attrs' => 'required maxlength=20'])</div>
 <div class="col-md-3">@include('partials.field', ['name' => 'tag_number', 'label' => 'Tag number', 'value' => $incident->tag_number, 'attrs' => 'required maxlength=40'])</div>
 <div class="col-md-6">@include('partials.select', ['name' => 'asset_id', 'label' => 'Linked asset (optional)', 'options' => $assets->mapWithKeys(fn ($a) => [$a->id => $a->tag.' - '.$a->name]), 'value' => $incident->asset_id, 'blank' => 'None'])</div>
 <div class="col-md-4">@include('partials.select', ['name' => 'status', 'label' => 'Status', 'options' => array_combine(\App\Models\Incident::STATUSES, \App\Models\Incident::STATUSES), 'value' => $incident->status])</div>
 <div class="col-md-4">@include('partials.field', ['name' => 'occurred_on', 'label' => 'Date occurred', 'type' => 'date', 'value' => $incident->occurred_on?->toDateString(), 'attrs' => 'max='.now()->toDateString()])</div>
 <div class="col-md-4">@include('partials.select', ['name' => 'pre_risk', 'label' => 'Pre-Risk class (reference)', 'options' => ['I' => 'I', 'II' => 'II', 'III' => 'III', 'IV' => 'IV'], 'value' => $incident->pre_risk, 'blank' => 'Not set'])</div>
 <div class="col-md-6">@include('partials.field', ['name' => 'component', 'label' => 'Component', 'value' => $incident->component, 'attrs' => 'maxlength=100'])</div>
 <div class="col-md-6">@include('partials.field', ['name' => 'failure_mechanism', 'label' => 'Failure mechanism', 'value' => $incident->failure_mechanism, 'attrs' => 'maxlength=100'])</div>
 <div class="col-md-6">@include('partials.field', ['name' => 'downtime_hours', 'label' => 'Downtime (hours, empty if unknown)', 'type' => 'number', 'value' => $incident->downtime_hours, 'attrs' => 'min=0 step=0.01'])</div>
 <div class="col-md-6">@include('partials.field', ['name' => 'actual_loss_kusd', 'label' => 'Actual loss (k USD, empty if unknown)', 'type' => 'number', 'value' => $incident->actual_loss_kusd, 'attrs' => 'min=0 step=0.01'])</div>
</div>
<div class="mb-3"><label class="form-label" for="description">Description</label><textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $incident->description) }}</textarea></div>
<button class="btn btn-primary">Save</button> <a href="{{ $incident->exists ? route('incidents.show', $incident) : route('incidents.index') }}" class="btn btn-link">Cancel</a>
</form></div></div>
@endsection

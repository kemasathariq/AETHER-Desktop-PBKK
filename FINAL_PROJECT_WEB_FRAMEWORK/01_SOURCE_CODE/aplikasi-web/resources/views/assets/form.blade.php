@extends('layouts.app')
@section('title', $asset->exists ? 'Edit asset' : 'New asset')
@section('content')
<h3 class="mb-3">{{ $asset->exists ? 'Edit asset' : 'New asset' }}</h3>
<div class="card shadow-sm"><div class="card-body">
<form method="POST" action="{{ $asset->exists ? route('assets.update', $asset) : route('assets.store') }}">@csrf @if ($asset->exists) @method('PUT') @endif
<div class="row"><div class="col-md-4">@include('partials.field', ['name' => 'tag', 'label' => 'Tag number', 'value' => $asset->tag, 'attrs' => 'required maxlength=40'])</div>
<div class="col-md-8">@include('partials.field', ['name' => 'name', 'label' => 'Name', 'value' => $asset->name, 'attrs' => 'required maxlength=150'])</div>
<div class="col-md-4">@include('partials.field', ['name' => 'type', 'label' => 'Type', 'value' => $asset->type, 'attrs' => 'maxlength=80'])</div>
<div class="col-md-4">@include('partials.field', ['name' => 'plant_unit', 'label' => 'Plant unit', 'value' => $asset->plant_unit, 'attrs' => 'maxlength=100'])</div>
<div class="col-md-4">@include('partials.select', ['name' => 'criticality', 'label' => 'Criticality', 'options' => ['Low' => 'Low', 'Medium' => 'Medium', 'High' => 'High'], 'value' => $asset->criticality, 'blank' => 'Not set'])</div></div>
<button class="btn btn-primary">Save</button> <a href="{{ route('assets.index') }}" class="btn btn-link">Cancel</a>
</form></div></div>
@endsection

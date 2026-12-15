@extends('layouts.app')
@section('title', $item->exists ? 'Edit item' : 'New item')
@section('content')
<h3 class="mb-3">{{ $item->exists ? 'Edit item' : 'New item' }}</h3>
@include('partials.errors')
<div class="card shadow-sm"><div class="card-body">
<form method="POST" action="{{ $item->exists ? route('items.update', $item) : route('items.store') }}">@csrf @if ($item->exists) @method('PUT') @endif
<div class="row">
  <div class="col-md-4">@include('partials.field', ['name' => 'sku', 'label' => 'SKU', 'value' => $item->sku, 'attrs' => 'required maxlength=40'])</div>
  <div class="col-md-8">@include('partials.field', ['name' => 'name', 'label' => 'Name', 'value' => $item->name, 'attrs' => 'required maxlength=150'])</div>
  <div class="col-md-6">@include('partials.select', ['name' => 'category_id', 'label' => 'Category', 'options' => $categories->pluck('name', 'id'), 'value' => $item->category_id, 'blank' => 'Choose category'])</div>
  <div class="col-md-6">@include('partials.field', ['name' => 'unit', 'label' => 'Unit (pcs, set, m)', 'value' => $item->unit, 'attrs' => 'required maxlength=20'])</div>
  @unless ($item->exists)<div class="col-md-4">@include('partials.field', ['name' => 'stock', 'label' => 'Opening stock', 'type' => 'number', 'value' => $item->stock ?? 0, 'attrs' => 'required min=0'])</div>@endunless
  <div class="col-md-4">@include('partials.field', ['name' => 'min_stock', 'label' => 'Minimum stock', 'type' => 'number', 'value' => $item->min_stock ?? 0, 'attrs' => 'required min=0'])</div>
  <div class="col-md-4">@include('partials.field', ['name' => 'unit_price', 'label' => 'Unit price', 'type' => 'number', 'value' => $item->unit_price ?? 0, 'attrs' => 'required min=0 step=0.01'])</div>
  <div class="col-md-12">@include('partials.field', ['name' => 'location', 'label' => 'Warehouse location', 'value' => $item->location, 'attrs' => 'maxlength=100'])</div>
</div>
<div class="mb-3"><label class="form-label" for="description">Description</label><textarea id="description" name="description" rows="3" class="form-control">{{ old('description', $item->description) }}</textarea></div>
@if ($item->exists)<p class="text-muted small">Stock changes only through stock transactions, so the history stays correct.</p>@endif
<button class="btn btn-primary">Save</button> <a href="{{ $item->exists ? route('items.show', $item) : route('items.index') }}" class="btn btn-link">Cancel</a>
</form></div></div>
@endsection

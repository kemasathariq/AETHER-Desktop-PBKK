@extends('layouts.app')
@section('title', 'New stock transaction')
@section('content')
<h3 class="mb-3">New stock transaction</h3>
<div class="card shadow-sm"><div class="card-body">
<form method="POST" action="{{ route('transactions.store') }}">@csrf
<div class="row"><div class="col-md-6">@include('partials.select', ['name' => 'item_id', 'label' => 'Item', 'options' => $items->mapWithKeys(fn ($i) => [$i->id => $i->sku.' - '.$i->name.' (stock '.$i->stock.')']), 'value' => $transaction->item_id, 'blank' => 'Choose item'])</div>
<div class="col-md-3">@include('partials.select', ['name' => 'type', 'label' => 'Type', 'options' => ['in' => 'Stock in (receipt)', 'out' => 'Stock out (issue)'], 'value' => $transaction->type])</div>
<div class="col-md-3">@include('partials.field', ['name' => 'quantity', 'label' => 'Quantity', 'type' => 'number', 'value' => $transaction->quantity, 'attrs' => 'required min=1'])</div>
<div class="col-md-4">@include('partials.field', ['name' => 'trans_date', 'label' => 'Date', 'type' => 'date', 'value' => $transaction->trans_date instanceof \Carbon\Carbon ? $transaction->trans_date->toDateString() : $transaction->trans_date, 'attrs' => 'required max='.now()->toDateString()])</div>
<div class="col-md-8">@include('partials.select', ['name' => 'incident_id', 'label' => 'Related incident (optional)', 'options' => $incidents->mapWithKeys(fn ($i) => [$i->id => $i->tag_number.' - '.\Illuminate\Support\Str::limit($i->title, 60)]), 'value' => $transaction->incident_id, 'blank' => 'None'])</div></div>
@include('partials.field', ['name' => 'note', 'label' => 'Note', 'value' => $transaction->note, 'attrs' => 'maxlength=255'])
<button class="btn btn-primary">Save</button> <a href="{{ route('transactions.index') }}" class="btn btn-link">Cancel</a>
</form></div></div>
@endsection

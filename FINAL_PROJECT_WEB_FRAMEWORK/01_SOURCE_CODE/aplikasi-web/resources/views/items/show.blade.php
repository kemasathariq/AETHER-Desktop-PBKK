@extends('layouts.app')
@section('title', $item->name)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">{{ $item->name }} <small class="text-muted">{{ $item->sku }}</small></h3>
<div>@if (auth()->user()->canWrite())<a href="{{ route('transactions.create', ['item' => $item->id, 'type' => 'in']) }}" class="btn btn-success btn-sm">Stock in</a> <a href="{{ route('transactions.create', ['item' => $item->id, 'type' => 'out']) }}" class="btn btn-danger btn-sm">Stock out</a> <a href="{{ route('items.edit', $item) }}" class="btn btn-outline-primary btn-sm">Edit</a>@endif <a href="{{ route('items.index') }}" class="btn btn-link btn-sm">Back</a></div></div>
<div class="row g-3 mb-3">
 <div class="col-md-5"><div class="card shadow-sm h-100"><div class="card-body"><dl class="row mb-0">
  <dt class="col-5">Category</dt><dd class="col-7">{{ $item->category->name }}</dd>
  <dt class="col-5">Stock</dt><dd class="col-7 {{ $item->isLowStock() ? 'text-danger fw-bold' : '' }}">{{ $item->stock }} {{ $item->unit }} @if ($item->isLowStock())<span class="badge text-bg-danger">Low</span>@endif</dd>
  <dt class="col-5">Minimum stock</dt><dd class="col-7">{{ $item->min_stock }}</dd>
  <dt class="col-5">Unit price</dt><dd class="col-7">{{ number_format($item->unit_price, 2) }}</dd>
  <dt class="col-5">Location</dt><dd class="col-7">{{ $item->location ?: '-' }}</dd>
  <dt class="col-5">Description</dt><dd class="col-7">{{ $item->description ?: '-' }}</dd></dl></div></div></div>
 <div class="col-md-7"><div class="card shadow-sm h-100"><div class="card-header">Transaction history</div><div class="table-responsive"><table class="table table-sm mb-0">
  <thead><tr><th>Date</th><th>Type</th><th>Qty</th><th>Incident</th><th>By</th></tr></thead><tbody>
  @forelse ($transactions as $t)<tr><td>{{ $t->trans_date->format('d M Y') }}</td><td>@include('partials.badges', ['value' => $t->type])</td><td>{{ $t->quantity }}</td>
   <td>@if ($t->incident)<a href="{{ route('incidents.show', $t->incident) }}">{{ $t->incident->tag_number }}</a>@else - @endif</td><td>{{ $t->user?->name }}</td></tr>
  @empty <tr><td colspan="5" class="text-muted p-3">No transactions yet.</td></tr> @endforelse
  </tbody></table></div></div></div>
</div>
{{ $transactions->links('pagination::bootstrap-5') }}
@endsection

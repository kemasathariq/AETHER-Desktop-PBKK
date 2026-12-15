@extends('layouts.app')
@section('title', 'Stock transactions')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">Stock transactions</h3>@if (auth()->user()->canWrite())<a href="{{ route('transactions.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New transaction</a>@endif</div>
<form class="row g-2 mb-3" method="GET">
 <div class="col-md-3"><select name="type" class="form-select"><option value="">In and out</option><option value="in" @selected(request('type') === 'in')>Stock in</option><option value="out" @selected(request('type') === 'out')>Stock out</option></select></div>
 <div class="col-md-4"><select name="item" class="form-select"><option value="">All items</option>@foreach ($items as $i)<option value="{{ $i->id }}" @selected(request('item') == $i->id)>{{ $i->sku }} - {{ $i->name }}</option>@endforeach</select></div>
 <div class="col-md-3"><button class="btn btn-secondary">Filter</button> <a href="{{ route('transactions.index') }}" class="btn btn-link">Reset</a></div>
</form>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
<thead><tr><th>Date</th><th>Type</th><th>Item</th><th class="text-end">Qty</th><th>Incident</th><th>By</th><th>Note</th><th></th></tr></thead><tbody>
@forelse ($transactions as $t)
<tr><td class="text-nowrap">{{ $t->trans_date->format('d M Y') }}</td><td>@include('partials.badges', ['value' => $t->type])</td><td><a href="{{ route('items.show', $t->item) }}">{{ $t->item->name }}</a></td><td class="text-end">{{ $t->quantity }}</td>
<td>@if ($t->incident)<a href="{{ route('incidents.show', $t->incident) }}">{{ $t->incident->tag_number }}</a>@else - @endif</td><td>{{ $t->user?->name }}</td><td>{{ $t->note }}</td>
<td class="text-end">@if (auth()->user()->canWrite())@include('partials.delete', ['url' => route('transactions.destroy', $t), 'message' => 'Delete this transaction and reverse the stock?'])@endif</td></tr>
@empty <tr><td colspan="8" class="text-center text-muted p-4">No transactions found.</td></tr> @endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $transactions->links('pagination::bootstrap-5') }}</div>
@endsection

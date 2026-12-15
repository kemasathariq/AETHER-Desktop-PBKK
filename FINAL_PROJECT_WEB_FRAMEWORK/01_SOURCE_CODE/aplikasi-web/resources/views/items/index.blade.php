@extends('layouts.app')
@section('title', 'Items')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">Spare part items</h3>
@if (auth()->user()->canWrite())<a href="{{ route('items.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New item</a>@endif</div>
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search name or SKU"></div>
    <div class="col-md-3"><select name="category" class="form-select"><option value="">All categories</option>@foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div class="col-md-2 d-flex align-items-center"><div class="form-check"><input class="form-check-input" type="checkbox" name="low" value="1" id="low" @checked(request()->boolean('low'))><label class="form-check-label" for="low">Low stock only</label></div></div>
    <div class="col-md-3"><button class="btn btn-secondary">Filter</button> <a href="{{ route('items.index') }}" class="btn btn-link">Reset</a></div>
</form>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
<thead><tr><th>SKU</th><th>Name</th><th>Category</th><th class="text-end">Stock</th><th class="text-end">Min</th><th class="text-end">Unit price</th><th>Location</th><th class="text-end">Actions</th></tr></thead><tbody>
@forelse ($items as $i)
<tr><td>{{ $i->sku }}</td><td><a href="{{ route('items.show', $i) }}">{{ $i->name }}</a></td><td>{{ $i->category->name }}</td>
<td class="text-end {{ $i->isLowStock() ? 'text-danger fw-bold' : '' }}">{{ $i->stock }} {{ $i->unit }}</td><td class="text-end">{{ $i->min_stock }}</td><td class="text-end">{{ number_format($i->unit_price, 2) }}</td><td>{{ $i->location }}</td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="{{ route('items.show', $i) }}"><i class="bi bi-eye"></i></a>
@if (auth()->user()->canWrite())<a class="btn btn-sm btn-outline-primary" href="{{ route('items.edit', $i) }}"><i class="bi bi-pencil"></i></a>@include('partials.delete', ['url' => route('items.destroy', $i), 'message' => 'Delete this item?'])@endif</td></tr>
@empty <tr><td colspan="8" class="text-center text-muted p-4">No items found.</td></tr> @endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection

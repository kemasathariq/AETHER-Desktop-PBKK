@extends('layouts.app')
@section('title', 'Categories')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">Categories</h3><a href="{{ route('categories.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New category</a></div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
<thead><tr><th>Name</th><th>Description</th><th>Items</th><th class="text-end">Actions</th></tr></thead><tbody>
@forelse ($categories as $c)
<tr><td>{{ $c->name }}</td><td>{{ $c->description }}</td><td>{{ $c->items_count }}</td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('categories.edit', $c) }}"><i class="bi bi-pencil"></i></a>
@include('partials.delete', ['url' => route('categories.destroy', $c), 'message' => 'Delete this category?'])</td></tr>
@empty <tr><td colspan="4" class="text-center text-muted p-4">No categories yet.</td></tr> @endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $categories->links('pagination::bootstrap-5') }}</div>
@endsection

@extends('layouts.app')
@section('title', $category->exists ? 'Edit category' : 'New category')
@section('content')
<h3 class="mb-3">{{ $category->exists ? 'Edit category' : 'New category' }}</h3>
<div class="card shadow-sm"><div class="card-body">
<form method="POST" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}">@csrf @if ($category->exists) @method('PUT') @endif
    @include('partials.field', ['name' => 'name', 'label' => 'Name', 'value' => $category->name, 'attrs' => 'required maxlength=100'])
    <div class="mb-3"><label class="form-label" for="description">Description</label><textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>@error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <button class="btn btn-primary">Save</button> <a href="{{ route('categories.index') }}" class="btn btn-link">Cancel</a>
</form></div></div>
@endsection

@extends('layouts.app')
@section('title', $user->exists ? 'Edit user' : 'New user')
@section('content')
<h3 class="mb-3">{{ $user->exists ? 'Edit user' : 'New user' }}</h3>
<div class="card shadow-sm"><div class="card-body">
<form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}">@csrf @if ($user->exists) @method('PUT') @endif
<div class="row"><div class="col-md-6">@include('partials.field', ['name' => 'name', 'label' => 'Name', 'value' => $user->name, 'attrs' => 'required maxlength=100'])</div>
<div class="col-md-6">@include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $user->email, 'attrs' => 'required'])</div>
<div class="col-md-4">@include('partials.select', ['name' => 'role', 'label' => 'Role', 'options' => \App\Models\User::ROLES, 'value' => $user->role])</div>
<div class="col-md-4">@include('partials.field', ['name' => 'password', 'label' => $user->exists ? 'New password (leave empty to keep)' : 'Password', 'type' => 'password', 'attrs' => $user->exists ? '' : 'required'])</div>
<div class="col-md-4">@include('partials.field', ['name' => 'password_confirmation', 'label' => 'Confirm password', 'type' => 'password'])</div></div>
<button class="btn btn-primary">Save</button> <a href="{{ route('users.index') }}" class="btn btn-link">Cancel</a>
</form></div></div>
@endsection

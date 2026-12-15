@extends('layouts.app')
@section('title', 'Users')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">Users</h3><a href="{{ route('users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> New user</a></div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-hover mb-0 align-middle"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th class="text-end">Actions</th></tr></thead><tbody>
@foreach ($users as $u)<tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td><span class="badge text-bg-{{ $u->role === 'admin' ? 'danger' : ($u->role === 'staff' ? 'primary' : 'secondary') }}">{{ $u->role }}</span></td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-primary" href="{{ route('users.edit', $u) }}"><i class="bi bi-pencil"></i></a>@unless ($u->is(auth()->user()))@include('partials.delete', ['url' => route('users.destroy', $u), 'message' => 'Delete this user?'])@endunless</td></tr>@endforeach
</tbody></table></div></div><div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
@endsection

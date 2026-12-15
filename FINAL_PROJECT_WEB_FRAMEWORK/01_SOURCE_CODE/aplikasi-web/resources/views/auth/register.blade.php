@extends('layouts.app')
@section('title', 'Register')
@section('content')
<div class="row justify-content-center mt-5"><div class="col-md-5 col-lg-4">
    <h3 class="text-center fw-bold mb-3">Create account</h3>
    <div class="card shadow-sm"><div class="card-body p-4">
        @include('partials.errors')
        <form method="POST" action="{{ route('register') }}">@csrf
            <div class="mb-3"><label class="form-label" for="name">Name</label><input id="name" name="name" value="{{ old('name') }}" class="form-control" required></div>
            <div class="mb-3"><label class="form-label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
            <div class="mb-3"><label class="form-label" for="password">Password (min 8)</label><input id="password" type="password" name="password" class="form-control" required></div>
            <div class="mb-3"><label class="form-label" for="password_confirmation">Confirm password</label><input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required></div>
            <button class="btn btn-primary w-100">Register</button>
        </form>
        <hr><p class="small mb-0 text-center"><a href="{{ route('login') }}">Back to login</a></p>
    </div></div>
</div></div>
@endsection

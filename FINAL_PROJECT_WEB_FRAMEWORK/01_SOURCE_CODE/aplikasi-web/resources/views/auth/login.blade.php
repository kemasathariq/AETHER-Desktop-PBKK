@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="row justify-content-center mt-5"><div class="col-md-5 col-lg-4">
    <div class="text-center mb-4"><h2 class="fw-bold"><i class="bi bi-gear-wide-connected"></i> AETHER Inventory</h2><p class="text-muted">Incident follow up and spare part stock in one place.</p></div>
    <div class="card shadow-sm"><div class="card-body p-4">
        @include('partials.errors')
        <form method="POST" action="{{ route('login') }}">@csrf
            <div class="mb-3"><label class="form-label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus></div>
            <div class="mb-3"><label class="form-label" for="password">Password</label><input id="password" type="password" name="password" class="form-control" required></div>
            <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Remember me</label></div>
            <button class="btn btn-primary w-100">Login</button>
        </form>
        <hr><p class="small mb-0 text-center">No account? <a href="{{ route('register') }}">Register</a> (read-only access)</p>
    </div></div>
</div></div>
@endsection

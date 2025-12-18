@extends('layouts.auth')

@section('content')
    <div class="card">
        <div class="card-body">

            <h4 class="text-center mb-3">Admin Login</h4>

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <input type="email" name="email" class="form-control mb-3" placeholder="Email">
                <input type="password" name="password" class="form-control mb-3" placeholder="Password">

                <button class="btn btn-primary w-100">Login</button>
            </form>

            <p class="mt-3 text-center">
                <a href="{{ route('register') }}">Register Admin</a>
            </p>

        </div>
    </div>
@endsection

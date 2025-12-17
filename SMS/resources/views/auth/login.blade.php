@extends('layouts.auth')

@section('content')
    <div class="card">
        <div class="card-body login-card-body">

            <h4 class="text-center mb-3">Admin Login</h4>

            <form method="POST" action="{{ route('login.post') }}">
                @csrf

                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email">
                </div>

                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password">
                </div>

                <button class="btn btn-primary w-100">Login</button>
            </form>

            <p class="mt-3 text-center">
                <a href="{{ route('register') }}">Register Admin</a>
            </p>

        </div>
    </div>
@endsection

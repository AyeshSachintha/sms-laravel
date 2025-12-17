@extends('layouts.auth')

@section('content')
    <div class="card">
        <div class="card-body">

            <h4 class="text-center mb-3">Register Admin</h4>

            <form method="POST" action="{{ route('register.post') }}">
                @csrf

                <div class="mb-3">
                    <input type="text" name="name" class="form-control" placeholder="Name">
                </div>

                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email">
                </div>

                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password">
                </div>

                <button class="btn btn-success w-100">Register</button>
            </form>

            <p class="mt-3 text-center">
                <a href="{{ route('login') }}">Back to Login</a>
            </p>

        </div>
    </div>
@endsection

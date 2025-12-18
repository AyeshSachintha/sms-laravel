@extends('layouts.auth')

@section('content')
    <div class="card">
        <div class="card-body">

            <h4 class="text-center mb-3">Register Admin</h4>

            <form method="POST" action="{{ route('register.post') }}">
                @csrf

                <input type="text" name="name" class="form-control mb-3" placeholder="Name">
                <input type="email" name="email" class="form-control mb-3" placeholder="Email">
                <input type="password" name="password" class="form-control mb-3" placeholder="Password">

                <button class="btn btn-success w-100">Register</button>
            </form>

            <p class="mt-3 text-center">
                <a href="{{ route('login') }}">Back to Login</a>
            </p>

        </div>
    </div>
@endsection

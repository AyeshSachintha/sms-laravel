@extends('app')

@section('content')
    <div class="card shadow-sm w-50 mx-auto mt-4">
        <div class="card-header bg-white">
            <h4>Add Teacher</h4>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('teacher.store') }}">
                @csrf

                <label>Name</label>
                <input type="text" name="teacher_name" class="form-control mb-2">

                <label>Email</label>
                <input type="email" name="email" class="form-control mb-2">

                <label>Phone</label>
                <input type="text" name="phone" class="form-control mb-2">

                <label>Subject</label>
                <input type="text" name="subject" class="form-control mb-2">

                <button class="btn btn-primary">Save</button>
                <a href="{{ route('teacher.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
@endsection

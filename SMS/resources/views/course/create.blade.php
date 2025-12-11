@extends('app')

@php
    $page_title = "Add New Course";
@endphp

@section('content')
    <div class="card shadow-sm mt-4 w-75 mx-auto">
        <div class="card-header bg-white">
            <h4>Add New Course</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('course.store') }}" method="POST">
                @csrf

                <label>Course ID</label>
                <input type="number" name="course_id" class="form-control mb-3">

                <label>Course Name</label>
                <input type="text" name="course_name" class="form-control mb-3">

                <select name="class_id" required>
                    <option value="">Select Class</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->class_id }}">{{ $c->class_name }}</option>
                    @endforeach
                </select>



                <button class="btn btn-success">Save</button>
                <a href="{{ route('course.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
@endsection

@extends('app')

@php
    $page_title = "Add New Grade";
@endphp


@section('content')

    <div class="d-flex justify-content-center mt-4">
        <div class="card shadow-sm w-75">
            <div class="card-header">
                <h4 class="fw-bold mb-0">Add New Grade</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('grade.store') }}" method="POST">
                    @csrf

                    <label class="mb-1">Grade ID</label>
                    <input type="number" name="grade_id"
                           class="form-control mb-3"
                           placeholder="Enter grade ID">

                    <label class="mb-1">Grade Name</label>
                    <input type="text" name="grade_name"
                           class="form-control mb-3"
                           placeholder="Enter grade name">

                    <label class="mb-1">Class</label>
                    <select name="class_id" class="form-control mb-3" required>
                        <option value="">-- Select Class --</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->class_id }}">
                                {{ $c->class_name }}
                            </option>
                        @endforeach
                    </select>


                    <button class="btn btn-success">Save</button>
                    <a href="{{ route('grade.index') }}" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>
    </div>

@endsection

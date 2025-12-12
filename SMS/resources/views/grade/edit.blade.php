@extends('app')

@php
    $page_title = "Edit Grade";
@endphp


@section('content')

    <div class="d-flex justify-content-center mt-4">
        <div class="card shadow-sm w-75">
            <div class="card-header">
                <h4 class="fw-bold mb-0">Edit Grade</h4>
            </div>

            <div class="card-body">
                <form action="{{ route('grade.update', $grade->grade_id) }}" method="POST">
                    @csrf @method('PUT')

                    <label>Grade ID</label>
                    <input type="number" value="{{ $grade->grade_id }}"
                           class="form-control mb-3" readonly>

                    <label>Grade Name</label>
                    <input type="text" name="grade_name"
                           value="{{ $grade->grade_name }}"
                           class="form-control mb-3">

                    <label>Class</label>
                    <select name="class_id" class="form-control mb-3">
                        @foreach($classes as $c)
                            <option value="{{ $c->class_id }}"
                                {{ $grade->class_id == $c->class_id ? 'selected' : '' }}>
                                {{ $c->class_name }}
                            </option>
                        @endforeach
                    </select>


                    <button class="btn btn-warning">Update</button>
                    <a href="{{ route('grade.index') }}" class="btn btn-secondary">Back</a>
                </form>
            </div>
        </div>
    </div>

@endsection

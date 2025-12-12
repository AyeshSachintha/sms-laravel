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

                <label class="mb-1">Subjects <span class="text-danger">*</span></label>
                <select name="subject_ids[]" class="form-control mb-3" multiple required style="height: 200px;">
                    <option value="">select multiple</option>
                    @foreach($subjects as $s)
                        <option value="{{ $s->subject_id }}">{{ $s->subject_name }}</option>
                    @endforeach
                </select>
                {{--<small class="text-muted">Hold Ctrl (Windows) or Cmd (Mac) to select multiple subjects.</small>--}}





                <button class="btn btn-success">Save</button>
                <a href="{{ route('course.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
@endsection

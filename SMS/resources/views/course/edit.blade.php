@extends('app')

@php $page_title = "Edit Course" @endphp

@section('content')
    <div class="card shadow-sm mt-4 w-75 mx-auto">
        <div class="card-header bg-white">
            <h4>Edit Course</h4>
        </div>

        <div class="card-body">
            <form action="{{ route('course.update', $course->course_id) }}" method="POST">
                @csrf
                @method('PUT')

                <label>Course ID</label>
                <input type="number" value="{{ $course->course_id }}" class="form-control mb-3" disabled>

                <label>Course Name</label>
                <input type="text" name="course_name" value="{{ $course->course_name }}" class="form-control mb-3" required>

                <label class="mb-1">Subjects <span class="text-danger">*</span></label>
                <select name="subject_ids[]" class="form-control mb-3" multiple required style="height: 200px;">
                    @foreach($subjects as $s)
                        <option value="{{ $s->subject_id }}"
                            {{ $course->subjects->contains($s->subject_id) ? 'selected' : '' }}>
                            {{ $s->subject_name }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">Hold Ctrl/Cmd to select multiple.</small>

                <button class="btn btn-success mt-3">Update</button>
                <a href="{{ route('course.index') }}" class="btn btn-secondary mt-3">Back</a>
            </form>
        </div>
    </div>
@endsection

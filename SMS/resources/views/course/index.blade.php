@extends('app')

@php
    $page_title = "Course List";
@endphp

@section('content')

    <div class="card shadow-sm mt-4">
        <div class="card-header d-flex justify-content-between">
            <h4>Course List</h4>
            <a href="{{ route('course.create') }}" class="btn btn-primary btn-sm">+ Add Course</a>
        </div>

        <div class="card-body">

            {{-- success message --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered">
                <thead class="table-dark">
                <tr>
                    <th>Course ID</th>
                    <th>Course Name</th>
                    <th>Subject</th> {{-- FIXED (one subject only) --}}
                    <th width="170">Actions</th>
                </tr>
                </thead>

                <tbody>
                @foreach($courses as $course)
                    <tr>
                        <td>{{ $course->course_id }}</td>
                        <td>{{ $course->course_name }}</td>

                        <td>
                            {{--
                                FIXED:
                                Course has ONE subject on subject_id.
                                So $course->subjects cannot be used.
                                Use $course->subject instead.
                            --}}
                            @if($course->subject)
                                {{ $course->subject->subject_name }}
                            @else
                                <em>No subject assigned</em>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('course.edit', $course->course_id) }}"
                               class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('course.destroy', $course->course_id) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Delete this course?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>

            </table>
        </div>
    </div>

@endsection

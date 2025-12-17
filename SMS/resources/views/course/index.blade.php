@extends('app')

@php
    $page_title = "Course List";
@endphp

@section('content')

    <div class="card-header bg-white">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

            <div class="d-flex align-items-center gap-3">
                <h4 class="fw-bold mb-0">Course List</h4>

                <input type="text" id="searchInput"
                       class="form-control"
                       placeholder="Search course..."
                       style="width:220px;">
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('course.create') }}"
                   class="btn btn-primary btn-sm">
                    + Add Course
                </a>

                <a href="{{ route('course.export') }}"
                   class="btn btn-success btn-sm">
                    Export Excel
                </a>
            </div>

            <form action="{{ route('course.import') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="d-flex gap-2">
                @csrf
                <input type="file" name="file"
                       class="form-control form-control-sm"
                       style="width:180px;" required>

                <button class="btn btn-info btn-sm">
                    Import Excel
                </button>
            </form>

        </div>
    </div>


    <div class="card-body">

            {{-- success message --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

          {{--  <input type="text" id="searchInput"
                   class="form-control mb-3"
                   style="width: 300px;"
                   placeholder="Search course...">--}}



            <table class="table table-bordered" id="courseTable">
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
                            @forelse($course->subjects as $subject)
                                <span class="badge bg-info">
            {{ $subject->subject_name }}
        </span>
                            @empty
                                <em>No subjects assigned</em>
                            @endforelse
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

    <script>
        document.getElementById("searchInput").addEventListener("keyup", function () {
            let searchValue = this.value.toLowerCase();
            let rows = document.querySelectorAll("#courseTable tbody tr");

            rows.forEach(function (row) {
                row.style.display = row.textContent.toLowerCase().includes(searchValue)
                    ? ""
                    : "none";
            });
        });
    </script>


@endsection

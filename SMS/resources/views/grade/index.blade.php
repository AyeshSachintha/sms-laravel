@extends('app')

@php
    $page_title = "Grade List";
@endphp


@section('content')

    <div class="card-header bg-white">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

            {{-- LEFT : Title + Search --}}
            <div class="d-flex align-items-center gap-3">
                <h4 class="fw-bold mb-0">Grade List</h4>

                <input type="text"
                       id="searchInput"
                       class="form-control"
                       placeholder="Search grade..."
                       style="width:220px;">
            </div>

            {{-- CENTER : Add + Export --}}
            <div class="d-flex gap-2">
                <a href="{{ route('grade.create') }}"
                   class="btn btn-primary btn-sm px-3">
                    + Add Grade
                </a>

                <a href="{{ route('grade.export') }}"
                   class="btn btn-success btn-sm px-3">
                    Export Excel
                </a>
            </div>

            {{-- RIGHT : Import --}}
            <form action="{{ route('grade.import') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="d-flex align-items-center gap-2">
                @csrf

                <input type="file"
                       name="file"
                       class="form-control form-control-sm"
                       style="width:180px;"
                       required>

                <button class="btn btn-info btn-sm px-3">
                    Import Excel
                </button>
            </form>

        </div>
    </div>


    <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-bordered" id="gradeTable">
                <thead class="table-dark">
                <tr>
                    <th width="100">Grade ID</th>
                    <th>Grade Name</th>
                    <th>Class Name</th>

                    <th width="180">Actions</th>
                </tr>
                </thead>

                <tbody>
                @foreach($grades as $g)
                    <tr>

                        <td class="fw-semibold">{{ $g->grade_id }}</td>
                        <td>{{ $g->grade_name }}</td>

                        <td>{{ $g->class->class_name ?? 'N/A' }}</td>




                        <td>
                            <a href="{{ route('grade.edit', $g->grade_id) }}"
                               class="btn btn-warning btn-sm px-3">Edit</a>

                            <form action="{{ route('grade.destroy', $g->grade_id) }}"
                                  method="POST" class="d-inline deleteForm">
                                @csrf @method('DELETE')

                                <button type="submit"
                                        class="btn btn-danger btn-sm px-3 deleteBtn">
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

    {{-- Search --}}
    <script>
        document.getElementById('searchInput').addEventListener('keyup', function () {
            let value = this.value.toLowerCase();
            document.querySelectorAll('#gradeTable tbody tr').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
            });
        });
    </script>

    {{-- SweetAlert Delete --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.querySelectorAll('.deleteForm').forEach(form => {
            form.addEventListener('submit', function(e){
                e.preventDefault();

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This grade will be deleted!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Delete'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        });
    </script>

@endsection

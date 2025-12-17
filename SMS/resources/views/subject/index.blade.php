
@extends('app')

@php $page_title = "Subject List"; @endphp

@section('content')

    <div class="d-flex gap-2 align-items-center">

        <input type="text" id="searchInput" class="form-control"
               placeholder="Search subject..." style="width:200px">

        <a href="{{ route('subject.create') }}"
           class="btn btn-primary btn-sm">
            + Add Subject
        </a>

        <a href="{{ route('subject.export') }}"
           class="btn btn-success btn-sm">
            Export Excel
        </a>

        <form action="{{ route('subject.import') }}"
              method="POST"
              enctype="multipart/form-data"
              class="d-flex gap-2">
            @csrf
            <input type="file" name="file" class="form-control form-control-sm" required>
            <button class="btn btn-info btn-sm">
                Import Excel
            </button>
        </form>

    </div>

    <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success mb-3">{{ session('success') }}</div>
            @endif

            <table class="table table-bordered" id="subjectTable">
                <thead class="table-dark">
                <tr>
                    <th>Subject ID</th>
                    <th>Subject Name</th>
                    <th width="180">Actions</th>
                </tr>
                </thead>

                <tbody>
                @foreach($subjects as $subject)
                    <tr>
                        <td>{{ $subject->subject_id }}</td>
                        <td>{{ $subject->subject_name }}</td>

                        <td>
                            <a href="{{ route('subject.edit', $subject->subject_id) }}"
                               class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('subject.destroy', $subject->subject_id) }}"
                                  method="POST" class="d-inline deleteForm">
                                @csrf
                                @method('DELETE')

                                <button type="button" class="btn btn-danger btn-sm deleteBtn">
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


@section('script')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Search
        document.getElementById('searchInput').addEventListener('keyup', function () {
            let value = this.value.toLowerCase();
            document.querySelectorAll("#subjectTable tbody tr").forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(value) ? "" : "none";
            });
        });

        // Sweetalert delete
        document.querySelectorAll('.deleteBtn').forEach(btn => {
            btn.addEventListener('click', function(){
                let form = this.closest("form");

                Swal.fire({
                    title: "Are you sure?",
                    text: "This subject will be deleted!",
                    icon: "warning",
                    showCancelButton: true
                }).then((res)=>{
                    if(res.isConfirmed){
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection

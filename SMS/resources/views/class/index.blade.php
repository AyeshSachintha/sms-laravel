@extends('app')

@section('content')

    <div class="card shadow-sm mt-4">
        <div class="card-header d-flex justify-content-between align-items-center bg-white">
            <h4 class="fw-bold mb-0">Class List</h4>

            <a href="{{ route('class.create') }}" class="btn btn-primary btn-sm">+ Add Class</a>
            <a href="{{ route('class.export') }}" class="btn btn-success btn-sm">
                Export Excel
            </a>

            <form action="{{ route('class.import') }}" method="POST" enctype="multipart/form-data" class="d-inline">
                @csrf
                <input type="file" name="file" required>
                <button class="btn btn-primary btn-sm">Import Excel</button>
            </form>



        </div>

        <div class="card-body">

            <input type="text" id="searchInput" placeholder="Search class..." class="form-control w-25 mb-3">

            <table class="table table-bordered text-center align-middle">
                <thead class="table-dark">
                <tr>
                    <th>Class ID</th>
                    <th>Class Name</th>
                    <th width="200">Actions</th>
                </tr>
                </thead>

                <tbody id="tableData">
                @foreach($classes as $cl)
                    <tr>
                        <td>{{ $cl->class_id }}</td>
                        <td>{{ $cl->class_name }}</td>

                        <td>
                            <button class="btn btn-info btn-sm viewBtn"
                                    data-id="{{ $cl->class_id }}"
                                    data-name="{{ $cl->class_name }}">
                                View
                            </button>



                            <button class="btn btn-warning btn-sm editBtn"
                                    data-id="{{ $cl->class_id }}"
                                    data-name="{{ $cl->class_name }}">
                                Edit
                            </button>


                            <form method="POST" action="{{ route('class.destroy',$cl->class_id) }}"
                                  class="d-inline deleteForm">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm deleteBtn">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>

            </table>
        </div>
    </div>


    <!-- View Modal -->
    <div class="modal fade" id="viewModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">Class Details</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Class ID:</strong> <span id="v_id"></span></p>
                    <p><strong>Class Name:</strong> <span id="v_name"></span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog">
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title">Edit Class</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <input type="hidden" id="hidden_id" name="class_id">

                        <label>Class ID</label>
                        <input type="text" class="form-control mb-2" id="e_id" disabled>

                        <label>Class Name</label>
                        <input type="text" class="form-control mb-2" id="e_name" name="class_name">
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-primary">Update</button>
                    </div>

                </div>
            </form>
        </div>
    </div>

@endsection


@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>

        // 🔍 Search filter
        $("#searchInput").on("keyup", function () {
            let value = $(this).val().toLowerCase();
            $("#tableData tr").filter(function () {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

        // 👁 View
        $('.viewBtn').click(function () {
            $('#v_id').text($(this).data('id'));
            $('#v_name').text($(this).data('name'));
            $('#viewModal').modal('show');
        });


        // ✏ Edit
        $('.editBtn').click(function () {
            let id = $(this).data('id');
            let name = $(this).data('name');

            $('#e_id').val(id);        // <-- show id
            $('#e_name').val(name);

            $('#editForm').attr('action', '/class/' + id);
            $('#editModal').modal('show');
        });


        // ❌ Delete with SweetAlert
        $('.deleteBtn').click(function (e) {
            e.preventDefault();
            let form = $(this).closest('form');

            Swal.fire({
                icon: 'warning',
                title: 'Are you sure?',
                text: 'This class will be deleted!',
                showCancelButton: true,
                confirmButtonText: 'Yes Delete',
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });

    </script>
@endpush

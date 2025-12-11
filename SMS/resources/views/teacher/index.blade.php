@extends('app')

@section('content')

    <h4 class="mb-3">Teacher List</h4>

    <input type="text" id="searchTeacher" placeholder="Search..." class="form-control w-25 mb-3">

    <a href="{{ route('teacher.create') }}" class="btn btn-primary mb-3">+ Add Teacher</a>

    <table class="table table-bordered text-center" id="teacherTable">
        <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Subject</th>
            <th>Actions</th>
        </tr>
        </thead>

        <tbody>
        @foreach($teachers as $t)
            <tr>
                <td>{{ $t->teacher_id }}</td>
                <td>{{ $t->teacher_name }}</td>
                <td>{{ $t->email }}</td>
                <td>{{ $t->phone }}</td>
                <td>{{ $t->subject }}</td>
                <td>
                    <button class="btn btn-info btn-sm viewBtn"
                            data-name="{{ $t->teacher_name }}"
                            data-email="{{ $t->email }}"
                            data-phone="{{ $t->phone }}"
                            data-subject="{{ $t->subject }}">
                        View
                    </button>

                    <button class="btn btn-warning btn-sm editBtn"
                            data-id="{{ $t->teacher_id }}"
                            data-name="{{ $t->teacher_name }}"
                            data-email="{{ $t->email }}"
                            data-phone="{{ $t->phone }}"
                            data-subject="{{ $t->subject }}">
                        Edit
                    </button>

                    <form action="{{ route('teacher.destroy', $t->teacher_id) }}" method="POST" class="d-inline deleteForm">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm deleteBtn">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <!-- VIEW MODAL -->
    <div class="modal fade" id="viewModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <h5 class="modal-title bg-info p-2 text-white">Teacher Details</h5>
                <div class="modal-body">
                    <p><b>Name:</b> <span id="v_name"></span></p>
                    <p><b>Email:</b> <span id="v_email"></span></p>
                    <p><b>Phone:</b> <span id="v_phone"></span></p>
                    <p><b>Subject:</b> <span id="v_subject"></span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- EDIT MODAL -->
    <div class="modal fade" id="editModal">
        <div class="modal-dialog">
            <form id="editForm" method="POST">
                @csrf @method('PUT')
                <div class="modal-content">
                    <h5 class="modal-title bg-warning p-2 text-white">Edit Teacher</h5>
                    <div class="modal-body">
                        <input class="form-control mb-2" id="e_name" name="teacher_name">
                        <input class="form-control mb-2" id="e_email" name="email">
                        <input class="form-control mb-2" id="e_phone" name="phone">
                        <input class="form-control mb-2" id="e_subject" name="subject">
                    </div>
                    <button class="btn btn-primary m-2">Update</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // Search
        $('#searchTeacher').keyup(function(){
            let v = $(this).val().toLowerCase();
            $("#teacherTable tbody tr").filter(function(){
                $(this).toggle($(this).text().toLowerCase().indexOf(v) > -1)
            });
        });

        // View
        $('.viewBtn').click(function(){
            $('#v_name').text($(this).data('name'));
            $('#v_email').text($(this).data('email'));
            $('#v_phone').text($(this).data('phone'));
            $('#v_subject').text($(this).data('subject'));
            $('#viewModal').modal('show');
        });

        // Edit
        $('.editBtn').click(function(){
            let id = $(this).data('id');
            $('#e_name').val($(this).data('name'));
            $('#e_email').val($(this).data('email'));
            $('#e_phone').val($(this).data('phone'));
            $('#e_subject').val($(this).data('subject'));

            $('#editForm').attr('action', '/teacher/' + id);
            $('#editModal').modal('show');
        });

        // Delete
        $('.deleteBtn').click(function(e){
            e.preventDefault();
            let form = $(this).closest('form');

            Swal.fire({
                title: 'Are you sure?',
                text: "Teacher will be deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Delete'
            }).then((res)=>{
                if(res.isConfirmed) form.submit();
            });
        });
    </script>
@endpush

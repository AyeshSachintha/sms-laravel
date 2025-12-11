@extends('app')

@section('content')

    @push('scripts')
        <script>
            $('#searchStudent').keyup(function(){
                let value = $(this).val().toLowerCase();
                $("#studentTable tbody tr").filter(function(){
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        </script>
    @endpush


    <div class="card shadow-sm mt-4">
        <div class="card-header d-flex justify-content-between align-items-center bg-white">
            <h4 class="fw-bold mb-0">Student List</h4>

            <a href="{{ route('student.create') }}" class="btn btn-primary btn-sm">
                + Add Student
            </a>
        </div>

        <div class="card-body">

            @if(session('success'))
                <script>
                    Swal.fire({
                        icon: 'success',
                        title: "{{ session('success') }}",
                        showConfirmButton: false,
                        timer: 1500
                    });
                </script>
            @endif

                <input type="text" id="searchStudent" placeholder="Search..." class="form-control w-25 mb-3">


                <table class="table table-bordered text-center align-middle" id="studentTable">
                <thead class="table-dark">
                <tr>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Phone</th>
                    <th>DOB</th>
                    <th width="200">Actions</th>
                </tr>
                </thead>

                <tbody>
                @foreach($students as $stu)
                    <tr>
                        <td>{{ $stu->student_id }}</td>
                        <td>{{ $stu->student_name }}</td>
                        <td>{{ $stu->gender }}</td>
                        <td>{{ $stu->phone }}</td>
                        <td>{{ $stu->dob }}</td>

                        <td>
                            <!-- View -->
                            <button class="btn btn-info btn-sm viewBtn"
                                    data-name="{{ $stu->student_name }}"
                                    data-gender="{{ $stu->gender }}"
                                    data-dob="{{ $stu->dob }}"
                                    data-phone="{{ $stu->phone }}">
                                View
                            </button>

                            <!-- Edit -->
                            <button class="btn btn-warning btn-sm editBtn"
                                    data-id="{{ $stu->student_id }}"
                                    data-name="{{ $stu->student_name }}"
                                    data-gender="{{ $stu->gender }}"
                                    data-dob="{{ $stu->dob }}"
                                    data-phone="{{ $stu->phone }}">
                                Edit
                            </button>

                            <!-- Delete -->
                            <form action="{{ route('student.destroy', $stu->student_id) }}"
                                  method="POST" class="d-inline deleteForm">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm deleteBtn">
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


    <!-- View Modal -->
    <div class="modal fade" id="viewModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h5 class="modal-title text-white">Student Details</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Name:</strong> <span id="v_name"></span></p>
                    <p><strong>Gender:</strong> <span id="v_gender"></span></p>
                    <p><strong>DOB:</strong> <span id="v_dob"></span></p>
                    <p><strong>Phone:</strong> <span id="v_phone"></span></p>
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
                    <div class="modal-header bg-warning">
                        <h5 class="modal-title text-white">Edit Student</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">

                        <label>Name</label>
                        <input type="text" class="form-control mb-2" name="student_name" id="e_name">

                        <label>Gender</label>
                        <select class="form-control mb-2" name="gender" id="e_gender">
                            <option>Male</option>
                            <option>Female</option>
                        </select>

                        <label>Date of Birth</label>
                        <input type="date" class="form-control mb-2" name="dob" id="e_dob">

                        <label>Phone</label>
                        <input type="text" class="form-control mb-2" name="phone" id="e_phone">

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
        // View
        $('.viewBtn').click(function () {
            $('#v_name').text($(this).data('name'));
            $('#v_gender').text($(this).data('gender'));
            $('#v_dob').text($(this).data('dob'));
            $('#v_phone').text($(this).data('phone'));

            $('#viewModal').modal('show');
        });

        // Edit
        $('.editBtn').click(function () {
            let id = $(this).data('id');

            $('#e_name').val($(this).data('name'));
            $('#e_gender').val($(this).data('gender'));
            $('#e_dob').val($(this).data('dob'));
            $('#e_phone').val($(this).data('phone'));

            $('#editForm').attr('action', '/student/' + id);
            $('#editModal').modal('show');
        });

        // Delete Confirm
        $('.deleteBtn').click(function (e) {
            e.preventDefault();
            let form = $(this).closest('form');

            Swal.fire({
                title: 'Are you sure?',
                text: "Student will be deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes Delete'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });

        });
    </script>
@endpush

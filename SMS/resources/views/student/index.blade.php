@extends('app')

@php
    $page_title = "Student List";
@endphp

@section('content')

    @push('scripts')
        <script>
            // Search filter
            $('#searchStudent').keyup(function(){
                let value = $(this).val().toLowerCase();
                $("#studentTable tbody tr").filter(function(){
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        </script>
    @endpush

    <div class="card-header bg-white">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

            <div class="d-flex align-items-center gap-3">
                <h4 class="fw-bold mb-0">Student List</h4>

                <input type="text"
                       id="searchStudent"
                       class="form-control"
                       placeholder="Search..."
                       style="width:220px;">
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('student.create') }}"
                   class="btn btn-primary btn-sm">
                    + Add Student
                </a>

               {{-- <a href="{{ route('student.export') }}"
                   class="btn btn-success btn-sm">
                    Export Excel
                </a>--}}


                <a href="#" id="exportExcel" class="btn btn-success btn-sm">
                    Export Excel
                </a>

                <a href="#" id="exportPdf" class="btn btn-danger btn-sm">
                    Export PDF
                </a>

                <input type="hidden" id="exportSearch">


            </div>

            <form action="{{ route('student.import') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="d-flex gap-2">
                @csrf
                <input type="file"
                       name="file"
                       class="form-control form-control-sm"
                       style="width:180px;"
                       required>

                <button class="btn btn-info btn-sm">
                    Import Excel
                </button>
            </form>

        </div>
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

        <table class="table table-bordered text-center align-middle" id="studentTable">
            <thead class="table-dark">
            <tr>
                <th>Student ID</th>
                <th>Name</th>
                <th>Gender</th>
                <th>Phone</th>
                <th>DOB</th>
                <th>Address</th>
                <th>Grade</th>
                <th>Course</th>
                <th>Profile</th>
                <th>NIC Front</th>
                <th>NIC Back</th>
                <th width="240">Actions</th>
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

                    <td>{{ $stu->address ?? '-' }}</td>
                    <td>{{ $stu->grade->grade_name ?? '-' }}</td>
                    <td>{{ $stu->course->course_name ?? '-' }}</td>

                    <td>
                        @if($stu->profile_photo)
                            <img src="{{ asset('storage/' . $stu->profile_photo) }}"
                                 width="50"
                                 height="50"
                                 style="object-fit:cover;border-radius:50%;">
                        @else
                            <span class="text-muted">No Image</span>
                        @endif
                    </td>

                    <td>
                        @if($stu->nic_front)
                            <img src="{{ asset('storage/' . $stu->nic_front) }}"
                                 width="50"
                                 height="50"
                                 style="object-fit:cover;border-radius:4px;">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>

                    <td>
                        @if($stu->nic_back)
                            <img src="{{ asset('storage/' . $stu->nic_back) }}"
                                 width="50"
                                 height="50"
                                 style="object-fit:cover;border-radius:4px;">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>

                    <td>
                        <button class="btn btn-info btn-sm viewPopup"
                                type="button"
                                data-id="{{ $stu->student_id }}"
                                data-name="{{ $stu->student_name }}"
                                data-gender="{{ $stu->gender }}"
                                data-dob="{{ $stu->dob }}"
                                data-phone="{{ $stu->phone }}"
                                data-address="{{ $stu->address }}"
                                data-grade="{{ $stu->grade->grade_name ?? '' }}"
                                data-course="{{ $stu->course->course_name ?? '' }}"
                                data-profile="{{ $stu->profile_photo }}"
                                data-nicfront="{{ $stu->nic_front }}"
                                data-nicback="{{ $stu->nic_back }}">
                            View
                        </button>

                        <button class="btn btn-warning btn-sm editPopup"
                                type="button"
                                data-id="{{ $stu->student_id }}"
                                data-name="{{ $stu->student_name }}"
                                data-gender="{{ $stu->gender }}"
                                data-dob="{{ $stu->dob }}"
                                data-phone="{{ $stu->phone }}"
                                data-address="{{ $stu->address }}"
                                data-grade_id="{{ $stu->grade_id }}"
                                data-course_id="{{ $stu->course_id }}"
                                data-profile="{{ $stu->profile_photo }}"
                                data-nicfront="{{ $stu->nic_front }}"
                                data-nicback="{{ $stu->nic_back }}">
                            Edit
                        </button>

                        <form action="{{ route('student.destroy', $stu->student_id) }}"
                              method="POST"
                              class="d-inline deleteForm">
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

    {{-- ================= VIEW MODAL ================= --}}
    <div class="modal fade" id="viewModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Student Details</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body row">
                    <div class="col-md-6">
                        <p><strong>Name:</strong> <span id="vw_name"></span></p>
                        <p><strong>Gender:</strong> <span id="vw_gender"></span></p>
                        <p><strong>DOB:</strong> <span id="vw_dob"></span></p>
                        <p><strong>Phone:</strong> <span id="vw_phone"></span></p>
                        <p><strong>Address:</strong> <span id="vw_address"></span></p>
                        <p><strong>Grade:</strong> <span id="vw_grade"></span></p>
                        <p><strong>Course:</strong> <span id="vw_course"></span></p>
                    </div>

                    <div class="col-md-6 text-center">
                        <label class="fw-bold">Profile Photo</label><br>
                        <img id="vw_profile" width="150" height="150" class="rounded mb-3">

                        <label class="fw-bold d-block">NIC Front</label>
                        <img id="vw_nicfront" width="200" class="rounded mb-3">

                        <label class="fw-bold d-block">NIC Back</label>
                        <img id="vw_nicback" width="200" class="rounded mb-3">
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= EDIT MODAL ================= --}}
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form method="POST" id="editForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-content">
                    <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title">Edit Student</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body row">
                        <div class="col-md-6">
                            <label>Name</label>
                            <input type="text" id="ed_name" name="student_name" class="form-control mb-2">

                            <label>Gender</label>
                            <select id="ed_gender" name="gender" class="form-control mb-2">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>

                            <label>DOB</label>
                            <input type="date" id="ed_dob" name="dob" class="form-control mb-2">

                            <label>Phone</label>
                            <input type="text" id="ed_phone" name="phone" class="form-control mb-2">

                            <label>Address</label>
                            <textarea id="ed_address" name="address" class="form-control mb-2"></textarea>

                            <label>Grade</label>
                            <select id="ed_grade" name="grade_id" class="form-control mb-2">
                                <option value="">-- Select Grade --</option>
                                @foreach(\App\Models\Grade::all() as $g)
                                    <option value="{{ $g->grade_id }}">{{ $g->grade_name }}</option>
                                @endforeach
                            </select>

                            <label>Course</label>
                            <select id="ed_course" name="course_id" class="form-control mb-2">
                                <option value="">-- Select Course --</option>
                                @foreach(\App\Models\Course::all() as $c)
                                    <option value="{{ $c->course_id }}">{{ $c->course_name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 text-center">
                            <label class="fw-bold">Profile Photo</label><br>
                            <img id="ed_profile" width="120" height="120" class="rounded mb-2"><br>
                            <input type="file" name="profile_photo" class="form-control mb-3">

                            <label class="fw-bold">NIC Front</label><br>
                            <img id="ed_nicfront" width="180" class="rounded mb-2"><br>
                            <input type="file" name="nic_front" class="form-control mb-3">

                            <label class="fw-bold">NIC Back</label><br>
                            <img id="ed_nicback" width="180" class="rounded mb-2"><br>
                            <input type="file" name="nic_back" class="form-control mb-3">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-success">Save Changes</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // VIEW popup
        $(document).on('click', '.viewPopup', function () {
            let $btn = $(this);
            $('#vw_name').text($btn.data('name'));
            $('#vw_gender').text($btn.data('gender'));
            $('#vw_dob').text($btn.data('dob'));
            $('#vw_phone').text($btn.data('phone'));
            $('#vw_address').text($btn.data('address'));
            $('#vw_grade').text($btn.data('grade'));
            $('#vw_course').text($btn.data('course'));

            $('#vw_profile').attr('src', '/storage/' + $btn.data('profile'));
            $('#vw_nicfront').attr('src', '/storage/' + $btn.data('nicfront'));
            $('#vw_nicback').attr('src', '/storage/' + $btn.data('nicback'));

            $('#viewModal').modal('show');
        });

        // EDIT popup
        $(document).on('click', '.editPopup', function () {
            let $btn = $(this);
            let id = $btn.data('id');

            $('#editForm').attr('action', '/student/' + id);
            $('#ed_name').val($btn.data('name'));
            $('#ed_gender').val($btn.data('gender'));
            $('#ed_dob').val($btn.data('dob'));
            $('#ed_phone').val($btn.data('phone'));
            $('#ed_address').val($btn.data('address'));
            $('#ed_grade').val($btn.data('grade_id'));
            $('#ed_course').val($btn.data('course_id'));

            $('#ed_profile').attr('src', '/storage/' + $btn.data('profile'));
            $('#ed_nicfront').attr('src', '/storage/' + $btn.data('nicfront'));
            $('#ed_nicback').attr('src', '/storage/' + $btn.data('nicback'));

            $('#editModal').modal('show');
        });

        // DELETE confirm
        $(document).on('click', '.deleteBtn', function (e) {
            e.preventDefault();
            let form = $(this).closest('form');

            Swal.fire({
                title: 'Are you sure?',
                text: "Student will be deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    </script>

    <script>
        // SEARCH (table filter + store value)
        $('#searchStudent').on('keyup', function () {
            let value = $(this).val();   // ❌ no toLowerCase
            $('#exportSearch').val(value);

            $("#studentTable tbody tr").filter(function(){
                $(this).toggle(
                    $(this).text().toLowerCase().indexOf(value.toLowerCase()) > -1
                );
            });
        });

        // EXCEL EXPORT
        $('#exportExcel').click(function (e) {
            e.preventDefault();
            let search = $('#exportSearch').val();
            window.location.href =
                "{{ route('student.export') }}?search=" + encodeURIComponent(search);
        });

        // PDF EXPORT
        $('#exportPdf').click(function (e) {
            e.preventDefault();
            let search = $('#exportSearch').val();
            window.location.href =
                "{{ route('student.export.pdf') }}?search=" + encodeURIComponent(search);
        });
    </script>

@endpush

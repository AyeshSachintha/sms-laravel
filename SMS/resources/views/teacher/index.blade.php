@extends('app')
@php
    $page_title = "Teacher List";
@endphp
@section('content')

    <div class="card-header d-flex justify-content-between align-items-center bg-white">
        <h4 class="fw-bold mb-0">Teacher List</h4>

        <div class="d-flex gap-2">
            <input type="text"
                   id="searchTeacher"
                   class="form-control form-control-sm"
                   placeholder="Search teacher...">

            <a href="javascript:void(0)"
               id="exportExcel"
               class="btn btn-success btn-sm">
                Export
            </a>



            <a href="#" id="exportPdf" class="btn btn-danger btn-sm">Export PDF</a>

            <input type="hidden" id="exportSearch">

            <form action="{{ route('teacher.import') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="d-flex gap-1">
                @csrf
                <input type="file" name="file"
                       class="form-control form-control-sm" required>
                <button class="btn btn-primary btn-sm">Import</button>
            </form>

            <a href="{{ route('teacher.create') }}"
               class="btn btn-primary btn-sm">
                + Add Teacher
            </a>
        </div>
    </div>


    <div class="card-body">

            {{-- SUCCESS ALERT --}}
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

            {{-- SEARCH --}}
            {{--<input type="text" id="searchTeacher" class="form-control w-25 mb-3" placeholder="Search...">--}}

            {{-- TABLE --}}
            <table class="table table-bordered text-center align-middle" id="teacherTable">
                <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Phone</th>
                    <th>DOB</th>
                    <th>Address</th>
                    <th>Subjects</th>
                    <th>Grades</th>
                    <th>Profile</th>
                    <th>NIC Front</th>
                    <th>NIC Back</th>
                    <th width="240">Actions</th>
                </tr>
                </thead>

                <tbody>
                @foreach($teachers as $t)
                    <tr>
                        <td>{{ $t->teacher_id }}</td>
                        <td>{{ $t->teacher_name }}</td>
                        <td>{{ $t->gender }}</td>
                        <td>{{ $t->phone }}</td>
                        <td>{{ $t->dob }}</td>
                        <td>{{ $t->address }}</td>

                        {{-- SUBJECTS --}}
                        <td>
                            @forelse($t->subjects as $s)
                                <span class="badge bg-info">{{ $s->subject_name }}</span>
                            @empty
                                -
                            @endforelse
                        </td>

                        {{-- GRADES --}}
                        <td>
                            @forelse($t->grades as $g)
                                <span class="badge bg-success">{{ $g->grade_name }}</span>
                            @empty
                                -
                            @endforelse
                        </td>

                        {{-- PROFILE --}}
                        <td>
                            @if($t->profile_photo)
                                <img src="{{ asset('storage/'.$t->profile_photo) }}"
                                     width="45" height="45"
                                     style="border-radius:50%;object-fit:cover">
                            @else
                                No Image
                            @endif
                        </td>

                        {{-- NIC FRONT --}}
                        <td>
                            @if($t->nic_front)
                                <img src="{{ asset('storage/'.$t->nic_front) }}" width="45">
                            @else
                                -
                            @endif
                        </td>

                        {{-- NIC BACK --}}
                        <td>
                            @if($t->nic_back)
                                <img src="{{ asset('storage/'.$t->nic_back) }}" width="45">
                            @else
                                -
                            @endif
                        </td>

                        {{-- ACTIONS --}}
                        <td>
                            {{-- VIEW --}}
                            <button class="btn btn-info btn-sm viewBtn"
                                    data-name="{{ $t->teacher_name }}"
                                    data-gender="{{ $t->gender }}"
                                    data-dob="{{ $t->dob }}"
                                    data-phone="{{ $t->phone }}"
                                    data-address="{{ $t->address }}"
                                    data-profile="{{ $t->profile_photo }}"
                                    data-nicfront="{{ $t->nic_front }}"
                                    data-nicback="{{ $t->nic_back }}"
                                    data-subjects="{{ $t->subjects->pluck('subject_name')->join(', ') }}"
                                    data-grades="{{ $t->grades->pluck('grade_name')->join(', ') }}">
                                View
                            </button>

                            {{-- EDIT --}}
                            <button class="btn btn-warning btn-sm editBtn"
                                    data-id="{{ $t->teacher_id }}"
                                    data-name="{{ $t->teacher_name }}"
                                    data-gender="{{ $t->gender }}"
                                    data-dob="{{ $t->dob }}"
                                    data-phone="{{ $t->phone }}"
                                    data-address="{{ $t->address }}"
                                    data-subjects='@json($t->subjects->pluck("subject_id"))'
                                    data-grades='@json($t->grades->pluck("grade_id"))'>
                                Edit
                            </button>

                            {{-- DELETE --}}
                            <form action="{{ route('teacher.destroy',$t->teacher_id) }}"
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
    </div>

    {{-- ================= VIEW MODAL ================= --}}
    <div class="modal fade" id="viewModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Teacher Details</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body row">
                    <div class="col-md-6">
                        <p><b>Name:</b> <span id="vw_name"></span></p>
                        <p><b>Gender:</b> <span id="vw_gender"></span></p>
                        <p><b>DOB:</b> <span id="vw_dob"></span></p>
                        <p><b>Phone:</b> <span id="vw_phone"></span></p>
                        <p><b>Address:</b> <span id="vw_address"></span></p>
                        <p><b>Subjects:</b> <span id="vw_subjects"></span></p>
                        <p><b>Grades:</b> <span id="vw_grades"></span></p>
                    </div>

                    <div class="col-md-6 text-center">
                        <label class="fw-bold">Profile Photo</label><br>
                        <img id="vw_profile" width="140" height="140"
                             class="rounded border mb-3"
                             style="object-fit:cover"><br>

                        <label class="fw-bold">NIC Front</label><br>
                        <img id="vw_nicfront" width="220"
                             class="rounded border mb-3"><br>

                        <label class="fw-bold">NIC Back</label><br>
                        <img id="vw_nicback" width="220"
                             class="rounded border">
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
                    <div class="modal-header bg-warning">
                        <h5>Edit Teacher</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body row">
                        <div class="col-md-6">
                            <label>Name</label>
                            <input name="teacher_name" id="ed_name" class="form-control mb-2">

                            <label>Gender</label>
                            <select name="gender" id="ed_gender" class="form-control mb-2">
                                <option>Male</option>
                                <option>Female</option>
                            </select>

                            <label>DOB</label>
                            <input type="date" name="dob" id="ed_dob" class="form-control mb-2">

                            <label>Phone</label>
                            <input name="phone" id="ed_phone" class="form-control mb-2">

                            <label>Address</label>
                            <textarea name="address" id="ed_address" class="form-control mb-2"></textarea>
                        </div>

                        <div class="col-md-6">
                            <label>Subjects</label>
                            <select multiple name="subjects[]" id="ed_subjects" class="form-control mb-2">
                                @foreach(\App\Models\Subject::all() as $s)
                                    <option value="{{ $s->subject_id }}">{{ $s->subject_name }}</option>
                                @endforeach
                            </select>

                            <label>Grades</label>
                            <select multiple name="grades[]" id="ed_grades" class="form-control mb-2">
                                @foreach(\App\Models\Grade::all() as $g)
                                    <option value="{{ $g->grade_id }}">{{ $g->grade_name }}</option>
                                @endforeach
                            </select>

                            <label>Profile Photo</label>
                            <input type="file" name="profile_photo" class="form-control mb-2">

                            <label>NIC Front</label>
                            <input type="file" name="nic_front" class="form-control mb-2">

                            <label>NIC Back</label>
                            <input type="file" name="nic_back" class="form-control">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-success">Save Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // SEARCH
        $('#searchTeacher').keyup(function(){
            let v = $(this).val().toLowerCase();
            $('#teacherTable tbody tr').filter(function(){
                $(this).toggle($(this).text().toLowerCase().indexOf(v) > -1);
            });
        });

        // VIEW
        $(document).on('click','.viewBtn',function(){
            let b = $(this);

            $('#vw_name').text(b.data('name'));
            $('#vw_gender').text(b.data('gender'));
            $('#vw_dob').text(b.data('dob'));
            $('#vw_phone').text(b.data('phone'));
            $('#vw_address').text(b.data('address'));
            $('#vw_subjects').text(b.data('subjects') || '-');
            $('#vw_grades').text(b.data('grades') || '-');

            $('#vw_profile').attr('src', b.data('profile') ? '/storage/'+b.data('profile') : '');
            $('#vw_nicfront').attr('src', b.data('nicfront') ? '/storage/'+b.data('nicfront') : '');
            $('#vw_nicback').attr('src', b.data('nicback') ? '/storage/'+b.data('nicback') : '');

            $('#viewModal').modal('show');
        });

        // EDIT
        $(document).on('click','.editBtn',function(){
            let b = $(this);
            $('#editForm').attr('action','/teacher/'+b.data('id'));

            $('#ed_name').val(b.data('name'));
            $('#ed_gender').val(b.data('gender'));
            $('#ed_dob').val(b.data('dob'));
            $('#ed_phone').val(b.data('phone'));
            $('#ed_address').val(b.data('address'));

            $('#ed_subjects option').prop('selected',false);
            (b.data('subjects')||[]).forEach(v=>{
                $('#ed_subjects option[value="'+v+'"]').prop('selected',true);
            });

            $('#ed_grades option').prop('selected',false);
            (b.data('grades')||[]).forEach(v=>{
                $('#ed_grades option[value="'+v+'"]').prop('selected',true);
            });

            $('#editModal').modal('show');
        });

        // DELETE
        $(document).on('click','.deleteBtn',function(e){
            e.preventDefault();
            let f = $(this).closest('form');
            Swal.fire({
                title:'Are you sure?',
                text:'Teacher will be deleted!',
                icon:'warning',
                showCancelButton:true,
                confirmButtonText:'Yes delete'
            }).then(r=>{
                if(r.isConfirmed) f.submit();
            });
        });
    </script>

    <script>
        // keep search value
        $('#searchTeacher').on('keyup', function () {
            $('#exportSearch').val($(this).val());
        });

        // Excel export (FIXED)
        $('#exportExcel').on('click', function (e) {
            e.preventDefault(); // 🔴 IMPORTANT
            let s = $('#exportSearch').val();
            window.location.href =
                "{{ route('teacher.export') }}?search=" + encodeURIComponent(s);
        });

        // PDF export (FIXED)
        $('#exportPdf').on('click', function (e) {
            e.preventDefault(); // 🔴 IMPORTANT
            let s = $('#exportSearch').val();
            window.location.href =
                "{{ route('teacher.export.pdf') }}?search=" + encodeURIComponent(s);
        });
    </script>


@endpush

{{--@extends('app')

@section('content')
    <div class="card shadow-sm mt-4 w-75 mx-auto">
        <div class="card-header bg-white"><h4>Add Teacher</h4></div>

        <div class="card-body">
            <form action="{{ route('teacher.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <label>Name</label>
                <input type="text" name="teacher_name" class="form-control">

                <label>Gender</label>
                <select name="gender" class="form-control">
                    <option>Male</option>
                    <option>Female</option>
                </select>

                <label>DOB</label>
                <input type="date" name="dob" class="form-control">

                <label>Phone</label>
                <input type="text" name="phone" class="form-control">

                <label>Address</label>
                <textarea name="address" class="form-control"></textarea>

                <label>Profile Photo</label>
                <input type="file" name="profile_photo" class="form-control">

                <label>NIC Front</label>
                <input type="file" name="nic_front" class="form-control">

                <label>NIC Back</label>
                <input type="file" name="nic_back" class="form-control">

                <button class="btn btn-primary mt-2">Save</button>
            </form>
        </div>
    </div>
@endsection--}}
@extends('app')
@php
    $page_title = "Teacher ADD";
@endphp
@section('content')
    <div class="card shadow-sm mt-4 w-75 mx-auto">
        <div class="card-header bg-white"><h4>Add Teacher</h4></div>

        <div class="card-body">
            <form action="{{ route('teacher.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <label>Name</label>
                <input type="text" name="teacher_name" class="form-control">

                <label>Gender</label>
                <select name="gender" class="form-control">
                    <option>Male</option>
                    <option>Female</option>
                </select>

                <label>DOB</label>
                <input type="date" name="dob" class="form-control">

                <label>Phone</label>
                <input type="text" name="phone" class="form-control">

                <label>Address</label>
                <textarea name="address" class="form-control"></textarea>

                {{-- ================= ADDED ================= --}}
                <label>Subjects</label>
                <select name="subjects[]" class="form-control mb-2" multiple>
                    @foreach($subjects as $s)
                        <option value="{{ $s->subject_id }}">{{ $s->subject_name }}</option>
                    @endforeach
                </select>

                <label>Grades</label>
                <select name="grades[]" class="form-control mb-2" multiple>
                    @foreach($grades as $g)
                        <option value="{{ $g->grade_id }}">{{ $g->grade_name }}</option>
                    @endforeach
                </select>
                {{-- ======================================== --}}

                <label>Profile Photo</label>
                <input type="file" name="profile_photo" class="form-control">

                <label>NIC Front</label>
                <input type="file" name="nic_front" class="form-control">

                <label>NIC Back</label>
                <input type="file" name="nic_back" class="form-control">

                <button class="btn btn-primary mt-2">Save</button>
            </form>
        </div>
    </div>
@endsection

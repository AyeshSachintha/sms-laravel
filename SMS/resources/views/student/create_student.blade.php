@extends('app')

@php
    $page_title = "Student ADD";
@endphp

@section('content')
    <div class="card shadow-sm mt-4 w-75 mx-auto">
        <div class="card-header bg-white"><h4>Add New Student</h4></div>

        <div class="card-body">
            <form action="{{ route('student.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <label>Student Name</label>
                <input type="text" name="student_name" value="{{ old('student_name') }}" class="form-control">

                <label>Gender</label>
                <select name="gender" class="form-control">
                    <option value="Male" {{ old('gender')=='Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender')=='Female' ? 'selected' : '' }}>Female</option>
                </select>

                <label>DOB</label>
                <input type="date" name="dob" value="{{ old('dob') }}" class="form-control">

                <label>Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="form-control">

                {{-- ADDED: Address --}}
                <label>Address</label>
                <textarea name="address" class="form-control">{{ old('address') }}</textarea>

                {{-- ADDED: Grade dropdown --}}
                <label>Grade</label>
                <select name="grade_id" class="form-control">
                    <option value="">-- Select Grade --</option>
                    @foreach($grades as $g)
                        <option value="{{ $g->grade_id }}" @selected(old('grade_id') == $g->grade_id)>{{ $g->grade_name }}</option>
                    @endforeach
                </select>

                {{-- ADDED: Course dropdown --}}
                <label>Course</label>
                <select name="course_id" class="form-control">
                    <option value="">-- Select Course --</option>
                    @foreach($courses as $c)
                        <option value="{{ $c->course_id }}" @selected(old('course_id') == $c->course_id)>{{ $c->course_name }}</option>
                    @endforeach
                </select>

                <label>Profile Photo</label>
                <input type="file" name="profile_photo" class="form-control">

                <label>NIC Front</label>
                <input type="file" name="nic_front" class="form-control">

                <label>NIC Back</label>
                <input type="file" name="nic_back" class="form-control">

                <button type="submit" class="btn btn-primary mt-2">Save</button>
            </form>

        </div>
    </div>
@endsection

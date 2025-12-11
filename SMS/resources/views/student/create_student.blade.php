@extends('app')

@section('content')
    <div class="card shadow-sm mt-4 w-75 mx-auto">
        <div class="card-header bg-white"><h4>Add New Student</h4></div>

        <div class="card-body">
            <form action="{{ route('student.store') }}" method="POST">
                @csrf

                <label>Student Name</label>
                <input type="text" name="student_name" class="form-control mb-3" placeholder="Enter name">

                <label>Gender</label>
                <select name="gender" class="form-control mb-3">
                    <option value="">-- Select --</option>
                    <option>Male</option>
                    <option>Female</option>
                </select>

                <label>Date of Birth</label>
                <input type="date" name="dob" class="form-control mb-3">

                <label>Phone</label>
                <input type="text" name="phone" class="form-control mb-3" placeholder="Enter phone">

                <button class="btn btn-success">Save</button>
                <a href="{{ route('student.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
@endsection

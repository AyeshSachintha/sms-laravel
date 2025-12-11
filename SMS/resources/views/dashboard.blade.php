@extends('app')

@section('content')

    <div class="row mt-4">

        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5>Total Students</h5>
                    <h3>{{ $students }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>Total Teachers</h5>
                    <h3>{{ $teachers }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <h5>Total Classes</h5>
                    <h3>{{ $classes }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5>Total Subjects</h5>
                    <h3>{{ $subjects }}</h3>
                </div>
            </div>
        </div>

        <!-- ⭐ New: Total Grades -->
        <div class="col-md-3 mt-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5>Total Grades</h5>
                    <h3>{{ $grades }}</h3>
                </div>
            </div>
        </div>

        <!-- ⭐ New: Total Courses -->
        <div class="col-md-3 mt-3">
            <div class="card bg-secondary text-white">
                <div class="card-body">
                    <h5>Total Courses</h5>
                    <h3>{{ $courses }}</h3>
                </div>
            </div>
        </div>



    </div>

@endsection

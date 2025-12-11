
@extends('app')

@php $page_title = "Add New Subject"; @endphp

@section('content')

    <div class="card shadow-sm mt-4 w-75 mx-auto">
        <div class="card-header bg-white"><h4>Add New Subject</h4></div>

        <div class="card-body">
            <form action="{{ route('subject.store') }}" method="POST">
                @csrf

                <label>Subject ID</label>
                <input type="text" name="subject_id" class="form-control mb-3" placeholder="Enter Subject ID">

                <label>Subject Name</label>
                <input type="text" name="subject_name" class="form-control mb-3" placeholder="Enter Subject Name">


                {{--<label>Subject ID</label>
                <input type="number" name="subject_id" class="form-control mb-3">

                <label>Subject Name</label>
                <input type="text" name="subject_name" class="form-control mb-3">--}}

                <button class="btn btn-success">Save</button>
                <a href="{{ route('subject.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>

@endsection

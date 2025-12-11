
@extends('app')

@php $page_title = "Edit Subject"; @endphp

@section('content')

    <div class="card shadow-sm mt-4 w-75 mx-auto">
        <div class="card-header bg-white"><h4>Edit Subject</h4></div>

        <div class="card-body">
            <form action="{{ route('subject.update', $subject->subject_id) }}" method="POST">
                @csrf
                @method('PUT')

                <label>Subject ID</label>
                <input type="number" class="form-control mb-3" value="{{ $subject->subject_id }}" disabled>

                <label>Subject Name</label>
                <input type="text" name="subject_name" class="form-control mb-3"
                       value="{{ $subject->subject_name }}">

                <button class="btn btn-success">Update</button>
                <a href="{{ route('subject.index') }}" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>

@endsection

@extends('app')

@section('content')

    <div class="d-flex justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm p-4">
                <h4 class="mb-4 text-center fw-bold">Add New Class</h4>

                <form action="{{ route('class.store') }}" method="POST">
                    @csrf

                    {{-- Class ID --}}
                    <div class="mb-3">
                        <label class="form-label">Class ID</label>
                        <input type="text" class="form-control" name="id" placeholder="Enter class ID...">
                    </div>

                    {{-- Class Name --}}
                    <div class="mb-3">
                        <label class="form-label">Class Name</label>
                        <input type="text"
                               class="form-control"
                               name="class_name"
                               placeholder="Enter class name..."
                               required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-success px-4">Save</button>
                        <a href="{{ route('class.index') }}" class="btn btn-secondary px-4">Back</a>
                    </div>

                </form>
            </div>

        </div>
    </div>

@endsection

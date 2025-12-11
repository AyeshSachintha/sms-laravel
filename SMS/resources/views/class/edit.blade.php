@extends('app')

@section('content')

    <div class="card shadow-sm mt-4 p-3">
        <div class="card-header bg-white pb-2">
            <h4 class="fw-bold">Edit Class</h4>
        </div>

        <div class="card-body mt-3">

            <form action="{{ route('class.update', $class->class_id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- CLASS ID --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Class ID</label>
                    <input type="text"
                           class="form-control"
                           value="{{ $class->class_id }}"
                           readonly
                           style="background:#f5f5f5;">
                </div>

                {{-- CLASS NAME --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Class Name</label>
                    <input type="text"
                           name="class_name"
                           value="{{ $class->class_name }}"
                           class="form-control form-control-lg"
                           required>
                </div>

                <div class="mt-4">
                    <button class="btn btn-primary px-4">Update</button>
                    <a href="{{ route('class.index') }}" class="btn btn-secondary px-4">Back</a>
                </div>

            </form>

        </div>
    </div>

@endsection

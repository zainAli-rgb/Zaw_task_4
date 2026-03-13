@extends('layout.main')
@push('links')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/formPage.css') }}">
@endpush

@section('content')
    <div class="form-container">
        <h2 class="form-heading">Edit Employee</h2>
        <form action="{{ route('employee.update', $employeeData->id) }}" method="post">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" value="{{ $employeeData->name }}" name="name" id="name" class="form-control"
                    placeholder="Enter name">
                @error('name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>



            <div class="mb-3">
                <label for="companyName" class="form-label">Company Name</label>
                <input type="text" value="{{ $employeeData->companyName }}" name="companyName" id="companyName"
                    class="form-control" placeholder="Enter company name">
                @error('companyName')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" value="{{ $employeeData->email }}" name="email" id="email" class="form-control"
                    placeholder="Enter email">
                @error('email')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="tel" value="{{ $employeeData->phone }}" name="phone" id="phone" class="form-control"
                    placeholder="Enter phone number">
                @error('phone')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-custom">Submit</button>
            </div>
        </form>
    </div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush

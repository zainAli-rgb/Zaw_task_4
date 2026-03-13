<!-- resources/views/create-post.blade.php -->
@extends('layout.main')
@push('links')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
@endpush
@section('content')
    <div class="form-container">
        <h2 class="form-heading mt-4 mb-3">Employee Post</h2>
        <form action="{{ route('employee.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" value="{{ old('name') }}" name="name" id="name" class="form-control"
                    placeholder="Enter name">
                @error('name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="companyName" class="form-label">Company Name</label>
                <input type="text" value="{{ old('companyName') }}" name="companyName" id="companyName"
                    class="form-control" placeholder="Enter company name">
                @error('companyName')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" value="{{ old('email') }}" name="email" id="email" class="form-control"
                    placeholder="Enter email">
                @error('email')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number</label>
                <input type="tel" value="{{ old('phone') }}" name="phone" id="phone" class="form-control"
                    placeholder="Enter phone number">
                @error('phone')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush

@extends('layout.main')
@push('links')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/formPage.css') }}">
@endpush
@section('content')
    <div class="form-container">
        <h2 class="form-heading mb-3 mt-4">Company Post</h2>
        <form action="{{ route('company.store') }}" method="POST" enctype="multipart/form-data">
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
                <label for="email" class="form-label">Email Address</label>
                <input type="email" value="{{ old('email') }}" name="email" id="email" class="form-control"
                    placeholder="Enter email">
                @error('email')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-3">
                <label for="website" class="form-label">Website</label>
                <input type="text" value="{{ old('website') }}" name="website" id="website" class="form-control"
                    placeholder="Enter company website name">
                @error('website')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Company Logo</label>
                <input type="file" name="image" class="form-control">
                <small class="form-text text-muted">
                    Max : 2 Mbs with minimum size :100 * 100
                </small><br>
                @error('image')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>


            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush

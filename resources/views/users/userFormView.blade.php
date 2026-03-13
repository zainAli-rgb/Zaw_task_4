@extends('layout.main')
@push('links')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/userFormView.css') }}">
@endpush


@section('content')
    <div class="main">
        <div class="form-container">
            <h2 class="mt-5 mb-3"> User Registration</h2>
            <form action="{{ route('user.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" class="form-control" name="name"
                        placeholder="Enter your full name" required>
                </div>

                <div class="mb-3">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" class="form-control" name="email" placeholder="Enter your email"
                        required>
                </div>
                <div class="mb-3">
                    <label for="phoneNumber">Phone Number</label>
                    <input type="number" id="phoneNumber" name="phoneNumber" placeholder="Enter your Phone Number" required
                        class="form-control">
                </div>
                <div class="mb-3">
                    <label for="password">Password</label>
                    <input type="password" id="password" class="form-control" name="password"
                        placeholder="Enter your password" required>
                </div>
                <div>
                    <input type="hidden" value="active" name="status">
                </div>
                <div class="mb-3">
                    <label for="role">Select Role</label>
                    <select class="form-control" name="role" id="role">
                        <option value="">Chose Role</option>
                        <option value="admin">Admin</option>
                        <option value="user">User</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>

            </form>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endpush

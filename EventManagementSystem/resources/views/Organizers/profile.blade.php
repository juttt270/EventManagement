{{-- filepath: resources/views/Organizers/profile.blade.php --}}
@extends('Layout.organizers')

@section('content')
<div class="container-fluid siding my-5" id="close_side">
        @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
    <!-- Profile Information -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title text-center text-white p-2" style="background-color:#f82249; font-weight:600;">Profile Information</h5>
            <form action="{{ route('organizer.updateProfile') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="fullName" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="fullName" name="name" value="{{ $organizer->name }}" required>
                </div>
                @error('name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ $organizer->email }}" readonly>
                </div>
                @error('email')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
                <div class="mb-3">
                    <label for="enrollmentId" class="form-label">Enrollment ID</label>
                    <input type="text" class="form-control" id="enrollmentId" name="enrollment_id" value="{{ $organizer->enrollment_id }}" placeholder="Enter enrollment ID">
                </div>
                @error('enrollment_id')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
                <div class="mb-3">
                    <label for="department" class="form-label">Department</label>
                    <input type="text" class="form-control" id="department" name="department" value="{{ $organizer->department }}" placeholder="Enter department">
                </div>
                @error('department')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
                <button type="submit" class="btn btn-accent text-white p-2" style="background-color:#f82249;">Save Changes</button>
            </form>
        </div>
    </div>

    <!-- Change Password -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title text-center text-white p-2" style="background-color:#f82249; font-weight:600;">Change Password</h5>
            <form action="{{ route('organizer.changePassword') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="currentPassword" class="form-label">Current Password</label>
                    <input type="password" class="form-control" id="currentPassword" name="current_password" placeholder="Enter current password" required>
                </div>
                @error('current_password')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
                <div class="mb-3">
                    <label for="newPassword" class="form-label">New Password</label>
                    <input type="password" class="form-control" id="newPassword" name="new_password" placeholder="Enter new password" required>
                </div>
                @error('new_password')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
                <div class="mb-3">
                    <label for="confirmPassword" class="form-label">Confirm New Password</label>
                    <input type="password" class="form-control" id="confirmPassword" name="new_password_confirmation" placeholder="Confirm new password" required>
                </div>
                @error('new_password_confirmation')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
                <button type="submit" class="btn btn-accent text-white p-2" style="background-color:#f82249;">Update Password</button>
            </form>
        </div>
    </div>
</div>
@endsection
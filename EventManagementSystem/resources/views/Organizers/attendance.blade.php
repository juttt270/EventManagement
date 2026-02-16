@extends('Layout.organizers')

@section('content')
    <div class="container-fluid py-4 siding" id="close_side">
        <h2 class="mb-4 fw-bold" style="color:#f82249;">All Attendance Records</h2>
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3" style="color:#f82249;margin-left:280px;"
                role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow rounded-4 mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <form method="GET" class="d-flex align-items-center">
                    <input type="text" name="search" class="form-control me-2"
                        placeholder="Search by student or event..." value="{{ request('search') }}"
                        style="max-width:220px;">
                    <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i>
                        Search</button>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Student Name</th>
                                <th>Enrollment No</th>
                                <th>Event</th>
                                <th>Status</th>
                                <th>Marked At</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attendances as $attendance)
                                <tr>
                                    <td>{{ $attendance->student->name ?? 'N/A' }}</td>
                                    <td>{{ $attendance->student->enrollment_id ?? 'N/A' }}</td>
                                    <td>{{ $attendance->event->title ?? 'N/A' }}</td>
                                    <td>
                                        @if ($attendance->attended)
                                            <span class="badge bg-success">Present</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Unmarked</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($attendance->marked_at)
                                            {{ \Carbon\Carbon::parse($attendance->marked_at)->format('d-m-Y h:i A') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('organizer.attendance.update', $attendance->id) }}"
                                            method="POST" class="d-flex align-items-center">
                                            @csrf
                                            <select name="attended" class="form-select form-select-sm me-2"
                                                style="min-width:90px;">
                                                <option value="no" {{ !$attendance->attended ? 'selected' : '' }}>No
                                                </option>
                                                <option value="yes" {{ $attendance->attended ? 'selected' : '' }}>Yes
                                                </option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-success">Mark</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No attendance records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white">
                <nav>
                    {{ $attendances->links('pagination::bootstrap-4') }}
                </nav>
            </div>
        </div>
    </div>
    <style>
        .card {
            border-radius: 1.5rem;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }
    </style>
@endsection

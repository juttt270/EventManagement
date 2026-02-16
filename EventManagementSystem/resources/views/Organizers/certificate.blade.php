@extends('Layout.organizers')

@section('content')
<div class="container-fluid siding py-4">
    <h2 class="mb-4 fw-bold" style="color:#f82249;padding-left: 170px;">Certificates Management</h2>
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-3" style="margin-left: 170px;" role="alert">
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

    <div class=" shadow rounded-4 mb-4 p-2">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <form method="GET" class="d-flex align-items-center">
                <input type="text" name="search" class="form-control me-2" placeholder="Search by student or event..." value="{{ request('search') }}" style="max-width:220px;">
                <button type="submit" class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i> Search</button>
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
                            <th>Certificate Status</th>
                            <th>Action</th>
                            <th>View</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $attendance)
                            <tr>
                                <td>{{ $attendance->student->name ?? 'N/A' }}</td>
                                <td>{{ $attendance->student->enrollment_id ?? 'N/A' }}</td>
                                <td>{{ $attendance->event->title ?? 'N/A' }}</td>
                                <td>
                                    @if($attendance->certificate && $attendance->certificate->fee_paid == 'yes')
                                        <span class="badge bg-success">Uploaded</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Not Uploaded</span>
                                    @endif
                                </td>
                                <td>
                                    @if($attendance->certificate && $attendance->certificate->fee_paid == 'yes')
                                        <a href="{{ asset('storage/'.$attendance->certificate->certificate_url) }}" target="_blank" class="btn btn-outline-primary btn-sm me-1">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                    @else
                                        <!-- Certificate Upload Form -->
                                        <form action="{{ route('organizer.certificate.upload', $attendance->id) }}" method="POST" enctype="multipart/form-data" class="d-flex align-items-center">
                                            @csrf
                                            <input type="file" name="certificate_file" accept="application/pdf" class="form-control form-control-sm me-2" required>
                                            <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-upload"></i> Upload</button>
                                        </form>
                                    @endif
                                </td>
                                <td>
                                    @if($attendance->certificate && $attendance->certificate->certificateurl)
    <a href="{{ asset('storage/'.$attendance->certificate->certificateurl) }}" target="_blank" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-eye"></i> View
    </a>
@else
    <span class="text-muted">Not Available</span>
@endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No approved attendance found.</td>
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
.card { border-radius: 1.5rem; }
.table th, .table td { vertical-align: middle; }
</style>

{{-- ...existing code... --}}

<!-- Certificate Template Section -->
<div class="card shadow rounded-4 mb-4" style="max-width:700px; margin:auto;">
    <div class="card-header bg-white">
        <h5 class="mb-0" style="color:#f82249;">Create Certificate (Auto PDF)</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('organizer.certificate.generate') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="attendance_id" class="form-label">Select Student</label>
                <select name="attendance_id" id="attendance_id" class="form-select" required>
                    <option value="">Choose...</option>
                    @foreach($attendances as $attendance)
                        <option value="{{ $attendance->id }}">
                            {{ $attendance->student->name ?? 'N/A' }} ({{ $attendance->event->title ?? 'N/A' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="certificate_text" class="form-label">Certificate Text</label>
                <textarea name="certificate_text" id="certificate_text" class="form-control" rows="4" required>
This is to certify that [Student Name] has successfully participated in [Event Name] held on [Event Date].
                </textarea>
            </div>
            <button type="submit" class="btn btn-success px-4">Create & Upload Certificate</button>
        </form>
    </div>
</div>

<script>
    // Auto-fill student/event info on select
    document.addEventListener('DOMContentLoaded', function() {
        const select = document.getElementById('attendance_id');
        const nameInput = document.getElementById('student_name');
        const eventInput = document.getElementById('event_title');
        const attendanceData = @json($attendances->map(fn($a) => [
            'id' => $a->id,
            'name' => $a->student->name ?? '',
            'event' => $a->event->title ?? ''
        ]));

        select.addEventListener('change', function() {
            const selected = attendanceData.find(a => a.id == select.value);
            nameInput.value = selected ? selected.name : '';
            eventInput.value = selected ? selected.event : '';
        });
    });
</script>
{{-- ...existing code... --}}
@endsection
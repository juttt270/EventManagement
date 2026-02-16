{{-- filepath: resources/views/Organizers/participantlist.blade.php --}}
@extends('Layout.organizers')

@section('content')
<div class="container-fluid siding" id="close_side">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="part-title">Registered Participants</h1>
        <button class="btn btn-export btn-sm"><i class="bi bi-download"></i> Export</button>
    </div>
    <div class="search-bar input-group mb-3">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" class="form-control" id="participantSearch" placeholder="Search participants..." aria-label="Search participants">
        <button class="btn btn-outline-secondary" type="button">Search</button>
    </div>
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
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Enrollment ID</th>
                    <th>Department</th>
                    <th>Email</th>
                    <th>Event ID</th>
                    <th>Registration Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="participantTable">
                @forelse($participants as $participant)
                    <tr>
                        <td>{{ $participant->student_name }}</td>
                        <td>{{ $participant->enrollment_id }}</td>
                        <td>{{ $participant->department }}</td>
                        <td>{{ $participant->email }}</td>
                        <td>{{ $participant->event_id }}</td>
                        <td>{{ \Carbon\Carbon::parse($participant->created_at)->format('Y-m-d') }}</td>
                        <td>
                            <form action="{{ url('/organizer/participant/update-status/'.$participant->id) }}" method="POST" class="d-flex align-items-center">
                                @csrf
                                <select name="status" class="form-select form-select-sm me-2" style="width:110px;">
                                    <option value="pending" {{ $participant->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ $participant->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ $participant->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary">Update</button>
                            </form>
                        </td>
                        <td>
                            <form action="{{ url('/organizer/participant/delete/'.$participant->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i> Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">No participants found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('participantSearch').addEventListener('keyup', function() {
        let value = this.value.toLowerCase();
        let rows = document.querySelectorAll('#participantTable tr');
        rows.forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(value) ? '' : 'none';
        });
    });
</script>
@endsection
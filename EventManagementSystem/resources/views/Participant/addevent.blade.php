{{-- filepath: resources/views/Participant/addevent.blade.php --}}
@extends('Layout.participant')

@section('content')
<div class="container-fluid siding" id="close_side">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">My Registered Events</h1>
       <div>
            <input type="text" class="form-control d-inline-block" id="searchEvent" placeholder="Search events..." style="width:200px;">
        </div>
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
    <div class="card table-card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Organizer</th>
                        <th>Date</th>
                        <th>Participants</th>
                        <th>Status</th>
                        <th>Registered On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="eventBody">
                    @forelse($events as $event)
                        <tr>
                            <td>
                                <div>
                                    <strong>{{ $event->title }}</strong>
                                    <br><small class="text-muted">{{ Str::limit($event->description, 40) }}</small>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span>{{ $event->organizer->role ?? 'Admin' }}</span>
                                </div>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}</td>
                            <td>
                                <span class="badge bg-primary">{{ $event->seats_booked ?? 'N/A' }} / {{ $event->max_participants }}</span>
                            </td>
                            <td>
                                @if($event->status == 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @elseif($event->status == 'waitlist')
                                    <span class="badge bg-warning">Waitlisted</span>
                                @elseif($event->status == 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($event->status) }}</span>
                                @endif
                            </td>
                            <td>{{ \Carbon\Carbon::parse($event->created_at)->format('d M, Y') }}</td>
                            <td>
                                @php
                                    $eventDate = \Carbon\Carbon::parse($event->date);
                                    $today = \Carbon\Carbon::today();
                                @endphp
                                @if($eventDate->gt($today))
                                    <form action="{{ url('/participant/cancel-registration/'.$event->created_at) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to cancel this registration?')">
                                            <i class="fas fa-times"></i> Cancel
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-sm btn-outline-secondary" disabled>
                                        <i class="fas fa-ban"></i> Cancel Disabled
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No registered events found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<!-- AJAX Search Script -->
<script>
document.getElementById('searchEvent').addEventListener('keyup', function() {
    let query = this.value.toLowerCase();
    let rows = document.querySelectorAll('#eventBody tr');
    rows.forEach(function(row) {
        let eventName = row.querySelector('td strong')?.textContent.toLowerCase() || '';
        let desc = row.querySelector('td small')?.textContent.toLowerCase() || '';
        if(eventName.includes(query) || desc.includes(query)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>
@endsection
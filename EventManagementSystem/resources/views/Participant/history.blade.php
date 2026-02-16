{{-- filepath: resources/views/Participant/history.blade.php --}}
@extends('Layout.participant')

@section('content')
<div class="container-fluid siding" id="close_side">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Past Events History</h1>
        <div>
            <input type="text" class="form-control d-inline-block" id="searchEvent" placeholder="Search past events..." style="width:200px;">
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
                        <th>OrganizerID</th>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Registered On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="eventBody">
                    @forelse($events as $event)
                        <tr>
                            <td>
                                <strong>{{ $event->title }}</strong>
                                <br><small class="text-muted">{{ Str::limit($event->description, 40) }}</small>
                            </td>
                            <td>
                                <span>{{ $event->organizer_id ??'Admin' }}</span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}</td>
                            <td><span class="badge bg-primary">{{ $event->category }}</span></td>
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
                                <!-- Event Detail Button (modal) -->
                                <button type="button" class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#eventDetailModal{{ $event->id }}">
                                    <i class="fas fa-eye"></i> Details
                                </button>
                                <!-- Delete Button -->
                                <form action="{{ url('/participant/delete-history/'.$event->created_at) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this event history?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Event Detail Modal -->
                        <div class="modal fade" id="eventDetailModal{{ $event->id }}" tabindex="-1" aria-labelledby="eventDetailModalLabel{{ $event->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="eventDetailModalLabel{{ $event->id }}">{{ $event->title }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        @if($event->banner_image)
                                            <img src="{{ asset('storage/'.$event->banner_image) }}" class="img-fluid mb-3" style="max-height:200px;object-fit:cover;">
                                        @endif
                                        <p><strong>Description:</strong> {{ $event->description }}</p>
                                        <p><strong>Category:</strong> {{ $event->category }}</p>
                                        <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}</p>
                                        <p><strong>Time:</strong> {{ \Carbon\Carbon::parse($event->time)->format('h:i A') }}</p>
                                        <p><strong>Venue:</strong> {{ $event->venue }}</p>
                                        <p><strong>Max Participants:</strong> {{ $event->max_participants }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End Event Detail Modal -->
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No past events found.</td>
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
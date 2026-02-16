{{-- filepath: resources/views/Participant/upcomming.blade.php --}}
@extends('Layout.participant')

@section('content')
<div class="container-fluid siding" id="close_side">

    <!-- Success/Error Message (centered, responsive) -->
    <div class="row justify-content-center">
        <div class="col-md-6 col-12">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0" style="color:#f82249;">Upcoming Events</h1>
        <div>
            <input type="text" class="form-control d-inline-block" id="searchEvent" placeholder="Search events..." style="width:200px;">
        </div>
    </div>

    <div class="card table-card">
        <div class="table-responsive">
            <table class="table align-middle" id="eventsTable">
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Organizer</th>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="eventBody">
                    @forelse($events as $event)
                        @php
                            $alreadyRegistered = $event->registrations->where('studentid', session('LoggedUser'))->count() > 0;
                        @endphp
                        <tr>
                            <td>
                                <div>
                                    <strong>{{ $event->title }}</strong>
                                    <br><small class="text-muted">{{ Str::limit($event->description, 40) }}</small>
                                </div>
                            </td>
                            <td>
                                <span>{{ $event->organizer->role ?? 'Admin' }}</span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}</td>
                            <td><span class="badge bg-primary">{{ $event->category }}</span></td>
                            <td><span class="badge bg-success">Upcoming</span></td>
                            <td>
                                @if($alreadyRegistered)
                                    <button type="button" class="btn btn-sm btn-outline-secondary me-1" disabled>
                                        <i class="fas fa-check"></i> Registered
                                    </button>
                                @else
                                    <form action="{{ url('/event/register/'.$event->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <input type="hidden" name="studentid" value="{{session('LoggedUser')}}">
                                        <button type="submit" class="btn btn-sm btn-success me-1">Register</button>
                                    </form>
                                @endif
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#eventDetailModal{{ $event->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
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
                            <td colspan="6" class="text-center text-muted">No upcoming events found.</td>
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
{{-- filepath: resources/views/Organizers/manageevent.blade.php --}}
@extends('Layout.organizers')

@section('content')

<div class="container-fluid siding" id="close_side">
    <h1 class="text-center event-title">Manage Events</h1>
    <div class="search-bar input-group mb-3">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" class="form-control" placeholder="Search events..." aria-label="Search events" id="eventSearch">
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
                    <th scope="col">Banner</th>
                    <th scope="col">Event Title</th>
                    <th scope="col">Category</th>
                    <th scope="col">Date</th>
                    <th scope="col">Time</th>
                    <th scope="col">Venue</th>
                    <th scope="col">Max Participants</th>
                    <th scope="col">Status</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody id="eventTable">
                @forelse($events as $event)
                    <tr>
                        <td>
                            @if($event->banner_image)
                                <img src="{{ asset('storage/'.$event->banner_image) }}" alt="Banner" style="width:60px; height:40px; object-fit:cover; border-radius:6px;">
                            @else
                                <span class="text-muted">No Image</span>
                            @endif
                        </td>
                        <td>{{ $event->title }}</td>
                        <td>{{ $event->category }}</td>
                        <td>{{ $event->date }}</td>
                        <td>{{ \Carbon\Carbon::parse($event->time)->format('h:i A') }}</td>
                        <td>{{ $event->venue }}</td>
                        <td>{{ $event->max_participants }}</td>
                        <td>
                            @if($event->status == 'approved')
                                <span class="badge bg-success">Approved</span>
                            @elseif($event->status == 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif($event->status == 'rejected')
                                <span class="badge bg-danger">Rejected</span>
                            @else
                                <span class="badge bg-secondary">{{ ucfirst($event->status) }}</span>
                            @endif
                        </td>
                        <td>
                            <!-- Edit Button triggers modal -->
                            <button type="button" class="btn btn-outline-primary btn-sm me-1" data-bs-toggle="modal" data-bs-target="#editEventModal{{ $event->id }}" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <!-- Delete Form -->
                            <form action="{{ url('/event/delete/'.$event->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm me-1" title="Delete" onclick="return confirm('Are you sure you want to delete this event?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            <!-- View Button -->
                            <a href="/events" class="btn btn-outline-info btn-sm ms-1" title="View">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editEventModal{{ $event->id }}" tabindex="-1" aria-labelledby="editEventModalLabel{{ $event->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <form action="{{ url('/event/update/'.$event->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editEventModalLabel{{ $event->id }}">Edit Event</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label for="eventTitle{{ $event->id }}" class="form-label">Event Title</label>
                                                <input type="text" class="form-control" id="eventTitle{{ $event->id }}" name="title" value="{{ old('title', $event->title) }}" required>
                                            </div>
                                            <div class="col-12">
                                                <label for="description{{ $event->id }}" class="form-label">Description</label>
                                                <textarea class="form-control" id="description{{ $event->id }}" name="description" rows="3" required>{{ old('description', $event->description) }}</textarea>
                                            </div>
                                            <div class="col-12">
                                                <label for="category{{ $event->id }}" class="form-label">Category</label>
                                                <select class="form-select" id="category{{ $event->id }}" name="category" required>
                                                    <option value="Cultural" {{ $event->category == 'Cultural' ? 'selected' : '' }}>Cultural</option>
                                                    <option value="Technical" {{ $event->category == 'Technical' ? 'selected' : '' }}>Technical</option>
                                                    <option value="Sports" {{ $event->category == 'Sports' ? 'selected' : '' }}>Sports</option>
                                                    <option value="Workshop" {{ $event->category == 'Workshop' ? 'selected' : '' }}>Workshop</option>
                                                    <option value="Other" {{ $event->category == 'Other' ? 'selected' : '' }}>Other</option>
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <label for="venue{{ $event->id }}" class="form-label">Venue</label>
                                                <input type="text" class="form-control" id="venue{{ $event->id }}" name="venue" value="{{ old('venue', $event->venue) }}" required>
                                            </div>
                                            <div class="col-6">
                                                <label for="date{{ $event->id }}" class="form-label">Date</label>
                                                <input type="date" class="form-control" id="date{{ $event->id }}" name="date" value="{{ old('date', $event->date) }}" required>
                                            </div>
                                            <div class="col-6">
                                                <label for="time{{ $event->id }}" class="form-label">Time</label>
                                                <input type="time" class="form-control" id="time{{ $event->id }}" name="time" value="{{ old('time', $event->time) }}" required>
                                            </div>
                                            <div class="col-12">
                                                <label for="maxParticipants{{ $event->id }}" class="form-label">Maximum Participants</label>
                                                <input type="number" class="form-control" id="maxParticipants{{ $event->id }}" name="max_participants" value="{{ old('max_participants', $event->max_participants) }}" min="1" required>
                                            </div>
                                            <div class="col-12">
                                                <label for="bannerImage{{ $event->id }}" class="form-label">Banner Image</label>
                                                <input type="file" class="form-control" id="bannerImage{{ $event->id }}" name="banner_image" accept="image/*">
                                                @if($event->banner_image)
                                                    <img src="{{ asset('storage/'.$event->banner_image) }}" alt="Banner" style="width:80px; margin-top:8px;">
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-primary" style="background-color:#f82249; border-color:#f82249;">Update Event</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- End Edit Modal -->
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">No events found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{-- Pagination (if using) --}}
    @if(method_exists($events, 'links'))
        <div class="d-flex justify-content-center mt-4">
            {{ $events->links() }}
        </div>
    @endif
</div>

{{-- Optional: Simple JS for client-side search --}}
<script>
    document.getElementById('eventSearch').addEventListener('keyup', function() {
        let value = this.value.toLowerCase();
        let rows = document.querySelectorAll('#eventTable tr');
        rows.forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(value) ? '' : 'none';
        });
    });
</script>
@endsection
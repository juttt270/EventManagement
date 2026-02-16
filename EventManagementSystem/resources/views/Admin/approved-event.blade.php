{{-- filepath: resources/views/Admin/approved-event.blade.php --}}
@extends('Layout.admin')

@section('content')
    <div class="container-fluid siding" id="close_side">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Approved Events</h1>
            <div>
                <a href="{{ url('pending-events') }}" class="btn btn-sm btn-outline-warning me-2">
                    <i class="fas fa-clock me-1"></i> Pending Events
                </a>
                <a href="{{ url('/rejected-events') }}" class="btn btn-sm btn-outline-danger me-2">
                    <i class="fas fa-times-circle me-1"></i> Rejected Events
                </a>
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
                            <th>Banner</th>
                            <th>Event Name</th>
                            <th>OrganizerID</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Venue</th>
                            <th>Category</th>
                            <th>Max Participants</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $event)
                            <tr>
                                <td>
                                    @if ($event->banner_image)
                                        <img src="{{ asset('storage/' . $event->banner_image) }}"
                                            style="width:60px; height:40px; object-fit:cover;">
                                    @else
                                        <span class="text-muted">No Image</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $event->title }}</strong>
                                    <br>
                                    <small class="text-muted">{{ Str::limit($event->description, 40) }}</small>
                                </td>
                                <td>{{ $event->organizer_id ?? 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($event->time)->format('h:i A') }}</td>
                                <td>{{ $event->venue }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $event->category }}</span>
                                </td>
                                <td>{{ $event->max_participants }}</td>
                                <td>
                                    <span class="badge bg-success">Approved</span>
                                </td>
                                <td>
                                    <!-- Reschedule Button triggers modal -->
                                    <button type="button" class="btn btn-sm btn-outline-warning me-1"
                                        data-bs-toggle="modal" data-bs-target="#rescheduleEventModal{{ $event->id }}"
                                        title="Reschedule">
                                        <i class="fas fa-calendar"></i>
                                    </button>
                                    <!-- Edit Button triggers modal -->
                                    <button type="button" class="btn btn-sm btn-outline-primary me-1"
                                        data-bs-toggle="modal" data-bs-target="#editEventModal{{ $event->id }}"
                                        title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form action="{{ url('/admin/event/delete/' . $event->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"
                                            onclick="return confirm('Are you sure you want to delete this event?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editEventModal{{ $event->id }}" tabindex="-1"
                                aria-labelledby="editEventModalLabel{{ $event->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content">
                                        <form action="{{ url('/admin/event/update/' . $event->id) }}" method="POST"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="editEventModalLabel{{ $event->id }}">Edit
                                                    Event</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row g-3">
                                                    <div class="col-12">
                                                        <label class="form-label">Event Title</label>
                                                        <input type="text" class="form-control" name="title"
                                                            value="{{ $event->title }}" required>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label">Description</label>
                                                        <textarea class="form-control" name="description" rows="3" required>{{ $event->description }}</textarea>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label">Category</label>
                                                        <input type="text" class="form-control" name="category"
                                                            value="{{ $event->category }}" required>
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label">Date</label>
                                                        <input type="date" class="form-control" name="date"
                                                            value="{{ $event->date }}" required>
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label">Time</label>
                                                        <input type="time" class="form-control" name="time"
                                                            value="{{ $event->time }}" required>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label">Venue</label>
                                                        <input type="text" class="form-control" name="venue"
                                                            value="{{ $event->venue }}" required>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label">Max Participants</label>
                                                        <input type="number" class="form-control"
                                                            name="max_participants"
                                                            value="{{ $event->max_participants }}" min="1"
                                                            required>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label">Banner Image</label>
                                                        <input type="file" class="form-control" name="banner_image"
                                                            accept="image/*">
                                                        @if ($event->banner_image)
                                                            <img src="{{ asset('storage/' . $event->banner_image) }}"
                                                                alt="Banner" style="width:80px; margin-top:8px;">
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Update Event</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- End Edit Modal -->

                            <!-- Reschedule Modal -->
                            <div class="modal fade" id="rescheduleEventModal{{ $event->id }}" tabindex="-1"
                                aria-labelledby="rescheduleEventModalLabel{{ $event->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <form action="{{ url('/admin/event/reschedule/' . $event->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title"
                                                    id="rescheduleEventModalLabel{{ $event->id }}">Reschedule Event
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label>New Date</label>
                                                    <input type="date" name="date" class="form-control"
                                                        value="{{ $event->date }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label>New Time</label>
                                                    <input type="time" name="time" class="form-control"
                                                        value="{{ $event->time }}" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-warning">Reschedule</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <!-- End Reschedule Modal -->
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted">No approved events.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

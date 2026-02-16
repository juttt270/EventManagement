{{-- filepath: resources/views/Admin/rejected-event.blade.php --}}
@extends('Layout.admin')

@section('content')
<div class="container-fluid siding" id="close_side">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Rejected Events</h1>
        <div>
            <a href="{{ url('pending-events') }}" class="btn btn-sm btn-outline-warning me-2">
                <i class="fas fa-clock me-1"></i> Pending Events
            </a>
            <a href="{{ url('/approved-events') }}" class="btn btn-sm btn-outline-success me-2">
                <i class="fas fa-check-circle me-1"></i> Approved Events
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
                        <th>Organizer</th>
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
                                @if($event->banner_image)
                                    <img src="{{ asset('storage/'.$event->banner_image) }}" style="width:60px; height:40px; object-fit:cover;">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $event->title }}</strong>
                                <br>
                                <small class="text-muted">{{ Str::limit($event->description, 40) }}</small>
                            </td>
                            <td>{{ $event->organizer->name ?? 'N/A' }}</td>
                            <td>{{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($event->time)->format('h:i A') }}</td>
                            <td>{{ $event->venue }}</td>
                            <td>
                                <span class="badge bg-primary">{{ $event->category }}</span>
                            </td>
                            <td>{{ $event->max_participants }}</td>
                            <td>
                                <span class="badge bg-danger">Rejected</span>
                            </td>
                            <td>
                                <form action="{{ url('/admin/event/delete/'.$event->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this event?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted">No rejected events.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
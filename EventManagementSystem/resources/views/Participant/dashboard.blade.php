{{-- filepath: resources/views/Participant/dashboard.blade.php --}}
@extends('Layout.participant')

@section('content')
<div class="container-fluid siding" id="close_side">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Student Dashboard</h1>
        <div class="text-muted">
            <i class="fas fa-calendar me-1"></i>
            {{ now()->format('d M, Y') }}
        </div>
    </div>

    <!-- Status Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon primary">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="ms-3 flex-fill">
                            <div class="stats-number">{{ $totalRegistered }}</div>
                            <div class="stats-label">Total Registered Events</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="ms-3 flex-fill">
                            <div class="stats-number">{{ $approved }}</div>
                            <div class="stats-label">Approved Events</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon warning">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="ms-3 flex-fill">
                            <div class="stats-number">{{ $waitlisted }}</div>
                            <div class="stats-label">Waitlisted Events</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon danger">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="ms-3 flex-fill">
                            <div class="stats-number">{{ $rejected }}</div>
                            <div class="stats-label">Rejected Events</div>
                        </div>
                    </div>
                </div>
            </div>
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
    <!-- Registered Events Table -->
    <div class="card table-card">
        <div class="card-header">
            <h5 class="mb-0">My Registered Events</h5>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Venue</th>
                        <th>Status</th>
                        <th>Registered On</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                        <tr>
                            <td>{{ $event->title }}</td>
                            <td>{{ \Carbon\Carbon::parse($event->date)->format('d M, Y') }}</td>
                            <td>{{ $event->category }}</td>
                            <td>{{ $event->venue }}</td>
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
@endsection
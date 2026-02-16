{{-- filepath: resources/views/Participant/reports.blade.php --}}
@extends('Layout.participant')

@section('content')
<div class="container-fluid siding" id="close_side" >
    <div class="container mt-4">
        <h3 class="mb-4 border-bottom pb-2 text-dark">My Reports & Analytics</h3>

        <!-- Stats Cards -->
        <div class="row g-3">
            <div class="col-md-3">
                <div class="card shadow-sm text-center p-3">
                    <h6 class="text-muted">My Registered Events</h6>
                    <h2 class="text-danger fw-bold">{{ $registeredEvents }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm text-center p-3">
                    <h6 class="text-muted">Events I Attended</h6>
                    <h2 class="text-success fw-bold">{{ $attendedEvents }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm text-center p-3">
                    <h6 class="text-muted">Certificates Earned</h6>
                    <h2 class="text-primary fw-bold">{{ $certificatesEarned }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm text-center p-3">
                    <h6 class="text-muted">Feedbacks I Gave</h6>
                    <h2 class="text-warning fw-bold">{{ $feedbacksGiven }}</h2>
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

        <!-- Recent Participation Activity -->
        <div class="card mt-4 shadow-sm p-4">
            <h5 class="mb-3">My Recent Activities</h5>
            <ul class="list-group list-group-flush">
                @forelse($recentActivities as $activity)
                    <li class="list-group-item">
                        {{ $activity['icon'] }} {{ $activity['type'] }} for <strong>{{ $activity['event'] }}</strong>
                        <span class="text-muted float-end">{{ \Carbon\Carbon::parse($activity['date'])->format('d M, Y') }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">No recent activities found.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
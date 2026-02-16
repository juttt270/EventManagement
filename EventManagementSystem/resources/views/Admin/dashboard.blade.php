{{-- filepath: resources/views/Admin/dashboard.blade.php --}}
@extends('Layout.admin')

@section('content')
<div class="container-fluid siding" id="close_side">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Dashboard</h1>
        <div class="text-muted">
            <i class="fas fa-calendar me-1"></i>
            {{ now()->format('l, d F Y') }}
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
    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon primary">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="ms-3 flex-fill">
                            <div class="stats-number">{{ $totalUsers }}</div>
                            <div class="stats-label">Total Users</div>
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
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="ms-3 flex-fill">
                            <div class="stats-number">{{ $totalEvents }}</div>
                            <div class="stats-label">Total Events</div>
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
                            <div class="stats-number">{{ $pendingApprovals }}</div>
                            <div class="stats-label">Pending Approvals</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card stats-card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon info">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="ms-3 flex-fill">
                            <div class="stats-number">{{ $feedbackReceived }}</div>
                            <div class="stats-label">Feedback Received</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-4 mb-4">
        <div class="col-xl-8">
            <div class="card table-card">
                <div class="card-header">
                    <h5 class="mb-0">User Growth (Last 6 Months)</h5>
                </div>
                <div class="card-body">
                    <canvas id="userGrowthChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card table-card">
                <div class="card-header">
                    <h5 class="mb-0">Event Categories</h5>
                </div>
                <div class="card-body">
                    <canvas id="eventCategoriesChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="card table-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Recent Activity</h5>
            <button class="btn btn-sm btn-accent">View All</button>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Activity</th>
                        <th>Event</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentActivity as $activity)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span>{{ $activity->student->name }}</span>
                                </div>
                            </td>
                            <td>Event Registration</td>
                            <td>{{ $activity->event->title ?? 'Event' }}</td>
                            <td>
                                <span class="badge bg-{{ $activity->status == 'approved' ? 'success' : ($activity->status == 'pending' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($activity->status) }}
                                </span>
                            </td>
                            <td>{{ $activity->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No recent activity found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // User Growth Chart
    const userGrowthCtx = document.getElementById('userGrowthChart').getContext('2d');
    const userGrowthChart = new Chart(userGrowthCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($userGrowth->pluck('month')) !!},
            datasets: [{
                label: 'Users',
                data: {!! json_encode($userGrowth->pluck('count')) !!},
                borderColor: '#f82249',
                backgroundColor: 'rgba(248,34,73,0.1)',
                fill: true,
            }]
        }
    });

    // Event Categories Chart
    const eventCategoriesCtx = document.getElementById('eventCategoriesChart').getContext('2d');
    const eventCategoriesChart = new Chart(eventCategoriesCtx, {
        type: 'pie',
        data: {
            labels: {!! json_encode($eventCategories->pluck('category')) !!},
            datasets: [{
                data: {!! json_encode($eventCategories->pluck('count')) !!},
                backgroundColor: ['#f82249', '#2ecc71', '#3498db', '#f1c40f', '#9b59b6'],
            }]
        }
    });
</script>
@endsection
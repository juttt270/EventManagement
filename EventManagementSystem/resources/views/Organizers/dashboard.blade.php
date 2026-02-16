@extends('Layout.organizers')

@section('content')
<head>
    {{-- <style>
        /* Theme Variables */
:root {
  --theme-color: #f82249;
  --theme-light: #ffe5eb;
}

/* Dashboard Section */
.organizer-dashboard .dashboard-card {
  border-radius: 12px;
  color: #fff;
  transition: transform 0.2s ease-in-out;
}



.organizer-dashboard .dashboard-card:hover {
  transform: translateY(-5px);
}

/* Specific card colors */
.dashboard-card.upcoming {
  background: linear-gradient(135deg, #f82249, #ff5c7a);
}
.dashboard-card.ongoing {
  background: linear-gradient(135deg, #28a745, #60d394);
}
.dashboard-card.completed {
  background: linear-gradient(135deg, #007bff, #66b2ff);
}

/* Quick Stats */
.quick-stat {
  border-left: 4px solid var(--theme-color);
  border-radius: 12px;
}

.row{
    width: 800px;
    margin-left: 300px;
}

.text-theme {
  color: var(--theme-color) !important;
}

/* Charts */
.chart-card {
  border-radius: 12px;
}
.chart-card .card-header {
  border-bottom: 1px solid #eee;
}



  .quick-stat, .chart-card {
  border-radius: 12px;
}

.row.g-0 > [class*="col-"] {
  padding-left: 4px !important;
  padding-right: 4px !important;
}





    </style> --}}
</head>

<div class="container-fluid py-4 siding" id="side_close">

  <!-- Overview Cards -->
<div class="row g-0">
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
    <div class="col-md-4 col-sm-6">
        <div class="card dashboard-card upcoming shadow h-100 m-1" style="background-color: #f82249;">
            <div class="card-body d-flex flex-column justify-content-center text-center text-white">
                <i class="fas fa-calendar-alt fa-2x mb-2"></i>
                <h5 class="card-title">Upcoming Events</h5>
                <h2 class="fw-bold">{{ $upcomingEvents }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6">
        <div class="card dashboard-card ongoing shadow h-100 m-1" style="background-color: #28a745;">
            <div class="card-body d-flex flex-column justify-content-center text-center text-white">
                <i class="fas fa-hourglass-half fa-2x mb-2"></i>
                <h5 class="card-title">Ongoing Events</h5>
                <h2 class="fw-bold">{{ $ongoingEvents }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-12">
        <div class="card dashboard-card completed shadow h-100 m-1" style="background-color: #007bff;">
            <div class="card-body d-flex flex-column justify-content-center text-center text-white">
                <i class="fas fa-check-circle fa-2x mb-2"></i>
                <h5 class="card-title">Completed Events</h5>
                <h2 class="fw-bold">{{ $completedEvents }}</h2>
            </div>
        </div>
    </div>
</div>
<!-- Quick Stats -->
<div class="row g-0 mt-2">
    <div class="col-md-6">
        <div class="card quick-stat shadow h-100 m-1" style="background-color: #f82249bd;">
            <div class="card-body text-center text-white">
                <i class="fas fa-users fa-2x mb-2"></i>
                <h5 class="card-title">Total Registrations</h5>
                <h2 class="fw-bold">{{ $totalRegistrations }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card quick-stat shadow h-100 m-1" style="background-color: #2a8c41d3;">
            <div class="card-body text-center text-white">
                <i class="fas fa-star fa-2x text-warning mb-2"></i>
                <h5 class="card-title">Average Feedback Rating</h5>
                <h2 class="fw-bold">{{ number_format($avgRating, 1) }} ★</h2>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-0 mt-2">
    <div class="col-lg-6 col-md-6">
        <div class="card chart-card shadow h-100 m-1">
            <div class="card-header bg-white fw-bold">📈 Registrations Trend</div>
            <div class="card-body">
                <canvas id="registrationsChart" height="180"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6 col-md-6">
        <div class="card chart-card shadow h-100 m-1">
            <div class="card-header bg-white fw-bold">🥇 Participation Stats</div>
            <div class="card-body">
                <canvas id="participationChart" height="180"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Chart.js CDN -->
<script>
    // Registrations Trend Chart
    const registrationsChartCtx = document.getElementById('registrationsChart').getContext('2d');
    const registrationsChart = new Chart(registrationsChartCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($registrationsTrend->pluck('month')) !!},
            datasets: [{
                label: 'Registrations',
                data: {!! json_encode($registrationsTrend->pluck('count')) !!},
                borderColor: '#f82249',
                backgroundColor: 'rgba(248,34,73,0.1)',
                fill: true,
            }]
        }
    });

    // Participation Stats Chart
    const participationChartCtx = document.getElementById('participationChart').getContext('2d');
    const participationChart = new Chart(participationChartCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($participationStats->pluck('title')) !!},
            datasets: [{
                label: 'Participants',
                data: {!! json_encode($participationStats->pluck('registrations_count')) !!},
                backgroundColor: '#28a745'
            }]
        }
    });
</script>

@endsection

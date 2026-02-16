{{-- filepath: resources/views/Admin/reports-analytics.blade.php --}}
@extends('Layout.admin')

@section('content')
<div class="container-fluid siding" id="close_side">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Reports & Analytics</h1>
        <div>
            <button class="btn btn-sm btn-outline-success me-2" id="exportExcelBtn">
                <i class="fas fa-file-excel me-1"></i> Export Excel
            </button>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-6">
            <div class="card table-card">
                <div class="card-header">
                    <h5 class="mb-0">Event Performance</h5>
                </div>
                <div class="card-body">
                    <canvas id="eventPerformanceChart" class="chart-container"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card table-card">
                <div class="card-header">
                    <h5 class="mb-0">User Engagement</h5>
                </div>
                <div class="card-body">
                    <canvas id="userEngagementChart" class="chart-container"></canvas>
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
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card table-card">
                <div class="card-header">
                    <h5 class="mb-0">Top Performing Events</h5>
                </div>
                <div class="table-responsive">
                    <table class="table" id="topEventsTable">
                        <thead>
                            <tr>
                                <th>Event Name</th>
                                <th>Participants</th>
                                <th>Revenue</th>
                                <th>Rating</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topEvents as $event)
                                <tr>
                                    <td>{{ $event->title }}</td>
                                    <td>{{ $event->registrations_count }}</td>
                                    <td>${{ number_format($event->revenue ?? 0) }}</td>
                                    <td>{{ number_format($event->avg_rating ?? 4.5, 1) }}/5.0</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card stats-card">
                <div class="card-body">
                    <h6>Key Metrics</h6>
                    <div class="mt-3">
                        <div class="d-flex justify-content-between mb-3">
                            <span>Total Revenue</span>
                            <strong class="text-success">${{ number_format($totalRevenue) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Avg. Rating</span>
                            <strong class="text-warning">{{ number_format($avgRating, 1) }}/5.0</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Completion Rate</span>
                            <strong class="text-info">{{ number_format($completionRate, 1) }}%</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Total Events</span>
                            <strong class="text-primary">{{ $totalEvents }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Total Participants</span>
                            <strong class="text-secondary">{{ $totalParticipants }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- SheetJS for Excel Export -->
<script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>
<!-- jsPDF for PDF Export -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<script>
    // Event Performance Chart
    const eventPerformanceCtx = document.getElementById('eventPerformanceChart').getContext('2d');
    const eventPerformanceChart = new Chart(eventPerformanceCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($eventPerformance->pluck('title')) !!},
            datasets: [{
                label: 'Participants',
                data: {!! json_encode($eventPerformance->pluck('registrations_count')) !!},
                backgroundColor: '#3498db'
            }]
        }
    });

    // User Engagement Chart
    const userEngagementCtx = document.getElementById('userEngagementChart').getContext('2d');
    const userEngagementChart = new Chart(userEngagementCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($userEngagement->pluck('month')) !!},
            datasets: [{
                label: 'Registrations',
                data: {!! json_encode($userEngagement->pluck('count')) !!},
                borderColor: '#f82249',
                backgroundColor: 'rgba(248,34,73,0.1)',
                fill: true,
            }]
        }
    });

    // Export Excel
    document.getElementById('exportExcelBtn').addEventListener('click', function() {
        var wb = XLSX.utils.table_to_book(document.getElementById('topEventsTable'), {sheet:"Events"});
        XLSX.writeFile(wb, 'TopEvents.xlsx');
    });

    // Export PDF
    document.getElementById('exportPdfBtn').addEventListener('click', function() {
        var doc = new jspdf.jsPDF();
        doc.text("Top Performing Events", 10, 10);
        var rows = [];
        document.querySelectorAll('#topEventsTable tbody tr').forEach(function(tr){
            var row = [];
            tr.querySelectorAll('td').forEach(function(td){
                row.push(td.innerText);
            });
            rows.push(row);
        });
        doc.autoTable({
            head: [['Event Name', 'Participants', 'Revenue', 'Rating']],
            body: rows,
            startY: 20
        });
        doc.save('TopEvents.pdf');
    });
</script>
@endsection
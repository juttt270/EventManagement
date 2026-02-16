{{-- filepath: resources/views/Organizers/feedback.blade.php --}}
@extends('Layout.organizers')

@section('content')
<div class="container-fluid siding py-4" id="close_side">
    <h1 class="feed text-center mb-4 text-white rounded" style="background-color: #f23138; font-weight:600;">Feedback & Queries</h1>
    <!-- Status Cards -->
    <div class="row g-0 mb-4">
        <div class="col-md-3 col-sm-6 m-2">
            <div class="overview-card text-center shadow-sm p-3">
                <i class="bi bi-chat-dots fs-2 text-theme"></i>
                <h5 class="mt-2">Total Feedback Received</h5>
                <p class="fw-bold fs-4">{{ $totalFeedback }}</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 m-2">
            <div class="overview-card text-center shadow-sm p-3">
                <i class="bi bi-hourglass-split fs-2 text-warning"></i>
                <h5 class="mt-2">Pending Replies</h5>
                <p class="fw-bold fs-4">{{ $pendingReplies }}</p>
            </div>
        </div>
        <div class="col-md-3 col-sm-6 m-2">
            <div class="overview-card text-center shadow-sm p-3">
                <i class="bi bi-check-circle fs-2 text-success"></i>
                <h5 class="mt-2">Reviewed</h5>
                <p class="fw-bold fs-4">{{ $reviewed }}</p>
            </div>
        </div>
        <div class="col-md-2 col-sm-6 m-2">
            <div class="overview-card text-center shadow-sm p-3">
                <i class="bi bi-star fs-2 text-warning"></i>
                <h5 class="mt-2">Avg. Rating</h5>
                <p class="fw-bold fs-4">{{ number_format($avgRating, 1) }} ★</p>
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
    <!-- Feedback Trend Chart -->
    <div class="row mb-4">
        <div class="col-lg-6 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-bold" style="color:#f82249;">Feedback Trend</div>
                <div class="card-body">
                    <canvas id="feedbackTrendChart" height="120"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Feedback List Section -->
    <div class="feedback-card card shadow-sm p-4">
        <h4 class="card-title mb-3 text-center" style="color: #f82249;">Feedback List</h4>
        <div class="d-flex flex-wrap gap-3 mb-3 justify-content-center">
            <div class="search-bar input-group" style="max-width:300px;">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" class="form-control" id="searchFeedback" placeholder="Search by participant name...">
            </div>
            <select class="form-select" id="statusFilter" style="max-width: 200px;">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="reviewed">Reviewed</option>
            </select>
            <select class="form-select" id="eventFilter" style="max-width: 200px;">
                <option value="">All Events</option>
                @foreach($events as $event)
                    <option value="{{ $event->id }}">{{ $event->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="feedbackTable">
                <thead>
                    <tr>
                        <th>Event Name</th>
                        <th>Participant Name</th>
                        <th>Feedback/Query</th>
                        <th>Rating</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Reply</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="feedbackBody">
                    @forelse($feedbacks as $feedback)
                        <tr>
                            <td>{{ $feedback->event->title ?? 'N/A' }}</td>
                            <td>{{ $feedback->student->name ?? 'N/A' }}</td>
                            <td>{{ $feedback->comments }}</td>
                            <td>{!! str_repeat('⭐', $feedback->rating) !!}</td>
                            <td>{{ \Carbon\Carbon::parse($feedback->created_at)->format('Y-m-d') }}</td>
                            <td>
                                @if(empty($feedback->admin_reply))
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @else
                                    <span class="badge bg-success">Reviewed</span>
                                @endif
                            </td>
                            <td>
                                @if($feedback->admin_reply)
                                    <span class="text-success">{{ $feedback->admin_reply }}</span>
                                @else
                                    <span class="text-muted">No reply yet</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-reply btn-sm me-1" data-bs-toggle="modal" data-bs-target="#replyModal{{ $feedback->id }}"><i class="bi bi-reply"></i></button>
                                <form action="{{ route('organizer.feedback.delete', $feedback->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this feedback?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>

                        <!-- Reply Modal -->
                        <div class="modal fade" id="replyModal{{ $feedback->id }}" tabindex="-1" aria-labelledby="replyModalLabel{{ $feedback->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('organizer.feedback.reply', $feedback->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="replyModalLabel{{ $feedback->id }}" style="color:#f82249;">Reply to Feedback</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-2">
                                                <strong>Event:</strong> {{ $feedback->event->title ?? 'N/A' }}<br>
                                                <strong>Participant:</strong> {{ $feedback->student->name ?? 'N/A' }}<br>
                                                <strong>Feedback:</strong> {{ $feedback->comments }}<br>
                                                <strong>Date:</strong> {{ \Carbon\Carbon::parse($feedback->created_at)->format('Y-m-d') }}
                                            </div>
                                            <div class="mt-3">
                                                <label for="replyText{{ $feedback->id }}" class="form-label">Your Reply</label>
                                                <textarea class="form-control" id="replyText{{ $feedback->id }}" name="reply" rows="3" required>{{ $feedback->organizer_reply }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn btn-reply btn-sm">Send Reply</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- End Reply Modal -->
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">No feedback found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Pagination -->
        <nav aria-label="Page navigation">
            {{ $feedbacks->links() }}
        </nav>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Feedback Trend Chart
    const feedbackTrendCtx = document.getElementById('feedbackTrendChart').getContext('2d');
    const feedbackTrendChart = new Chart(feedbackTrendCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($feedbackTrend->pluck('month')) !!},
            datasets: [{
                label: 'Feedbacks',
                data: {!! json_encode($feedbackTrend->pluck('count')) !!},
                borderColor: '#f82249',
                backgroundColor: 'rgba(248,34,73,0.1)',
                fill: true,
            }]
        }
    });

    // AJAX Search & Filter
    function fetchFeedbacks() {
        let query = document.getElementById('searchFeedback').value;
        let status = document.getElementById('statusFilter').value;
        let event = document.getElementById('eventFilter').value;
        fetch(`{{ route('organizer.feedback.search') }}?q=${query}&status=${status}&event=${event}`)
            .then(response => response.json())
            .then(data => {
                let tbody = document.getElementById('feedbackBody');
                tbody.innerHTML = '';
                if(data.length === 0){
                    tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted">No feedback found.</td></tr>';
                } else {
                    data.forEach(function(feedback){
                        tbody.innerHTML += `
                            <tr>
                                <td>${feedback.event_title}</td>
                                <td>${feedback.participant_name}</td>
                                <td>${feedback.review}</td>
                                <td>${'⭐'.repeat(feedback.rating)}</td>
                                <td>${feedback.date}</td>
                                <td>${feedback.status === 'pending' ? '<span class="badge bg-warning text-dark">Pending</span>' : '<span class="badge bg-success">Reviewed</span>'}</td>
                                <td>${feedback.organizer_reply ? `<span class="text-success">${feedback.organizer_reply}</span>` : '<span class="text-muted">No reply yet</span>'}</td>
                                <td>
                                    <button class="btn btn-reply btn-sm me-1" data-bs-toggle="modal" data-bs-target="#replyModal${feedback.id}"><i class="bi bi-reply"></i></button>
                                    <form action="/organizer/feedback/delete/${feedback.id}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this feedback?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        `;
                    });
                }
            });
    }
    document.getElementById('searchFeedback').addEventListener('keyup', fetchFeedbacks);
    document.getElementById('statusFilter').addEventListener('change', fetchFeedbacks);
    document.getElementById('eventFilter').addEventListener('change', fetchFeedbacks);
</script>
@endsection
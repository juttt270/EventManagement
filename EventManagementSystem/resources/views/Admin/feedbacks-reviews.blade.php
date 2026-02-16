{{-- filepath: resources/views/Admin/feedbacks-reviews.blade.php --}}
@extends('Layout.admin')

@section('content')
<div class="container-fluid siding" id="close_side">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0" style="color:#f82249;">Feedback & Reviews</h1>
        <div>
            <button class="btn btn-sm btn-outline-success me-2" id="exportExcelBtn">
                <i class="fas fa-file-excel me-1"></i> Export Excel
            </button>
            <button class="btn btn-sm btn-outline-danger" id="exportPdfBtn">
                <i class="fas fa-file-pdf me-1"></i> Export PDF
            </button>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="input-group mb-3">
        <span class="input-group-text"><i class="fas fa-search"></i></span>
        <input type="text" class="form-control" id="searchFeedback" placeholder="Search feedback...">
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
            <table class="table" id="feedbackTable">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Event</th>
                        <th>Rating</th>
                        <th>Comment</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="feedbackBody">
                    @forelse($feedbacks as $feedback)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span>{{ $feedback->student->name }}</span>
                                </div>
                            </td>
                            <td>{{ $feedback->event->title ?? 'N/A' }}</td>
                            <td>
                                <div class="text-warning">
                                    {!! str_repeat('<i class="fas fa-star"></i>', $feedback->rating) !!}
                                </div>
                            </td>
                            <td>
                                <div style="max-width: 200px;">
                                    {{ $feedback->comments }}
                                </div>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($feedback->created_at)->format('M d, Y') }}</td>
                            <td>
                                <!-- Reply Button -->
                                <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#replyModal{{ $feedback->id }}">
                                    <i class="fas fa-reply"></i>
                                </button>
                                <!-- Delete Button -->
                                <form action="{{ route('admin.feedback.delete', $feedback->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this feedback?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Reply Modal -->
                        <div class="modal fade" id="replyModal{{ $feedback->id }}" tabindex="-1" aria-labelledby="replyModalLabel{{ $feedback->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <form action="{{ route('admin.feedback.reply', $feedback->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="replyModalLabel{{ $feedback->id }}" style="color:#f82249;">Reply to Feedback</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <textarea class="form-control" name="reply" rows="3" placeholder="Write your reply..." required></textarea>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-accent">Send Reply</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- End Reply Modal -->
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">No feedback found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Pagination Links -->
        <div class="mt-3">
            {{ $feedbacks->links() }}
        </div>
    </div>
</div>

<!-- Chart.js, SheetJS, jsPDF CDN for Export -->
<script src="https://cdn.jsdelivr.net/npm/xlsx/dist/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.7.0/jspdf.plugin.autotable.min.js"></script>

<!-- AJAX Search Script -->
<script>
    // <!-- AJAX Search Script -->
document.getElementById('searchFeedback').addEventListener('keyup', function() {
    let query = this.value.toLowerCase();
    let rows = document.querySelectorAll('#feedbackBody tr');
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
// document.getElementById('searchFeedback').addEventListener('keyup', function() {
//     let query = this.value;
//     fetch("{{ route('admin.feedback.search') }}?q=" + query)
//         .then(response => response.json())
//         .then(data => {
//             let tbody = document.getElementById('feedbackBody');
//             tbody.innerHTML = '';
//             if(data.length === 0){
//                 tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">No feedback found.</td></tr>';
//             } else {
//                 data.forEach(function(feedback){
//                     tbody.innerHTML += `
//                         <tr>
//                             <td>
//                                 <div class="d-flex align-items-center">
//                                     <img src="${feedback.profile_image}" class="rounded-circle me-2" width="32" height="32">
//                                     <span>${feedback.user_name}</span>
//                                 </div>
//                             </td>
//                             <td>${feedback.event_title}</td>
//                             <td>
//                                 <div class="text-warning">${'⭐'.repeat(feedback.rating)}</div>
//                             </td>
//                             <td>
//                                 <div style="max-width: 200px;">${feedback.review}</div>
//                             </td>
//                             <td>${feedback.date}</td>
//                             <td>
//                                 <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#replyModal${feedback.id}">
//                                     <i class="fas fa-reply"></i>
//                                 </button>
//                                 <form action="/admin/feedback/delete/${feedback.id}" method="POST" style="display:inline;">
//                                     @csrf
//                                     @method('DELETE')
//                                     <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this feedback?')">
//                                         <i class="fas fa-trash"></i>
//                                     </button>
//                                 </form>
//                             </td>
//                         </tr>
//                     `;
//                 });
//             }
//         });
// });

// Export Excel
document.getElementById('exportExcelBtn').addEventListener('click', function() {
    var wb = XLSX.utils.table_to_book(document.getElementById('feedbackTable'), {sheet:"Feedback"});
    XLSX.writeFile(wb, 'FeedbackReviews.xlsx');
});
</script>
@endsection
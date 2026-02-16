{{-- filepath: resources/views/Organizers/anounce.blade.php --}}
@extends('Layout.organizers')

@section('content')
<div class="container-fluid my-5 siding" id="close_side">
    <h1 class="mb-4 text-center" style="color:#f82249; font-weight:600;">Announcements</h1>

       <!-- Alert Messages -->
    <div class="row justify-content-center">
        <div class="col-md-6 col-12">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    </div>

    <!-- New Announcement Form -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title" style="color:#f82249;">New Announcement</h5>
            <form action="{{ route('organizer.announcement.create') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="announcementTitle" class="form-label">Announcement Title</label>
                    <input type="text" class="form-control" id="announcementTitle" name="title" placeholder="Enter title" required>
                </div>
                <div class="mb-3">
                    <label for="announcementMessage" class="form-label">Message</label>
                    <textarea class="form-control" id="announcementMessage" name="message" rows="4" placeholder="Enter announcement message" required></textarea>
                </div>
                <div class="mb-3">
                    <label for="scheduleDateTime" class="form-label">Schedule (Optional)</label>
                    <input type="datetime-local" class="form-control" id="scheduleDateTime" name="scheduled_at">
                </div>
                <button type="submit" class="btn w-100 text-white" style="background-color:#f82249;">Send Announcement</button>
            </form>
        </div>
    </div>
 <!-- Filters & Search -->
    <div class="row mb-3 justify-content-end">
        <div class="col-md-5 mb-2">
            <input type="text" class="form-control" id="searchAnnouncement" placeholder="Search by keyword or title">
        </div>
    </div>
    <!-- Sent Announcements List -->
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title" style="color:#f82249;">Sent Announcements</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="announcementTable">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Message</th>
                            <th>Date Sent</th>
                            <th>Announce From</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="announcementBody">
                        @forelse($announcements as $announcement)
                            <tr>
                                <td>{{ $announcement->title }}</td>
                                <td class="text-truncate" style="max-width:200px;">{{ $announcement->content }}</td>
                                <td>
                                    {{ $announcement->scheduled_at ? \Carbon\Carbon::parse($announcement->scheduled_at)->format('Y-m-d H:i') : \Carbon\Carbon::parse($announcement->created_at)->format('Y-m-d H:i') }}
                                </td>
                                <td>
                                   {{$announcement->creater->role ?? 'Admin'}}
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#previewModal{{ $announcement->id }}">View</button>
                                    <form action="{{ route('organizer.announcement.delete', $announcement->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this announcement?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <!-- Preview Modal -->
                            <div class="modal fade" id="previewModal{{ $announcement->id }}" tabindex="-1" aria-labelledby="previewModalLabel{{ $announcement->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="previewModalLabel{{ $announcement->id }}">Announcement Details</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <h6>Title</h6>
                                            <p>{{ $announcement->title }}</p>
                                            <h6>Message</h6>
                                            <p>{{ $announcement->content }}</p>
                                            <h6>Date Sent</h6>
                                            <p>{{ $announcement->scheduled_at ? \Carbon\Carbon::parse($announcement->scheduled_at)->format('Y-m-d H:i') : \Carbon\Carbon::parse($announcement->created_at)->format('Y-m-d H:i') }}</p>
                                          
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No announcements found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $announcements->links() }}
            </div>
        </div>
    </div>
</div>

<!-- AJAX Search & Filter Script -->
<script>
function fetchAnnouncements() {
    let query = document.getElementById('searchAnnouncement').value;
    fetch(`{{ route('organizer.announcement.search') }}?q=${query}`)
        .then(response => response.json())
        .then(data => {
            let tbody = document.getElementById('announcementBody');
            tbody.innerHTML = '';
            if(data.length === 0){
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No announcements found.</td></tr>';
            } else {
                data.forEach(function(announcement){
                    tbody.innerHTML += `
                        <tr>
                            <td>${announcement.title}</td>
                            <td class="text-truncate" style="max-width:200px;">${announcement.content}</td>
                            <td>${announcement.date_sent}</td>
                            <td>${announcement.announce_from}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#previewModal${announcement.id}">View</button>
                                <form action="/organizer/announcement/delete/${announcement.id}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this announcement?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    `;
                });
            }
        });
}
document.getElementById('searchAnnouncement').addEventListener('keyup', fetchAnnouncements);
</script>
@endsection
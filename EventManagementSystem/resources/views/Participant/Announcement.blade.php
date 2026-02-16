{{-- filepath: resources/views/Participant/Announcement.blade.php --}}
@extends('Layout.participant')

@section('content')
<div class="container-fluid siding" id="close_side">
    <div class="container mt-4">
        <div class="card shadow rounded-3">
            <div class="card-body">
                <h4 class="card-title text-center mb-3 text-white p-2" style="background-color:#f82249; font-weight:600;">Latest Announcements</h4>

                <!-- Search Bar -->
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" id="searchAnnouncement" placeholder="Search announcements...">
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
                <div class="table-responsive">
                    <table class="table align-middle table-striped" id="announcementTable">
                        <thead class="border bg-light">
                            <tr>
                                <th scope="col">Title</th>
                                <th scope="col">Description</th>
                                <th scope="col">Posted By</th>
                                <th scope="col">Date</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody id="announcementBody">
                            @forelse($announcements as $announcement)
                                <tr>
                                    <td>{{ $announcement->title }}</td>
                                    <td>{{ $announcement->content }}</td>
                                    <td>
                                        <span class="badge bg-info text-dark">{{ ucfirst($announcement->user->role ?? 'Admin') }}</span>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($announcement->created_at)->format('M d, Y') }}</td>
                                    <td>
                                        @if($announcement->action_type === 'download')
                                            <a href="{{ $announcement->action_url }}" class="btn btn-sm btn-outline-primary">Download</a>
                                        @elseif($announcement->action_type === 'register')
                                            <a href="{{ $announcement->action_url }}" class="btn btn-sm btn-outline-primary">Register</a>
                                        @else
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewAnnouncement{{ $announcement->id }}">View</button>
                                        @endif
                                    </td>
                                </tr>

                                <!-- View Modal -->
                                <div class="modal fade" id="viewAnnouncement{{ $announcement->id }}" tabindex="-1" aria-labelledby="viewAnnouncementLabel{{ $announcement->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="viewAnnouncementLabel{{ $announcement->id }}" style="color:#f82249;">{{ $announcement->title }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>{{ $announcement->description }}</p>
                                                <p><strong>Posted By:</strong> {{ $announcement->user->name ?? 'N/A' }} ({{ ucfirst($announcement->user->role ?? 'N/A') }})</p>
                                                <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($announcement->created_at)->format('M d, Y') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Modal -->
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No announcements found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- Pagination Links -->
                <div class="mt-3">
                    {{ $announcements->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- AJAX Search Script -->
<script>
document.getElementById('searchAnnouncement').addEventListener('keyup', function() {
    let query = this.value;
    fetch("{{ route('participant.announcement.search') }}?q=" + query)
        .then(response => response.json())
        .then(data => {
            let tbody = document.getElementById('announcementBody');
            tbody.innerHTML = '';
            if(data.length === 0){
                tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">No announcements found.</td></tr>';
            } else {
                data.forEach(function(announcement){
                    tbody.innerHTML += `
                        <tr>
                            <td>${announcement.title}</td>
                            <td>${announcement.description}</td>
                            <td>${announcement.posted_by}</td>
                            <td><span class="badge bg-info text-dark">${announcement.role}</span></td>
                            <td>${announcement.date}</td>
                            <td>
                                ${announcement.action_type === 'download' ? `<a href="${announcement.action_url}" class="btn btn-sm btn-outline-primary">Download</a>` :
                                announcement.action_type === 'register' ? `<a href="${announcement.action_url}" class="btn btn-sm btn-outline-primary">Register</a>` :
                                `<button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewAnnouncement${announcement.id}">View</button>`}
                            </td>
                        </tr>
                    `;
                });
            }
        });
});
</script>
@endsection
@extends('Layout.admin')

@section('content')
    <div class="container-fluid siding" id="close_side">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Announcements</h1>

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

            <button class="btn btn-sm btn-accent" data-bs-toggle="modal" data-bs-target="#announcementModal">
                <i class="fas fa-plus me-1"></i> Create Announcement
            </button>
        </div>

        <!-- Announcements List -->
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-header bg-white border-0">
                        <h5 class="mb-0">📢 Recent Announcements</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Target Audience</th>
                                        <th>Date Sent</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($announcement as $announcements)
                                        <tr>
                                            <td><strong>{{ $announcements->title }}</strong></td>
                                            <td>{{ Str::limit($announcements->content, 50) }}</td>
                                            <td>
                                                <span class="badge bg-info text-dark">
                                                    {{ $announcements->target_audience }}
                                                </span>
                                            </td>
                                            <td>{{ $announcements->created_at->format('M d, Y') }}</td>
                                            <td class="text-end">
                                                <!-- View Button -->
                                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                                    data-bs-target="#viewAnnouncement{{ $announcements->id }}">
                                                    <i class="fas fa-eye"></i> View
                                                </button>

                                                <!-- Delete Button -->
                                                <form
                                                    action="{{ route('admin.announcements.destroy', $announcements->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger"
                                                        onclick="return confirm('Delete this announcement?')">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>

                                        <!-- View Modal -->
                                        <div class="modal fade" id="viewAnnouncement{{ $announcements->id }}"
                                            tabindex="-1">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">{{ $announcements->title }}</h5>
                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p><strong>Target Audience:</strong>
                                                            {{ $announcements->target_audience }}</p>
                                                        <p><strong>Message:</strong></p>
                                                        <div class="border rounded p-3 bg-light">
                                                            {!! nl2br(e($announcements->content)) !!}
                                                        </div>
                                                        <p class="mt-3 text-muted">
                                                            <small>Sent on
                                                                {{ $announcements->created_at->format('M d, Y h:i A') }}</small>
                                                        </p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">
                                                <i class="fas fa-bullhorn fa-2x mb-2 d-block"></i>
                                                No announcements available.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create Announcement Modal -->
        <div class="modal fade" id="announcementModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Create Announcement</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Laravel form -->
                        <form action="{{ route('admin.announcement.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" class="form-control"
                                    placeholder="Enter announcement title" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Target Audience</label>
                                <select name="target_audience" class="form-select" required>
                                    <option value="all">All</option>
                                    <option value="participants">Participants</option>
                                    <option value="organizers">Organizers</option>
                                    <option value="admins">Admins</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Message</label>
                                <textarea name="message" class="form-control" rows="4" placeholder="Enter your announcement message" required></textarea>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-accent">Send Announcement</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection

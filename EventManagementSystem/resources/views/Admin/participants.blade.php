{{-- filepath: resources/views/Admin/participants.blade.php --}}
@extends('Layout.admin')

@section('content')
<div class="container-fluid siding" id="close_side">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Participants</h1>
        <div>
            <button class="btn btn-sm btn-accent" data-bs-toggle="modal" data-bs-target="#addParticipantModal">
                <i class="fas fa-plus me-1"></i> Add Participant
            </button>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="input-group mb-3">
        <span class="input-group-text"><i class="fas fa-search"></i></span>
        <input type="text" class="form-control" id="searchInput" placeholder="Search participants...">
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
            <table class="table" id="participantsTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Enrollment ID</th>
                        <th>Department</th>
                        <th>Events Joined</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="participantsBody">
                    @forelse($participants as $participant)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $participant->profile_image ?? 'https://ui-avatars.com/api/?name='.urlencode($participant->name) }}" alt="" class="rounded-circle me-3" width="40" height="40">
                                    <div>
                                        <strong>{{ $participant->name }}</strong>
                                        <br><small class="text-muted">Member since {{ \Carbon\Carbon::parse($participant->created_at)->format('M Y') }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $participant->email }}</td>
                            <td>{{ $participant->enrollment_id }}</td>
                            <td>{{ $participant->department }}</td>
                            <td>
                                <span class="badge bg-primary">
                                    {{ $participant->registrations()->count() }} events
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-success">Active</span>
                            </td>
                            <td>
                                <!-- View Profile Button -->
                                <button type="button" class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#profileModal{{ $participant->id }}">
                                    <i class="fas fa-user"></i> View Profile
                                </button>
                                <!-- Delete Button -->
                                <form action="{{ route('admin.participants.delete', $participant->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this participant?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Profile Modal -->
                        <div class="modal fade" id="profileModal{{ $participant->id }}" tabindex="-1" aria-labelledby="profileModalLabel{{ $participant->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="profileModalLabel{{ $participant->id }}">Participant Profile</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="text-center mb-3">
                                            <img src="{{ $participant->profile_image ?? 'https://ui-avatars.com/api/?name='.urlencode($participant->name) }}" class="rounded-circle" width="80" height="80">
                                            <h5 class="mt-2">{{ $participant->name }}</h5>
                                            <small class="text-muted">Member since {{ \Carbon\Carbon::parse($participant->created_at)->format('M Y') }}</small>
                                        </div>
                                        <p><strong>Email:</strong> {{ $participant->email }}</p>
                                        <p><strong>Enrollment ID:</strong> {{ $participant->enrollment_id }}</p>
                                        <p><strong>Department:</strong> {{ $participant->department }}</p>
                                        <p><strong>Events Joined:</strong> {{ $participant->registrations()->count() }}</p>
                                        <p><strong>Status:</strong> <span class="badge bg-success">Active</span></p>
                                        <!-- Add more fields if needed -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End Profile Modal -->
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">No participants found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <!-- Pagination Links -->
        <div class="mt-3">
            {{ $participants->links() }}
        </div>
    </div>
</div>

<!-- Add Participant Modal -->
<div class="modal fade" id="addParticipantModal" tabindex="-1" aria-labelledby="addParticipantModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('admin.participants.add') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addParticipantModalLabel">Add Participant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    @error('password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                    <div class="mb-3">
                        <label>Enrollment ID</label>
                        <input type="text" name="enrollment_id" class="form-control" required>
                    </div>
                    @error('enrollment_id')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                    <div class="mb-3">
                        <label>Department</label>
                        <input type="text" name="department" class="form-control" required>
                    </div>
                    @error('department')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                    <input type="hidden" name="role" value="participant">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-accent">Add Participant</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- AJAX Live Search Script (pagination ke sath use nahi hota, server side search prefer karein) -->
<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    let query = this.value;
    fetch("{{ route('admin.participants.search') }}?q=" + query)
        .then(response => response.json())
        .then(data => {
            let tbody = document.getElementById('participantsBody');
            tbody.innerHTML = '';
            if(data.length === 0){
                tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">No participants found.</td></tr>';
            } else {
                data.forEach(function(participant){
                    tbody.innerHTML += `
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="${participant.profile_image ?? 'https://ui-avatars.com/api/?name=' + encodeURIComponent(participant.name)}" class="rounded-circle me-3" width="40" height="40">
                                    <div>
                                        <strong>${participant.name}</strong>
                                        <br><small class="text-muted">Member since ${participant.member_since}</small>
                                    </div>
                                </div>
                            </td>
                            <td>${participant.email}</td>
                            <td>${participant.enrollment_id}</td>
                            <td>${participant.department}</td>
                            <td><span class="badge bg-primary">${participant.events_joined} events</span></td>
                            <td><span class="badge bg-success">Active</span></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-info me-1" data-bs-toggle="modal" data-bs-target="#profileModal${participant.id}">
                                    <i class="fas fa-user"></i> View Profile
                                </button>
                                <form action="/admin/participants/delete/${participant.id}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this participant?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    `;
                });
            }
        });
});
</script>
@endsection
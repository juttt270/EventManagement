@extends('Layout.organizers')

@section('content')
<div class="container-fluid siding" id="close_side">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 p-3 text-white w-50 rounded" style="background-color: #f23138;">Media Moderation</h1>
        <div>
            <button class="btn btn-sm btn-accent text-white" data-bs-toggle="modal" data-bs-target="#uploadModal" style="background-color: #f23138;">
                <i class="fas fa-upload me-1"></i> Upload Media
            </button>
        </div>
    </div>

    <!-- Upload Modal -->
    <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" action="{{ route('organizer.media.upload') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadModalLabel">Upload Media</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="file" class="form-label">Select File</label>
                        <input type="file" class="form-control" name="file" required>
                    </div>
                    <div class="mb-3">
                        <label for="caption" class="form-label">Caption</label>
                        <input type="text" class="form-control" name="caption" maxlength="255">
                    </div>
                    <div class="mb-3">
                        <label for="event_id" class="form-label">Select Event</label>
                        <select class="form-select" name="event_id" required>
                            <option value="">Select Event</option>
                            @foreach ($events as $event)
                                <option value="{{ $event->id }}">{{ $event->title }} ({{ $event->category }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-accent">Upload</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Success/Error Message -->
    <div class="row justify-content-center">
        <div class="col-md-6 col-12">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    </div>

    <!-- Category Filter -->
    <div class="row mb-3">
        <div class="col-md-4">
            <select id="categoryFilter" class="form-select">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}">{{ $cat }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Media Gallery -->
    <div class="row g-4" id="mediaGallery">
        @forelse($media as $item)
            <div class="col-lg-3 col-md-4 col-sm-6 media-row" data-category="{{ $item->event->category ?? '' }}">
                <div class="media-item position-relative">
                    @if(Str::startsWith($item->file_type, 'image'))
                        <img src="{{ asset('storage/' . $item->file_url) }}" alt="Media" class="img-fluid">
                    @elseif(Str::startsWith($item->file_type, 'video'))
                        <video src="{{ asset('storage/' . $item->file_url) }}" controls class="img-fluid"></video>
                    @else
                        <a href="{{ asset('storage/' . $item->file_url) }}" target="_blank" class="btn btn-outline-primary w-100">View File</a>
                    @endif
                    <div class="media-overlay mt-2">
                        <form action="{{ route('organizer.media.delete', $item->id) }}" method="POST" onsubmit="return confirm('Delete this media?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                        </form>
                        <small class="d-block mt-2 text-white text-center">{{ $item->caption }}</small>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-muted">No media found.</div>
        @endforelse
    </div>
</div>

<script>
document.getElementById('categoryFilter').addEventListener('change', function() {
    let cat = this.value;
    document.querySelectorAll('.media-row').forEach(function(row){
        if(cat === '' || row.dataset.category === cat){
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>
@endsection
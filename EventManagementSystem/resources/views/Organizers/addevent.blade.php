@extends('Layout.organizers')

@section('content')

<div class="event-card container-fluid siding" id="side-close">
    <h3 class="text-center mb-4 title text-white p-2 rounded" style="background-color: #f82249">Create Event</h3>
    {{-- Show success or error messages --}}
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

    <form action="{{ url('/addevent') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <label for="eventTitle" class="form-label">Event Title</label>
                <input type="text" class="form-control" id="eventTitle" name="title" placeholder="Enter event title" value="{{ old('title') }}">
            </div>
            @error('title')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <div class="col-12">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="4" placeholder="Describe your event">{{ old('description') }}</textarea>
            </div>
            @error('description')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <div class="col-12">
                <label for="category" class="form-label">Category</label>
                <select class="form-select" id="category" name="category">
                    <option value="" disabled {{ old('category') ? '' : 'selected' }}>Select category</option>
                    <option value="Cultural" {{ old('category') == 'Cultural' ? 'selected' : '' }}>Cultural</option>
                    <option value="Technical" {{ old('category') == 'Technical' ? 'selected' : '' }}>Technical</option>
                    <option value="Sports" {{ old('category') == 'Sports' ? 'selected' : '' }}>Sports</option>
                    <option value="Workshop" {{ old('category') == 'Workshop' ? 'selected' : '' }}>Workshop</option>
                    <option value="Other" {{ old('category') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>
            @error('category')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <div class="col-12">
                <label for="venue" class="form-label">Venue</label>
                <input type="text" class="form-control" id="venue" name="venue" placeholder="Enter event venue" value="{{ old('venue') }}">
            </div>
            @error('venue')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <div class="col-12">
                <label for="date" class="form-label">Date</label>
                <input type="date" class="form-control" id="date" name="date" value="{{ old('date') }}">
            </div>
            @error('date')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <div class="col-12">
                <label for="time" class="form-label">Time</label>
                <input type="time" class="form-control" id="time" name="time" value="{{ old('time') }}">
            </div>
            @error('time')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <div class="col-12">
                <label for="maxParticipants" class="form-label">Maximum Participants</label>
                <input type="number" class="form-control" id="maxParticipants" name="max_participants" placeholder="Enter max participants" min="1"  value="{{ old('max_participants') }}">
            </div>
            @error('max_participants')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <div class="col-12">
                <label for="bannerImage" class="form-label">Upload Banner Image</label>
                <input type="file" class="form-control" id="bannerImage" name="banner_image" accept="image/*">
            </div>
            @error('banner_image')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <div class="col-12 d-flex justify-content-end gap-2 mt-4">
                <a href="{{ url('/manageevent') }}" 
                   class="btn btn-outline-primary" 
                   style="border-color:#f82249; color:#f82249;"
                   onmouseover="this.style.backgroundColor='#f82249'; this.style.color='white';"
                   onmouseout="this.style.backgroundColor='transparent'; this.style.color='#f82249';">
                    Cancel
                </a>
                <button type="submit" 
                        class="btn btn-primary" 
                        style="background-color:#f82249; border-color:#f82249;">
                    Create Event
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
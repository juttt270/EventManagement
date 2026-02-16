{{-- filepath: resources/views/Participant/feedback.blade.php --}}
@extends('Layout.participant')

@section('content')
<div class="container-fluid siding" id="close_side">
<div class="container mt-4">
  <div class="card shadow rounded-3">
    <div class="card-body">
      <h4 class="mb-4 border-bottom pb-2 text-center" style="color:#f82249; font-weight:600;">Submit Your Feedback</h4>
      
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
      <form action="{{ route('participant.feedback.submit') }}" method="POST">
        @csrf
        <!-- Event Name -->
        <div class="mb-3">
          <label for="eventName" class="form-label fw-semibold">Event Name</label>
          <select class="form-select" id="eventName" name="eventid" required>
            <option value="">Select Event</option>
            @foreach($events as $event)
              <option value="{{ $event->id }}">{{ $event->title }}</option>
            @endforeach
          </select>
        </div>
        @error('eventid')
          <span class="text-danger">{{ $message }}</span>
        @enderror

        <!-- Rating -->
        <div class="mb-3">
          <label class="form-label fw-semibold">Rating</label>
          <div class="d-flex gap-2">
            @for($i=1; $i<=5; $i++)
              <input type="radio" class="btn-check" name="rating" id="star{{ $i }}" value="{{ $i }}" autocomplete="off" required>
              <label class="btn btn-outline-warning" for="star{{ $i }}">{{ str_repeat('⭐', $i) }}</label>
            @endfor
          </div>
        </div>
        @error('rating')
          <span class="text-danger">{{ $message }}</span>
        @enderror

        <!-- Feedback -->
        <div class="mb-3">
          <label for="feedback" class="form-label fw-semibold">Your Feedback</label>
          <textarea class="form-control" id="feedback" name="review" rows="4" placeholder="Write your feedback here..." required></textarea>
        </div>
        @error('review')
          <span class="text-danger">{{ $message }}</span>
        @enderror

        <!-- Submit Button -->
        <div class="text-end">
          <button type="submit" class="btn btn-danger px-4 shadow-sm">
            Submit Feedback
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="container mt-4">
  <div class="card shadow rounded-3">
    <div class="card-body">
      <h4 class="mb-3 border-bottom pb-2 text-center" style="color:#f82249; font-weight:600;">Your Event Reviews</h4>

      <div class="table-responsive">
        <table class="table align-middle table-striped">
          <thead class="border">
            <tr>
              <th scope="col">Event Name</th>
              <th scope="col">Reviewer</th>
              <th scope="col">Rating</th>
              <th scope="col">Review</th>
              <th scope="col">Admin Reply</th>
              <th scope="col">Date</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse($feedbacks as $feedback)
              <tr>
                <td>{{ $feedback->event->title ?? 'N/A' }}</td>
                <td>{{ $feedback->student->name ?? 'You' }}</td>
                <td>
                  {!! str_repeat('⭐', $feedback->rating) !!}
                </td>
                <td>{{ $feedback->comments }}</td>
                <td>
                  @if($feedback->admin_reply)
                    <span class="text-success">{{ $feedback->admin_reply }}</span>
                  @else
                    <span class="text-muted">No reply yet</span>
                  @endif
                </td>
                <td>{{ \Carbon\Carbon::parse($feedback->created_at)->format('M d, Y') }}</td>
                <td>
                  <form action="{{ route('participant.feedback.delete', $feedback->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this review?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center text-muted">No reviews found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <!-- Pagination -->
      <div class="mt-3">
        {{ $feedbacks->links() }}
      </div>
    </div>
  </div>
</div>
</div>
@endsection
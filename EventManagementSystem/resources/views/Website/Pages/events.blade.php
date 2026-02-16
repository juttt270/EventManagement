@extends('Layout.website')
@section('content')
    <!-- Hero Section -->
    <section class="hero-section"
        style="background: rgba(1, 8, 33, 0.82); margin:0; padding:130px 0; display: flex; align-items: center; justify-content: center;">
        <h1 class="text-white fw-bold" style="font-size:2.5rem; letter-spacing:1px;">Events</h1>
    </section>
    <main class="main">
        <!-- Events List Page -->
        <section class="section py-5">
            <div class="container">
                <!-- Filters -->
                <form class="row mb-4 g-2" method="GET" action="{{ route('website.events') }}">
                    <div class="col-md-3">
                        <select class="form-control" name="department">
                            <option value="">All Departments</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>{{ $dept }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-control" name="type">
                            <option value="">All Types</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ request('type') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="date" class="form-control" name="from" value="{{ request('from') }}" placeholder="From Date">
                    </div>
                    <div class="col-md-2">
                        <input type="date" class="form-control" name="to" value="{{ request('to') }}" placeholder="To Date">
                    </div>
                    <div class="col-md-2">
                        <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search...">
                    </div>
                </form>

                <!-- Featured Event Banner -->
                @if($events->count())
                    <div class="alert alert-info mb-4">
                        <strong>Featured:</strong> {{ $events->first()->title }} is now open for registration!
                    </div>
                @endif
                @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show text-center mt-3" role="alert" style="max-width:400px;margin:auto;">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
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
                <!-- Events Grid -->
                <div class="row">
                    @forelse ($events as $event)
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 shadow-sm rounded-4">
                                @if($event->banner_image)
                                    <img src="{{ asset('storage/'.$event->banner_image) }}"
                                        class="card-img-top rounded-top-4" alt="Event Image" style="max-height:220px;object-fit:cover;">
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title fw-bold" style="color:#f82249;">{{ $event->title }}</h5>
                                    <p class="card-text text-muted">{{ Str::limit($event->description, 80) }}</p>
                                    <span class="badge bg-primary">{{ $event->category }}</span>
                                    <span class="badge bg-success">{{ $event->department }}</span>
                                    <div class="mt-2">
                                        <small class="text-dark"><i class="bi bi-calendar-event me-1"></i>{{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}</small>
                                    </div>
                                </div>
                                <div class="card-footer bg-white border-0">
                                    <button type="button" class="btn btn-outline-accent w-100" data-bs-toggle="modal" data-bs-target="#eventDetailModal{{ $event->id }}">
                                        View Details
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Event Detail Modal -->
                        <div class="modal fade" id="eventDetailModal{{ $event->id }}" tabindex="-1" aria-labelledby="eventDetailModalLabel{{ $event->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content rounded-4">
                                    <div class="modal-header border-0" style="background:#f82249;">
                                        <h5 class="modal-title text-white mx-auto" id="eventDetailModalLabel{{ $event->id }}">{{ $event->title }}</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center py-4">
                                        @if($event->banner_image)
                                            <img src="{{ asset('storage/'.$event->banner_image) }}" class="img-fluid rounded-3 mb-3" style="max-height:200px;object-fit:cover;">
                                        @endif
                                        <div class="mb-3">
                                            <span class="badge bg-primary px-3 py-2" style="font-size:1rem;">{{ $event->category }}</span>
                                            <span class="badge bg-success px-3 py-2" style="font-size:1rem;">{{ $event->department }}</span>
                                        </div>
                                        <p class="lead text-dark mb-3">{{ $event->description }}</p>
                                        <div class="row justify-content-center mb-3">
                                            <div class="col-md-6 text-start">
                                                <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}</p>
                                                <p><strong>Time:</strong> {{ \Carbon\Carbon::parse($event->time)->format('h:i A') }}</p>
                                                <p><strong>Venue:</strong> {{ $event->venue }}</p>
                                                <p><strong>Max Participants:</strong> {{ $event->max_participants }}</p>
                                            </div>
                                        </div>
                                        <hr>
                                        <h5 class="mb-3 fw-bold" style="color:#f82249;">Register for this Event</h5>
                                        <form action="{{ url('/event/register/'.$event->id) }}" method="POST" class="d-flex justify-content-center">
                                            @csrf
                                            <input type="hidden" name="studentid" value="{{ session('LoggedUser') }}">
                                            <button type="submit" class="btn px-4 py-2 rounded-pill text-white" style="background-color:#f82249;">Register</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End Event Detail Modal -->
                    @empty
                        <div class="col-12 text-center text-muted">No events found.</div>
                    @endforelse
                </div>
                <!-- Pagination -->
                <nav class="mt-4">
                    {{ $events->links('pagination::bootstrap-4') }}
                </nav>
            </div>
        </section>
    </main>
    <style>
        .btn-outline-accent {
            border: 2px solid #f82249;
            color: #f82249;
            background: #fff;
            transition: background 0.2s, color 0.2s;
        }
        .btn-outline-accent:hover {
            background: #f82249;
            color: #fff;
        }
        .card:hover {
            box-shadow: 0 8px 24px rgba(248,34,73,0.12);
        }
        .modal-content {
            box-shadow: 0 4px 32px rgba(248,34,73,0.15);
        }
    </style>
@endsection
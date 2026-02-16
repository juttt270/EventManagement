@extends('Layout.website')
@section('content')
    {{-- Hero Section --}}
    <section class="hero-section text-center"
        style="background: rgba(1, 8, 33, 0.82); margin:0; padding:130px 0; display: flex; align-items: center; justify-content: center;">
        <h1 class="text-white fw-bold" style="font-size:2.8rem; letter-spacing:2px;">About Us</h1>
    
    </section>

    
    {{-- Main Content --}}
    <main class="main">
        <section class="section py-5" style="background:#f8f9fc;">
            <div class="container">
                {{-- Intro with Image --}}
                <div class="row align-items-center mb-5">
                    <div class="col-md-6 mb-4 mb-md-0">
                        <img src="https://www.shutterstock.com/image-photo/why-choose-us-businessman-holding-600nw-1431803342.jpg" 
                             alt="About EventSphere" 
                             class="img-fluid rounded-4 shadow">
                    </div>
                    <div class="col-md-6">
                        <h2 class="fw-bold mb-3">About EventSphere</h2>
                        <p class="lead">
                            EventSphere is a centralized, user-friendly platform designed to streamline the management
                            and discovery of college events. Our mission is to connect students, staff, and visitors with the latest
                            happenings on campus, making event participation and organization seamless and engaging.
                        </p>
                        <a href="/events" class="btn btn-primary rounded-pill px-4 mt-3 fw-semibold">Explore Events</a>
                    </div>
                </div>

                {{-- Why + Vision --}}
                <div class="row g-4 mb-5">
                    {{-- Why EventSphere --}}
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm rounded-4">
                            <div class="card-body p-4">
                                <h4 class="fw-bold mb-3">Why EventSphere?</h4>
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-2">
                                        <i class="bi bi-bell-fill text-primary me-2"></i>
                                        Real-time event updates and notifications
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-pencil-square text-success me-2"></i>
                                        Easy online registration and participation
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-images text-danger me-2"></i>
                                        Comprehensive event galleries and feedback
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-person-check-fill text-info me-2"></i>
                                        Role-based access for students, staff, and admins
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-phone-fill text-warning me-2"></i>
                                        Mobile-friendly and accessible design
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    {{-- Our Vision --}}
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm rounded-4">
                            <div class="card-body p-4">
                                <h4 class="fw-bold mb-3">Our Vision</h4>
                                <p class="mb-0">
                                    To foster a vibrant campus community by making event information accessible,
                                    interactive, and engaging for everyone.
                                </p>
                                <img src="https://cdn.etechgs.com/newetech2023/wp-content/uploads/2014/09/vision-what-is-it-why-does-it-matter-1.jpg" 
                                     alt="Our Vision" 
                                     class="img-fluid rounded-3 mt-3 shadow-sm w-100 h-70">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Team Section --}}
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Meet Our Team</h2>
                    <p class="text-muted">The people who make EventSphere possible</p>
                </div>
                <div class="row g-4 text-center">
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-0 shadow-sm rounded-4 p-3">
                            <img src="{{ asset('assets/website/img/Teammates/leader.jpg') }}" 
                                 class="rounded-circle mb-3" width="120" height="120" alt="Team Member" style="object-fit:center;margin:auto;">
                            <h6 class="fw-bold mb-1">Waqas Munir</h6>
                            <p class="text-muted small mb-0">Project Lead</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-0 shadow-sm rounded-4 p-3">
                            <img src="{{ asset('assets/website/img/Teammates/member4.jpg') }}" 
                                 class="rounded-circle mb-3" width="120" height="120" alt="Team Member" style="object-fit:cover;margin:auto;">
                            <h6 class="fw-bold mb-1">Mudassir</h6>
                            <p class="text-muted small mb-0">Developer</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-0 shadow-sm rounded-4 p-3">
                            <img src="{{ asset('assets/website/img/Teammates/member3.jpg') }}" 
                                 class="rounded-circle mb-3" width="120" height="120" alt="Team Member" style="object-fit:cover;margin:auto;">
                            <h6 class="fw-bold mb-1">Daim</h6>
                            <p class="text-muted small mb-0">UI/UX Designer</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-0 shadow-sm rounded-4 p-3">
                            <img src="{{ asset('assets/website/img/Teammates/member1.jpg') }}" 
                                 class="rounded-circle mb-3" width="120" height="120" alt="Team Member" style="object-fit:cover;margin:auto;">
                            <h6 class="fw-bold mb-1">Atiba Ayuob</h6>
                            <p class="text-muted small mb-0">Database Administrator</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-0 shadow-sm rounded-4 p-3">
                            <img src="{{ asset('assets/website/img/Teammates/member2.jpg') }}" 
                                 class="rounded-circle mb-3" width="120" height="120" alt="Team Member" style="object-fit:cover;margin:auto;">
                            <h6 class="fw-bold mb-1">Alvis Smith</h6>
                            <p class="text-muted small mb-0">Coordinator</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="card border-0 shadow-sm rounded-4 p-3">
                            <img src="{{ asset('assets/website/img/Teammates/member5.jpg') }}" 
                                 class="rounded-circle mb-3" width="120" height="120" alt="Team Member" style="object-fit:cover;margin:auto;">
                            <h6 class="fw-bold mb-1">Umer Altaf</h6>
                            <p class="text-muted small mb-0">Document Specialist</p>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>
@endsection

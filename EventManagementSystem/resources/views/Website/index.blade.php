@extends('Layout.website')

@section('content')
<style>
@keyframes fadeUp {
  from {opacity: 0; transform: translateY(30px);}
  to {opacity: 1; transform: translateY(0);}
}
@keyframes zoomIn {
  from {opacity: 0; transform: scale(0.8);}
  to {opacity: 1; transform: scale(1);}
}

.hidden {opacity:0;}
.fade-up {animation: fadeUp 1s ease forwards;}
.zoom-in {animation: zoomIn 1s ease forwards;}
</style>
    <main class="main">


        <!-- Hero Section -->
        <section id="hero" class="hero section dark-background">
            <img src="{{ asset('assets/website/img/hero-bg.jpg') }}" alt="EventSphere Hero Background" data-aos="fade-in"
                class="img-fluid w-100" style="max-height: 600px; object-fit: cover;">
            <div class="container d-flex flex-column align-items-center text-center mt-auto py-5">
                <h2 data-aos="fade-up" data-aos-delay="100" class="display-4 fw-bold text-white mb-3">Welcome to <span
                        style="color: #f82249;">EventSphere</span></h2>
                <p data-aos="fade-up" data-aos-delay="200" class="lead text-light mb-4">EventSphere is your one-stop portal for all college events.<br> Discover, participate, and make memories with us!</p>
                <div data-aos="fade-up" data-aos-delay="300">
                    <a href="https://youtu.be/QNGpid8dFXw?si=A_rmqw5HEANLm8Sm" class="btn btn-lg shadow rounded-pill px-4 py-2"
                        style="background: #f82249; color: #fff;">Watch Promo</a>
                </div>
            </div>
            <div class="about-info mt-auto position-relative bg-dark bg-opacity-75 py-4">
                <div class="container position-relative" data-aos="fade-up">
                    <div class="row text-light">
                        <div class="col-lg-6 mb-3 mb-lg-0">
                            <h2 class="h4" style="color: #f82249;">About The Event</h2>
                            <p>EventSphere brings together industry leaders, innovators, and enthusiasts for three days of
                                insightful talks, networking, and hands-on workshops. Join us to experience the future of
                                events, marketing, and technology in a vibrant, collaborative environment.</p>
                        </div>
                        <div class="col-lg-3 mb-3 mb-lg-0">
                            <h3 class="h5" style="color: #f82249;">Where</h3>
                            <p>Downtown Conference Center, New York</p>
                        </div>
                        <div class="col-lg-3">
                            <h3 class="h5" style="color: #f82249;">When</h3>
                            <p>Monday to Wednesday<br>10-12 December</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- /Hero Section -->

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
<!-- Featured Events Section (Upgraded Theme) -->
<section id="featured-events" class="section" style="background: linear-gradient(135deg, #fff 70%, #f82249 100%); padding: 60px 0;">
    <div class="container">
        <div class="section-title text-center mb-5" data-aos="fade-up">
            <h2 class="fw-bold display-5" style="color: #f82249; letter-spacing:1px;">Upcoming Events</h2>
            <p class="text-muted fs-5">Explore our featured events and book your spot today!</p>
        </div>
        <div class="row justify-content-center">
            @foreach($topEvents as $event)
                <div class="col-lg-4 col-md-6 mb-4 d-flex align-items-stretch">
                    <div class="card shadow-lg border-0 rounded-4 w-100 h-100" style="transition:box-shadow 0.3s;">
                        @if($event->banner_image)
                            <img src="{{ asset('storage/'.$event->banner_image) }}" class="card-img-top rounded-top-4" alt="Event Banner" style="max-height:220px;object-fit:cover;">
                        @endif
                        <div class="card-body d-flex flex-column justify-content-between text-center">
                            <h5 class="card-title fw-bold mb-2" style="color:#f82249;">{{ $event->title }}</h5>
                            <p class="card-text text-muted mb-2">{{ Str::limit($event->description, 80) }}</p>
                            <span class="badge mb-2" style="font-size:1rem;background-color:#f82249;">{{ $event->category }}</span>
                            <div class="mb-2">
                                <small class="text-dark"><i class="bi bi-calendar-event me-1"></i>{{ \Carbon\Carbon::parse($event->date)->format('M d, Y') }}</small>
                            </div>
                            <button type="button" class="btn btn-outline-accent rounded-pill px-4 py-2 mt-2 mx-auto" data-bs-toggle="modal" data-bs-target="#eventDetailModal{{ $event->id }}">
                                <i class="bi bi-eye me-1"></i> View Details
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Event Detail Modal (Upgraded Theme) -->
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
                                    <span class="badge px-3 py-2" style="font-size:1rem;background: #f82249;">{{ $event->category }}</span>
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
                                    <button type="submit" class="btn px-4 py-2 rounded-pill text-white" style="background-color: #f82249;">Register</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Event Detail Modal -->
            @endforeach
            <div class="text-center mt-4">
                    <a href="/events" class="btn btn-lg px-5"
                        style="background: #f82249; color: #fff; border-radius: 30px;">View More Events</a>
                </div>
        </div>
    </div>
</section>
<!-- /Featured Events Section -->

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

<!-- Gallery Section (Slider) -->
<section id="gallery" class="gallery section">
    <div class="container section-title" data-aos="fade-up">
        <h2>Gallery</h2>
        <p>A glimpse into our past events and memorable moments.</p>
    </div>
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="swiper init-swiper">
            <script type="application/json" class="swiper-config">
            {
                "loop": true,
                "speed": 600,
                "autoplay": {
                    "delay": 5000
                },
                "slidesPerView": "auto",
                "centeredSlides": true,
                "pagination": {
                    "el": ".swiper-pagination",
                    "type": "bullets",
                    "clickable": true
                },
                "breakpoints": {
                    "320": {
                        "slidesPerView": 1,
                        "spaceBetween": 0
                    },
                    "768": {
                        "slidesPerView": 3,
                        "spaceBetween": 20
                    },
                    "1200": {
                        "slidesPerView": 5,
                        "spaceBetween": 20
                    }
                }
            }
            </script>
            <div class="swiper-wrapper align-items-center">
                @foreach($galleryImages as $img)
                    <div class="swiper-slide">
                        <a class="glightbox" data-gallery="images-gallery"
                            href="{{ asset('storage/' . $img->file_url) }}">
                            <img src="{{ asset('storage/' . $img->file_url) }}" class="img-fluid"
                                alt="Gallery Image">
                        </a>
                    </div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
        </div>
        <div class="text-center mt-4">
            <a href="/gallery" class="btn btn-lg px-5"
                style="background: #f82249; color: #fff; border-radius: 30px;">View More in Gallery</a>
        </div>
    </div>
</section>
<!-- /Gallery Section -->

        {{-- ========== About Us Section ========== --}}
<section class="py-5" style="background: linear-gradient(135deg, #fff 70%, #f82249 100%);">
    <div class="container text-center">
        <h2 class="fw-bold mb-4 hidden" data-anim="fade-up" style="color: #f82249;">About Our Event Portal</h2>
        <p class="text-muted mb-5 hidden" style="max-width: 700px; margin: auto; font-size: 1.15rem;" data-anim="fade-up">
            Our College Event Management System makes it easy for students to explore, 
            register, and participate in events. From cultural fests to technical workshops, 
            everything is organized in one place.
        </p>
        <div class="row g-4">
            <div class="col-md-4 hidden" data-anim="zoom-in">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100" style="background: #f9f9f9;">
                    <div class="fs-1 mb-3" style="color: #f82249;">⚡</div>
                    <h5 class="fw-bold" style="color: #222;">Easy Event Registration</h5>
                    <p class="text-muted">Sign up for events in just a few clicks.</p>
                </div>
            </div>
            <div class="col-md-4 hidden" data-anim="zoom-in">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100" style="background: #f9f9f9;">
                    <div class="fs-1 mb-3" style="color: #28a745;">📅</div>
                    <h5 class="fw-bold" style="color: #222;">Event Calendar</h5>
                    <p class="text-muted">Stay updated with upcoming events and schedules.</p>
                </div>
            </div>
            <div class="col-md-4 hidden" data-anim="zoom-in">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100" style="background: #f9f9f9;">
                    <div class="fs-1 mb-3" style="color: #f82249;">🎉</div>
                    <h5 class="fw-bold" style="color: #222;">Enjoy College Life</h5>
                    <p class="text-muted">Participate in events, make memories, and have fun.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- /About Us Section -->

<!-- Feedbacks Section (Dynamic, Slider, Theme Matched) -->
<!-- Feedbacks Section (Bootstrap Carousel, Theme Matched) -->
<section class="py-5" style="background: linear-gradient(135deg, #f8f9fa, #eef2f7);">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold display-6" style="color:#f82249;">Student Feedbacks</h2>
            <p class="text-muted">Here’s what our participants say about their experience</p>
        </div>

        <div id="feedbackCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach($feedbacks->chunk(2) as $chunkIndex => $chunk)
                    <div class="carousel-item {{ $chunkIndex == 0 ? 'active' : '' }}">
                        <div class="row justify-content-center">
                            @foreach($chunk as $feedback)
                                <div class="col-md-6 d-flex justify-content-center">
                                    <div class="card feedback-card shadow-lg border-0 rounded-4 mb-4" style="width:500px;">
                                        <div class="card-body text-center p-4">
                                            <div class="mb-3 fs-4 text-warning">
                                                @for($i=1; $i<=5; $i++)
                                                    @if($i <= $feedback->rating)
                                                        ⭐
                                                    @else
                                                        ☆
                                                    @endif
                                                @endfor
                                            </div>
                                            <p class="lead fst-italic text-dark mb-4">
                                                "{{ $feedback->comments }}"
                                            </p>
                                            <h5 class="fw-bold mb-0">{{ $feedback->name }}</h5>
                                            <small class="text-muted">Event: {{ $feedback->event->title ?? 'N/A' }} • {{ \Carbon\Carbon::parse($feedback->created_at)->format('Y-m-d') }}</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#feedbackCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon rounded" aria-hidden="true" style="background:#f82249;"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#feedbackCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon rounded" aria-hidden="true" style="background:#f82249;"></span>
                <span class="visually-hidden">Next</span>
            </button>
            <div class="carousel-indicators">
                @foreach($feedbacks->chunk(2) as $chunkIndex => $chunk)
                    <button type="button" data-bs-target="#feedbackCarousel" data-bs-slide-to="{{ $chunkIndex }}" class="{{ $chunkIndex == 0 ? 'active' : '' }}" aria-current="{{ $chunkIndex == 0 ? 'true' : 'false' }}" aria-label="Slide {{ $chunkIndex + 1 }}"></button>
                @endforeach
            </div>
        </div>
    </div>
</section>

<style>
.feedback-card {
    width: 500px;
    transition: transform 0.4s ease, opacity 0.4s ease;
}
.carousel-indicators [data-bs-target] {
    background-color: #f82249;
}
</style>


        <!-- Contact Section -->
        <section id="contact" class="contact section">
            <div class="container section-title" data-aos="fade-up">
                <h2>Contact</h2>
                <p>Get in touch for any queries or information.</p>
            </div>
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row gy-4">
                    <div class="col-lg-6">
                        <div class="info-item d-flex flex-column justify-content-center align-items-center"
                            data-aos="fade-up" data-aos-delay="200">
                            <i class="bi bi-geo-alt"></i>
                            <h3>Address</h3>
                            <p>Aptect Learning Shahrah-e-Faisal</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="info-item d-flex flex-column justify-content-center align-items-center"
                            data-aos="fade-up" data-aos-delay="300">
                            <i class="bi bi-telephone"></i>
                            <h3>Call Us</h3>
                            <p>+1 5589 55488 55</p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="info-item d-flex flex-column justify-content-center align-items-center"
                            data-aos="fade-up" data-aos-delay="400">
                            <i class="bi bi-envelope"></i>
                            <h3>Email Us</h3>
                            <p>Aptect@example.com</p>
                        </div>
                    </div>
                </div>
                <div class="row gy-4 mt-1">
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="300">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.0170064238437!2d67.07182317529666!3d24.863268745145465!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33ea3db108f41%3A0x42acc4507358b160!2sAptech%20Learning%2C%20Shahrah%20e%20Faisal%20Center!5e0!3m2!1sen!2s!4v1757755841820!5m2!1sen!2s"
                            frameborder="0" style="border:0; width: 100%; height: 400px;"
                            allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <div class="col-lg-6">
                        <form action="{{ route('contact.store') }}" method="POST" data-aos="fade-up" data-aos-delay="400">
    @csrf
    <div class="row gy-4">
        <div class="col-md-6">
            <input type="text" name="name" class="form-control" placeholder="Your Name" required>
        </div>
        <div class="col-md-6">
            <input type="email" class="form-control" name="email" placeholder="Your Email" required>
        </div>
        <div class="col-md-12">
            <input type="text" class="form-control" name="subject" placeholder="Subject" required>
        </div>
        <div class="col-md-12">
            <textarea class="form-control" name="message" rows="6" placeholder="Message" required></textarea>
        </div>
        <div class="col-md-12 text-center">
            <button type="submit" class="btn px-4 text-white" style="background-color: #f82249">Send Message</button>
        </div>
    </div>
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
</form>
                        {{-- <form action="#" method="post" class="php-email-form"
                            data-aos="fade-up" data-aos-delay="400">
                            <div class="row gy-4">
                                <div class="col-md-6">
                                    <input type="text" name="name" class="form-control"
                                        placeholder="Your Name" required="">
                                </div>
                                <div class="col-md-6 ">
                                    <input type="email" class="form-control" name="email"
                                        placeholder="Your Email" required="">
                                </div>
                                <div class="col-md-12">
                                    <input type="text" class="form-control" name="subject"
                                        placeholder="Subject" required="">
                                </div>
                                <div class="col-md-12">
                                    <textarea class="form-control" name="message" rows="6" placeholder="Message" required=""></textarea>
                                </div>
                                <div class="col-md-12 text-center">
                                    <button type="submit" class="btn btn-primary px-4">Send Message</button>
                                </div>
                            </div>
                        </form> --}}
                    </div>
                </div>
            </div>
        </section>
        
        <main class="main">
    <section class="section py-5" style="background: #f8f9fc;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold display-6">Frequently Asked Questions</h2>
                <p class="text-muted">Find quick answers to the most common questions below</p>
            </div>

            <div class="accordion accordion-flush shadow-sm rounded-4 overflow-hidden" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            <i class="bi bi-question-circle me-2 text-primary"></i> How do I register for an event?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show"
                        aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            Go to the event details page, fill out the registration form, and submit. You will receive a
                            confirmation email.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            <i class="bi bi-calendar-event me-2 text-success"></i> Can I view past events?
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse"
                        aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            Yes, you can browse all past events from the events page and view their details, galleries,
                            and feedback.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            <i class="bi bi-people-fill me-2 text-warning"></i> Who can organize events?
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse"
                        aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            Only authorized staff members can organize and publish events. Admins approve all new events
                            before they go live.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingFour">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            <i class="bi bi-file-earmark-arrow-down me-2 text-danger"></i> How do I download my certificate?
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse"
                        aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-muted">
                            After attending an event, log in and go to your profile to download your certificate (if
                            available).
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

    
<script>
document.addEventListener("DOMContentLoaded", () => {
    const elements = document.querySelectorAll("[data-anim]");
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if(entry.isIntersecting){
                const el = entry.target;
                el.classList.remove("hidden");
                el.classList.add(el.dataset.anim);
                observer.unobserve(el);
            }
        });
    }, {threshold: 0.2});

    elements.forEach(el => observer.observe(el));
});
</script>
@endsection


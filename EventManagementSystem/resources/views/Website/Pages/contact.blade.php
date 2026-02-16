@extends('Layout.website')
@section('content')
    <section class="hero-section bg-dark text-white d-flex align-items-center justify-content-center"
        style="background: rgba(1, 8, 33, 0.82); margin:0; padding:130px 0; display: flex; align-items: center; justify-content: center;">
        <h1 class=" text-white fw-bold" style="font-size:2.5rem; letter-spacing:1px;">Contact Us</h1>
    </section>

    <main class="main">
        <section class="section py-5">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Get in Touch</h2>
                    <p class="text-muted">We’d love to hear from you. Send us a message or reach us via the details below.</p>
                </div>

                
                <div class="row g-4">
                    <!-- Contact Form -->
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm h-100">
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
                            <div class="card-body p-4">
                                <h5 class="mb-4 fw-semibold">Send Message</h5>
                           
                                <form action="{{ route('contact.store') }}" method="POST"  data-aos="fade-up" data-aos-delay="400">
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
           <button type="submit" class="btn px-4" style="background-color: #f82249; color: #fff;"
    @if(!session('LoggedUser')) disabled @endif>
    Send Message
</button>
        </div>
    </div>
</form>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="col-lg-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <h5 class="mb-4 fw-semibold">Our Office</h5>
                                <p><i class="bi bi-geo-alt text-primary me-2"></i>Aptect Learning Shahrah-e-Faisal</p>
                                <p><i class="bi bi-telephone text-primary me-2"></i> +1 5589 55488 55</p>
                                <p><i class="bi bi-envelope text-primary me-2"></i> aptect@example.com</p>

                                <h5 class="mt-4 fw-semibold">Follow Us</h5>
                                <div class="d-flex gap-3 fs-5">
                                    <a href="#" class="text-muted"><i class="bi bi-facebook"></i></a>
                                    <a href="#" class="text-muted"><i class="bi bi-twitter-x"></i></a>
                                    <a href="#" class="text-muted"><i class="bi bi-instagram"></i></a>
                                    <a href="#" class="text-muted"><i class="bi bi-linkedin"></i></a>
                                </div>

                                <div class="mt-4">
                                    <iframe
                                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3620.0170064238437!2d67.07182317529666!3d24.863268745145465!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33ea3db108f41%3A0x42acc4507358b160!2sAptech%20Learning%2C%20Shahrah%20e%20Faisal%20Center!5e0!3m2!1sen!2s!4v1757755841820!5m2!1sen!2s"
                                        width="100%" height="200" style="border:0; border-radius:8px;" allowfullscreen=""
                                        loading="lazy"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </main>
@endsection

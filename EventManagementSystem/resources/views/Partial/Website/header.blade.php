<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Home EventSphere</title>
    <meta name="description"
        content="EventSphere is a dynamic platform for colleges and universities to manage, organize, and participate in events. Students can register for events, staff can organize, and admins have full control. Discover past, ongoing, and upcoming events easily.">
    <meta name="keywords"
        content="EventSphere, college events, university events, student registration, event management, staff organizer, admin control, upcoming events, ongoing events, past events, campus activities, event portal">

    <!-- Favicons -->
    <link href="{{ asset('assets/website/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('assets/website/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <!-- Add this in your <head> section -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="{{ asset('assets/website/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/website/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/website/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/website/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/website/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">



    <!-- Main CSS File -->
    <link href="{{ asset('assets/website/css/main.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/website/chart.css') }}" rel="stylesheet">
</head>

<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

        <a href="/" class="logo d-flex align-items-center me-auto"
            style="font-size:2rem; font-weight:bold; color:#f82249; letter-spacing:1px; text-decoration:none;">
            <span class="sitename text-white" style="font-family: 'Montserrat', sans-serif; font-weight:700;">
                <i class="fa-solid fa-location-dot"
                    style="color: #e60000; margin-bottom:9px; font-size:1.3em; vertical-align:middle;"></i>
                EventSphere
            </span>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="/">Home</a></li>
                <li class="dropdown">
                    <a href="{{ route('website.events') }}"><span>Events</span> <i
                            class="bi bi-chevron-down toggle-dropdown"></i></a>
                    <ul>
                        @foreach ($eventCategories as $cat)
                            <li>
                                <a href="{{ route('website.events', ['type' => $cat]) }}">{{ ucfirst($cat) }}</a>
                            </li>
                        @endforeach
                    </ul>
                </li>
                <li><a href="{{ route('website.gallery') }}">Gallery</a></li>
                <li><a href="{{ route('website.about') }}">About</a></li>
                <li><a href="/contact">Contact</a></li>
                <li><a href="{{ route('website.sitemap') }}">Sitemap</a></li>

                @if (session('LoggedUser'))
                    <li class="dropdown">
                        <a href="#"><span>{{ session('UserName') }}</span> <i
                                class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            @php
                                $role = session('UserRole');
                            @endphp
                            @if ($role === 'admin')
                                <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            @elseif($role === 'organizer')
                                <li><a href="{{ route('organizer.dashboard') }}">Dashboard</a></li>
                            @else
                                <li><a href="{{ route('participant.dashboard') }}">Dashboard</a></li>
                            @endif
                            <li><a href="/logout">Logout</a></li>
                        </ul>
                    </li>
                @else
                    <li class="dropdown"><a href="#"><span>Account</span> <i
                                class="bi bi-chevron-down toggle-dropdown"></i></a>
                        <ul>
                            <li><a href="/login">Login</a></li>
                            <li><a href="/register">Register</a></li>
                        </ul>
                    </li>
                @endif
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <a class="cta-btn d-none d-sm-block" href="/events">Register Event</a>

    </div>
</header>
</body>

</html>

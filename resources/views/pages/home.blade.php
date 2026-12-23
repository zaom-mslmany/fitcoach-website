@extends('layouts.app')

@section('title', 'Fitness Coach | Home')

@section('content')

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="#home">
            FIT<span>COACH</span>
        </a>

        <!-- Mobile Menu Button -->
        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarMenu"
            aria-controls="navbarMenu"
            aria-expanded="false"
            aria-label="Toggle navigation"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar Links -->
        <div class="collapse navbar-collapse" id="navbarMenu">

            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="#home">Home</a>
                <a class="nav-link" href="#about">About</a>
                <a class="nav-link" href="#programs">Programs</a>
                <a class="nav-link" href="#videos">Videos</a>
                <a class="nav-link" href="#why-me">Why Choose Me</a>
                <a class="nav-link" href="#contact">Contact</a>
            </div>

        </div>

    </div>
</nav>

<section class="hero" id="home">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-6">
                <p class="hero-subtitle">PERSONAL FITNESS COACH</p>

                <h1>
                    BUILD YOUR <span>BEST</span> VERSION
                </h1>

                <p class="hero-text">
                    Transform your body, build strength,
                    and achieve your fitness goals with
                    professional training programs.
                </p>

                <a href="#programs" class="btn btn-orange">
                    Explore Programs
                </a>

                <a href="#contact" class="btn btn-outline-light ms-2">
                    Contact Me
                </a>
            </div>

            <div class="col-lg-6 text-center">
            <img src="{{ asset('images/coach.jpg') }}" alt="Fitness Coach"class="hero-image">
            </div>

        </div>
    </div>
</section>

<section class="about-section" id="about">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-5">
                <div class="about-image-wrapper">
                    <img
                        src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?w=800"
                        alt="Male Fitness Coach"
                        class="about-image"
                    >
                </div>
            </div>

            <div class="col-lg-7">
                <p class="section-subtitle">ABOUT ME</p>

                <h2 class="section-title">
                    MORE THAN JUST <span>TRAINING</span>
                </h2>

                <p class="about-text">
                    Fitness is more than lifting weights.
                    It's about building discipline, confidence,
                    and a stronger version of yourself.
                </p>

                <p class="about-text">
                    My goal is to help you achieve your fitness
                    goals through personalized training plans,
                    proper guidance, and continuous support.
                </p>

                <div class="row mt-4">
                    <div class="col-6">
                        <h3 class="about-number">01</h3>
                        <p class="about-label">Personal Training</p>
                    </div>

                    <div class="col-6">
                        <h3 class="about-number">02</h3>
                        <p class="about-label">Fitness Guidance</p>
                    </div>
                </div>

                <a href="#contact" class="btn btn-orange mt-3">
                    Work With Me
                </a>
            </div>

        </div>
    </div>
</section>


      <!-- Training Programs Section -->

<section class="programs-section" id="programs">
    <div class="container">

        <div class="text-center mb-5">
            <p class="section-subtitle">WHAT I OFFER</p>
            <h2 class="section-title">
                MY TRAINING <span>PROGRAMS</span>
            </h2>
            <p class="programs-description">
                Choose your program and start your fitness journey today.
            </p>
        </div>

        <div class="row g-4">

            @forelse($programs as $program)

                <div class="col-lg-4 col-md-6">
                    <div class="program-card">

                        @if($program->image)
                            <img
                                src="{{ asset('storage/' . $program->image) }}"
                                alt="{{ $program->title }}"
                            >
                        @else
                            <img
                                src="https://images.unsplash.com/photo-1583454110551-21f2fa2afe61?w=800"
                                alt="{{ $program->title }}"
                            >
                        @endif

                        <div class="program-content">

                            <span class="program-tag">FITNESS PROGRAM</span>

                            <h3>{{ $program->title }}</h3>

                            <p>
                                {{ $program->description }}
                            </p>

                            <h4>
                                {{ $program->price !== null ? '$' . number_format($program->price, 2) : 'Free' }}
                            </h4>

                        <a href="{{ route('programs.show', $program->id) }}" class="program-link">
                               Learn More →
                        </a>

                        </div>

                    </div>
                </div>

            @empty

                <div class="col-12 text-center">
                    <p class="programs-description">
                        No training programs available at the moment.
                    </p>
                </div>

            @endforelse

        </div>
    </div>
</section>
       

<!-- Workout Videos Section -->

<section class="videos-section" id="videos">
    <div class="container">

        <div class="text-center mb-5">
            <p class="section-subtitle">TRAIN WITH ME</p>

            <h2 class="section-title">
                WORKOUT <span>VIDEOS</span>
            </h2>

            <p class="videos-description">
                Learn the right techniques and improve your performance
                with guided workout sessions.
            </p>
        </div>

        <div class="row g-4">

            @forelse($videos as $video)

                <div class="col-lg-4 col-md-6">

                    <div class="video-card">

                        <div class="video-thumbnail">

                            <video controls width="100%">
                                <source src="{{ asset('storage/' . $video->video_path) }}">
                                Your browser does not support video playback.
                            </video>

                        </div>

                        <div class="video-content">

                            <h4>{{ $video->title }}</h4>

                            <p>{{ $video->description }}</p>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12 text-center">
                    <p class="videos-description">
                        No workout videos available at the moment.
                    </p>
                </div>

            @endforelse

        </div>

    </div>
</section>


<!-- Why Choose Me Section -->

<section class="why-section" id="why-me">
    <div class="container">

        <div class="text-center mb-5">
            <p class="section-subtitle">WHY TRAIN WITH ME</p>

            <h2 class="section-title">
                YOUR GOALS, <span>MY MISSION</span>
            </h2>

            <p class="why-description">
                Your fitness journey deserves the right guidance,
                a clear plan, and consistent support.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-lg-4 col-md-6">
                <div class="why-card">
                    <div class="why-icon">01</div>
                    <h3>Personalized Plans</h3>
                    <p>
                        Training programs designed around
                        your individual fitness goals.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="why-card">
                    <div class="why-icon">02</div>
                    <h3>Professional Guidance</h3>
                    <p>
                        Learn proper exercise techniques
                        and improve your training performance.
                    </p>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="why-card">
                    <div class="why-icon">03</div>
                    <h3>Continuous Support</h3>
                    <p>
                        Stay motivated and keep moving
                        toward your fitness goals.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>


<!-- Contact Section -->

<section class="contact-section" id="contact">
    <div class="container">

        <div class="text-center">
            <p class="section-subtitle">LET'S GET STARTED</p>

            <h2 class="section-title">
                READY TO <span>TRANSFORM?</span>
            </h2>

            <p class="contact-description">
                Take the first step toward a stronger,
                healthier version of yourself.
            </p>

            <a href="https://wa.me/201208593923"
               target="_blank"
               class="btn btn-orange contact-btn">
                Contact Me on WhatsApp
            </a>
        </div>

    </div>
</section>


<!-- Footer -->
<footer class="footer">
    <div class="container">

        <div class="footer-content">

            <a href="#" class="footer-logo">
                FIT<span>COACH</span>
            </a>

            <p class="footer-description">
                Build your strength, improve your lifestyle,
                and become the best version of yourself.
            </p>

            <div class="footer-links">
                <a href="#home">Home</a>
                <a href="#about">About</a>
                <a href="#programs">Programs</a>
                <a href="#videos">Videos</a>
                <a href="#contact">Contact</a>
            </div>

        </div>

        <div class="footer-bottom">
            <p>
                &copy; {{ date('Y') }} FITCOACH.
                All Rights Reserved.
            </p>
        </div>

    </div>
</footer>



@endsection
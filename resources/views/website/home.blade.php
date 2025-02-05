@extends('website.layout.app')

@section('content')
    <!-- Hero Section -->
    <section id="hero" class="hero section">
        <div class="hero-bg">
            <img src="{{ asset('assets/website/img/hero-bg-light.webp') }}" alt="Background">
        </div>
        <div class="container text-center">
            <div class="d-flex flex-column justify-content-center align-items-center">
                <h1 data-aos="fade-up">Connecting <span>Skills</span> with <span>Needs</span></h1>
                <p data-aos="fade-up" data-aos-delay="100" class="mb-0">
                    Your go-to platform to find skilled professionals instantly.
                </p>
                <div class="mt-4" data-aos="fade-up" data-aos-delay="200">
                    <a href="#" class="btn btn-dark btn-lg me-2"><i class="bi bi-apple"></i> Download for iOS</a>
                    <a href="#" class="btn btn-primary btn-lg"><i class="bi bi-google-play"></i> Get it on Google
                        Play</a>
                </div>
                <img src="{{ asset('assets/website/img/hero-services-img.webp') }}" class="img-fluid hero-img mt-4"
                     alt="App Preview" data-aos="zoom-out" data-aos-delay="300">
            </div>
        </div>
    </section><!-- /Hero Section -->

    <section id="featured-services" class="featured-services section light-background">
        <div class="container">
            <h2 data-aos="fade-up" class="text-center">Why Choose Our App?</h2>
            <div class="row gy-4">
                <div class="col-xl-4 col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-item d-flex">
                        <div class="icon flex-shrink-0"><i class="bi-lightning-fill"></i></div>
                        <div>
                            <h4 class="title"><a href="#" class="stretched-link">Instant Matching</a></h4>
                            <p class="description">Connect with the right professionals in seconds.</p>
                        </div>
                    </div>
                </div>
                <!-- End Service Item -->

                <div class="col-xl-4 col-lg-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-item d-flex">
                        <div class="icon flex-shrink-0"><i class="bi bi-shield-lock-fill"></i></div>
                        <div>
                            <h4 class="title"><a href="#" class="stretched-link">Verified Profiles</a></h4>
                            <p class="description">Verified Professionals available at your finger tips.</p>
                        </div>
                    </div>
                </div><!-- End Service Item -->

                <div class="col-xl-4 col-lg-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-item d-flex">
                        <div class="icon flex-shrink-0"><i class="bi bi-chat"></i></div>
                        <div>
                            <h4 class="title"><a href="#" class="stretched-link">Real-Time Chat</a></h4>
                            <p class="description">Communicate with professionals instantly & effectively</p>
                        </div>
                    </div>
                </div><!-- End Service Item -->

            </div>

        </div>
    </section>
    <!-- App Showcase -->
    <section id="showcase" class="showcase section">
        <div class="container text-center">
            <h2 data-aos="fade-up">See it in Action</h2>
            <p data-aos="fade-up" data-aos-delay="100">Experience the simplicity and efficiency of our app.</p>
            <div class="row justify-content-center">
                <div class="col-md-8" data-aos="zoom-in" data-aos-delay="200">
                    <img src="{{ asset('assets/website/img/app-showcase.webp') }}" class="img-fluid rounded shadow-lg"
                         alt="App Screenshots">
                </div>
            </div>
        </div>
    </section><!-- /App Showcase -->

    <!-- Call to Action -->
    <section id="cta" class="cta section light-background">
        <div class="container text-center" data-aos="zoom-in">
            <h2>Download & Get Started</h2>
            <p>Find the right skills for your needs anytime, anywhere.</p>
            <div class="mt-3">
                <a href="#" class="btn btn-dark btn-lg me-2"><i class="bi bi-apple"></i> Download for iOS</a>
                <a href="#" class="btn btn-primary btn-lg"><i class="bi bi-google-play"></i> Get it on Google Play</a>
            </div>
        </div>
    </section><!-- /Call to Action -->
    <!-- Call to Action -->
    <section id="cta" class="cta section">
        <div class="container text-center" data-aos="zoom-in">
            <h2>Get Started Today</h2>
            <p>Join us and connect with professionals who can bring your ideas to life.</p>
            <a href="{{ route('website.contact') }}" class="btn btn-primary mt-3">Contact Us</a>
        </div>
    </section><!-- /Call to Action -->
@endsection

@extends('website.layout.app')

@section('content')
    {{--    <section id="contact" class="contact section ">--}}
    {{--        <div class="container">--}}
    {{--            <h1 class="text-center">Contact Us</h1>--}}
    {{--            <section id="featured-services" class="featured-services section">--}}
    {{--                <div class="container">--}}
    {{--                    <h3 data-aos="fade-up" class="text-center"></h3>--}}
    {{--                    <div class="row gy-4">--}}
    {{--                        <div class="col-xl-4 col-lg-6" data-aos="fade-up" data-aos-delay="100">--}}
    {{--                            <div class="service-item d-flex">--}}
    {{--                                <div class="icon flex-shrink-0"><i class="bi-envelope"></i></div>--}}
    {{--                                <div>--}}
    {{--                                    <h4 class="title"><a href="#" class="stretched-link">Email Us</a></h4>--}}
    {{--                                    <p class="description"></p>--}}
    {{--                                </div>--}}
    {{--                            </div>--}}
    {{--                        </div>--}}
    {{--                        <!-- End Service Item -->--}}

    {{--                        <div class="col-xl-4 col-lg-6" data-aos="fade-up" data-aos-delay="200">--}}
    {{--                            <div class="service-item d-flex">--}}
    {{--                                <div class="icon flex-shrink-0"><i class="bi bi-shield-lock-fill"></i></div>--}}
    {{--                                <div>--}}
    {{--                                    <h4 class="title"><a href="#" class="stretched-link">Call Us</a></h4>--}}
    {{--                                    <p class="description"></p>--}}
    {{--                                </div>--}}
    {{--                            </div>--}}
    {{--                        </div><!-- End Service Item -->--}}

    {{--                        <div class="col-xl-4 col-lg-6" data-aos="fade-up" data-aos-delay="300">--}}
    {{--                            <div class="service-item d-flex">--}}
    {{--                                <div class="icon flex-shrink-0"><i class="bi bi-chat"></i></div>--}}
    {{--                                <div>--}}
    {{--                                    <h4 class="title"><a href="#" class="stretched-link">Our Location</a></h4>--}}
    {{--                                    <p class="description"></p>--}}
    {{--                                </div>--}}
    {{--                            </div>--}}
    {{--                        </div><!-- End Service Item -->--}}

    {{--                    </div>--}}

    {{--                </div>--}}
    {{--            </section>--}}
    {{--            <div class="row align-items-center">--}}
    {{--                <div class="col-lg-6" data-aos="fade-left">--}}
    {{--                    <div class="contact-form">--}}
    {{--                        <form action="" method="POST">--}}
    {{--                            @csrf--}}
    {{--                            <div class="mb-3">--}}
    {{--                                <input type="text" name="name" class="form-control" placeholder="Your Name" required>--}}
    {{--                            </div>--}}
    {{--                            <div class="mb-3">--}}
    {{--                                <input type="email" name="email" class="form-control" placeholder="Your Email" required>--}}
    {{--                            </div>--}}
    {{--                            <div class="mb-3">--}}
    {{--                                <textarea name="message" class="form-control" rows="4" placeholder="Your Message"--}}
    {{--                                          required></textarea>--}}
    {{--                            </div>--}}
    {{--                            <button type="submit" class="btn btn-primary w-100">Send Message</button>--}}
    {{--                        </form>--}}
    {{--                    </div>--}}
    {{--                </div>--}}
    {{--            </div>--}}
    {{--        </div>--}}
    {{--    </section>--}}

    <section id="contact" class="contact section">

        <!-- Section Title -->
        <div class="container section-title aos-init aos-animate" data-aos="fade-up">
            <h2>Contact</h2>
            <p>Have questions? We're here to help.</p>
        </div><!-- End Section Title -->

        <div class="container aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
            <div class="row gy-4 mt-1">
                <div class="col-md-6">
                    <div class="info-item aos-init aos-animate mb-5"
                         data-aos="fade-up" data-aos-delay="200">
                        <div class="d-flex gap-4 align-items-center px-3">
                            <i class="bi bi-geo-alt"></i>
                            <div>
                                <h3>Address</h3>
                                <p>{{ $baseSettings->where('key', \App\Enums\SystemSettingEnum::COMPANY_ADDRESS)->first()->value }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="info-item aos-init aos-animate mb-5"
                         data-aos="fade-up" data-aos-delay="200">
                        <div class="d-flex gap-4 align-items-center px-3">
                            <i class="bi bi-telephone"></i>
                            <div>
                                <h3>Call Us</h3>
                                <p>{{ $baseSettings->where('key', \App\Enums\SystemSettingEnum::COMPANY_PHONE)->first()->value }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="info-item aos-init aos-animate"
                         data-aos="fade-up" data-aos-delay="200">
                        <div class="d-flex gap-4 align-items-center px-3">
                            <i class="bi bi-envelope"></i>
                            <div>
                                <h3>Email Us</h3>
                                <p>{{ $baseSettings->where('key', \App\Enums\SystemSettingEnum::COMPANY_EMAIL)->first()->value }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <form action="{{ route('website.contact') }}" method="post"
                          class="php-email-form aos-init aos-animate"
                          data-aos="fade-up" data-aos-delay="400">
                        @csrf
                        <h5 class="text-center">Write To Us</h5>
                        <div class="row gy-4">

                            <div class="col-md-6">
                                <input type="text" name="name" class="form-control" placeholder="Your Name" required="">
                            </div>

                            <div class="col-md-6 ">
                                <input type="email" class="form-control" name="email" placeholder="Your Email"
                                       required="">
                            </div>

                            <div class="col-md-12">
                                <input type="text" class="form-control" name="subject" placeholder="Subject"
                                       required="">
                            </div>

                            <div class="col-md-12">
                                <textarea class="form-control" name="message" rows="6" placeholder="Message"
                                          required=""></textarea>
                            </div>

                            <div class="col-md-12 text-center">
                                <div class="loading">Loading</div>
                                <div class="error-message"></div>
                                <div class="sent-message">Your message has been sent. Thank you!</div>

                                <button type="submit">Send Message</button>
                            </div>

                        </div>
                    </form>
                </div><!-- End Contact Form -->

            </div>

        </div>

    </section>
@endsection

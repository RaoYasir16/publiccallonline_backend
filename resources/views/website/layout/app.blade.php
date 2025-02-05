<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>{{ $baseSettings->where('key', \App\Enums\SystemSettingEnum::COMPANY_NAME)->first()->value }}</title>
    <meta name="description" content="Find skilled freelancers near you with Public Call Online (PCO)">
    <meta name="keywords" content="freelancers, jobs, services, online work">
    <meta name="author"
          content="{{ $baseSettings->where('key', \App\Enums\SystemSettingEnum::COMPANY_NAME)->first()->value }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:title"
          content="{{ $baseSettings->where('key', \App\Enums\SystemSettingEnum::COMPANY_NAME)->first()->value }}">
    <meta property="og:description" content="freelancers, jobs, services, online work">
    <meta property="og:image"
          content="{{ $baseSettings->where('key', \App\Enums\SystemSettingEnum::COMPANY_LOGO)->first()->company_logo_url }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title"
          content="{{ $baseSettings->where('key', \App\Enums\SystemSettingEnum::COMPANY_NAME)->first()->value }}">
    <meta name="twitter:description" content="freelancers, jobs, services, online work">
    <meta name="twitter:image"
          content="{{ $baseSettings->where('key', \App\Enums\SystemSettingEnum::COMPANY_LOGO)->first()->company_logo_url }}">

    <!-- Favicons -->
    <link
        href="{{ $baseSettings->where('key', \App\Enums\SystemSettingEnum::COMPANY_LOGO)->first()->company_logo_url }}"
        rel="icon">
    <link
        href="{{ $baseSettings->where('key', \App\Enums\SystemSettingEnum::COMPANY_LOGO)->first()->company_logo_url }}"
        rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset("assets/website/vendor/bootstrap/css/bootstrap.min.css") }}" rel="stylesheet">
    <link href="{{ asset("assets/website/vendor/bootstrap-icons/bootstrap-icons.css") }}" rel="stylesheet">
    <link href="{{ asset("assets/website/vendor/aos/aos.css") }}" rel="stylesheet">
    <link href="{{ asset("assets/website/vendor/glightbox/css/glightbox.min.css") }}" rel="stylesheet">
    <link href="{{ asset("assets/website/vendor/swiper/swiper-bundle.min.css") }}" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="{{ asset("assets/website/css/main.css") }}" rel="stylesheet">

    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "Organization",
          "name": "{{ $baseSettings->where('key', \App\Enums\SystemSettingEnum::COMPANY_NAME)->first()->value }}",
      "url": "{{ url('/') }}",
      "logo": "{{ $baseSettings->where('key', \App\Enums\SystemSettingEnum::COMPANY_LOGO)->first()->company_logo_url }}",
      "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "{{ $baseSettings->where('key', \App\Enums\SystemSettingEnum::COMPANY_PHONE)->first()->value ?? '+1234567890' }}",
        "contactType": "customer service"
      }
    }
    </script>
</head>

<body class="starter-page-page">

<header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

        <a href="{{ route('website.home') }}" class="logo d-flex align-items-center me-auto">
            <img
                src="{{ $baseSettings->where('key', \App\Enums\SystemSettingEnum::COMPANY_LOGO)->first()->company_logo_url }}"
                alt="">
            <h1 class="sitename"> {{ $baseSettings->where('key', \App\Enums\SystemSettingEnum::COMPANY_NAME)->first()->value }}</h1>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="{{ route('website.home') }}">Home</a></li>
                <li><a href="{{ route('website.about') }}">About</a></li>
                <li><a href="{{ route('website.privacy-policy') }}">Privacy Policy</a></li>
                <li><a href="{{ route('website.terms-and-conditions') }}">Terms & Conditions</a></li>
                <li><a href="{{ route('website.contact') }}">Contact</a></li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
    </div>
</header>

<main class="main">
    @yield('content')
</main>

<footer id="footer" class="footer position-relative light-background">

    <div class="container footer-top">
        <div class="row justify-content-center gy-4">
            <div class="col-12 footer-about d-flex flex-column justify-content-center align-items-center">
                <a href="{{ route('website.home') }}"
                   class="logo d-flex flex-column justify-content-center align-items-center">
                    <img
                        src="{{ $baseSettings->where('key', \App\Enums\SystemSettingEnum::COMPANY_LOGO)->first()->company_logo_url }}"
                        alt="">
                    <h1 class="sitename"> {{ $baseSettings->where('key', \App\Enums\SystemSettingEnum::COMPANY_NAME)->first()->value }}</h1>
                </a>
                <div class="footer-contact pt-3">
                    {{ $baseSettings->where('key', \App\Enums\SystemSettingEnum::COMPANY_ADDRESS)->first()->value }}
                </div>
            </div>
        </div>
    </div>

    <div class="container copyright text-center mt-4">
        <p>© <span>Copyright</span>
            <strong class="px-1 sitename">
                {{ $baseSettings->where('key', \App\Enums\SystemSettingEnum::COMPANY_NAME)->first()->value }}
            </strong>
            <span>All Rights Reserved</span>
        </p>
    </div>

</footer>

<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
        class="bi bi-arrow-up-short"></i></a>

<!-- Preloader -->
<div id="preloader"></div>

<!-- Vendor JS Files -->
<script src="{{ asset("assets/website/vendor/bootstrap/js/bootstrap.bundle.min.js") }}"></script>
<script src="{{ asset("assets/website/vendor/php-email-form/validate.js") }}"></script>
<script src="{{ asset("assets/website/vendor/aos/aos.js") }}"></script>
<script src="{{ asset("assets/website/vendor/glightbox/js/glightbox.min.js") }}"></script>
<script src="{{ asset("assets/website/vendor/swiper/swiper-bundle.min.js") }}"></script>

<!-- Main JS File -->
<script src="{{ asset("assets/website/js/main.js") }}"></script>

</body>

</html>

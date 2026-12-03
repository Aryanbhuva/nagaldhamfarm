<!DOCTYPE html>
<html lang="{{ config('localization.html_locales.' . app()->getLocale(), app()->getLocale()) }}">

<head>

    <meta charset="utf-8">
    <title>{{ $data['meta_title'] }}</title>

    <meta name="google-site-verification" content="rOUU_Vp3BQOE0dUqMNS3kVv0zACBGGNjEhd3mKSWXsI" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="{{ $data['meta_description'] ?? '' }}">
    <meta name="keywords" content="{{ $data['meta_keywords'] ?? '' }}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
    <meta property="og:title" content="{{ $data['meta_title'] }}">
    <meta property="og:description" content="{{ $data['meta_description'] }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="{{ config('localization.og_locales.' . app()->getLocale(), 'en_IN') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('assets/img/logo.png') }}">
    <meta property="og:image:secure_url" content="{{ asset('assets/img/logo.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="Nagaldham Farm">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Nagaldham Farm">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;0,800;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    @yield('styles')
</head>

<body>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-EG1R974Z6G"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'G-EG1R974Z6G');
    </script>
    @include('partials.front.header')
    @yield('content')
    @include('partials.front.footer')
    
    <!-- Sticky Action Buttons -->
    <div class="sticky-actions-container">
        <a href="tel:{{ config('settings.contact_tel') }}" class="sticky-btn sticky-call-btn" aria-label="Call Us">
            <i class="fa-solid fa-phone"></i>
        </a>
        <a href="https://wa.me/{{ config('settings.whatsapp_wa') }}" target="_blank" class="sticky-btn sticky-wa-btn" aria-label="WhatsApp">
            <i class="fa-brands fa-whatsapp"></i>
        </a>
    </div>

    <!-- Main JS -->
    <script src="{{ asset('assets/js/main.js') }}"></script>
    
    @yield('scripts')
     
</body>

</html>

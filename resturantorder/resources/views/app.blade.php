<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @php($isAdminPage = str_starts_with($page['component'], 'Admin/'))
        @php($isKitchenPage = str_starts_with($page['component'], 'Kitchen/'))
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ config('app.name', 'Laravel') }}</title>
        

        @if ($isAdminPage)
            <link href="{{ asset('frontend/css/all.min.css') }}" rel="stylesheet">
            <link href="{{ asset('backend/css/admin.css') }}" rel="stylesheet" data-admin-styles>
        @elseif ($isKitchenPage)
            <link href="{{ asset('frontend/css/all.min.css') }}" rel="stylesheet">
            <link href="{{ asset('backend/css/kitchen.css') }}" rel="stylesheet" data-kitchen-styles>
        @else
            <link rel="preconnect" href="https://fonts.bunny.net">
            <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet"/>
            <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Poppins:wght@300;400;500;600;700&family=Dancing+Script:wght@700&display=swap" rel="stylesheet"/>
            <link href="{{ asset('frontend/css/bootstrap.min.css') }}" rel="stylesheet">
            <link href="{{ asset('frontend/css/aos.css') }}" rel="stylesheet">
            <link href="{{ asset('frontend/css/swiper-bundle.min.css') }}" rel="stylesheet">
            <link href="{{ asset('frontend/css/all.min.css') }}" rel="stylesheet">
            <link href="{{ asset('frontend/css/magnific-popup.css') }}" rel="stylesheet">
            <link href="{{ asset('frontend/css/style.css') }}" rel="stylesheet">
            <link href="{{ asset('frontend/css/account.css') }}" rel="stylesheet">
        @endif

        <!-- Scripts -->
        @routes
        @viteReactRefresh
        @vite(['resources/js/app.jsx', "resources/js/Pages/{$page['component']}.jsx"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia

        @unless ($isAdminPage || $isKitchenPage)
            <script src="{{ asset('frontend/js/jquery-3.7.1.min.js') }}"></script>
            <script src="{{ asset('frontend/js/bootstrap.bundle.min.js') }}"></script>
            <script src="{{ asset('frontend/js/aos.js') }}"></script>
            <script src="{{ asset('frontend/js/swiper-bundle.min.js') }}"></script>
            <script src="{{ asset('frontend/js/jquery.magnific-popup.min.js') }}"></script>
            <script src="{{ asset('frontend/js/main.js') }}"></script>
        @endunless
    </body>
</html>

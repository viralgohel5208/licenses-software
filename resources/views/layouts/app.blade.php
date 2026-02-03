<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @hasSection('title')
            @yield('title') - {{ config('app.name') }}
        @else
            {{ config('app.name', 'Laravel') }}
        @endif
    </title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <link rel="shortcut icon" href="{{ asset('admin/images/favicon.ico') }}" />

    <link href="{{ asset('admin/css/vendor.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/css/icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('admin/css/app.min.css') }}" rel="stylesheet">

    <!-- Google Translate hide branding -->
    <style>
        .goog-logo-link,
        .goog-te-gadget span {
            display: none !important;
        }

        .goog-te-gadget {
            font-size: 0;
        }

        .goog-te-banner-frame {
            display: none !important;
        }

        body {
            top: 0 !important;
        }
        .skiptranslate {
            display: none !important;
        }
    </style>

    @yield('styles')
    <script src="{{ asset('admin/js/config.js') }}"></script>
</head>

<body>
<div class="wrapper">

    @include('layouts.header')
    @include('layouts.sidebar')

    <div class="page-content">
        <div class="container-fluid">
            @yield('content')
        </div>
        @include('layouts.footer')
    </div>
</div>

<script src="{{ asset('admin/js/vendor.js') }}"></script>
<script src="{{ asset('admin/js/app.js') }}"></script>

<script src="{{ asset('admin/js/jsvectormap/jsvectormap.min.js') }}"></script>
<script src="{{ asset('admin/js/jsvectormap/maps/world-merc.js') }}"></script>
<script src="{{ asset('admin/js/jsvectormap/maps/world.js') }}"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

{{-- Toastr --}}
<script>
@if(Session::has('success'))
toastr.success("{{ Session::get('success') }}");
@endif
@if(Session::has('error'))
toastr.error("{{ Session::get('error') }}");
@endif
@if(Session::has('warning'))
toastr.warning("{{ Session::get('warning') }}");
@endif
@if(Session::has('info'))
toastr.info("{{ Session::get('info') }}");
@endif
</script>

<div id="google_translate_element" style="display:none;"></div>
<script>
function googleTranslateElementInit() {
    new google.translate.TranslateElement({
        pageLanguage: 'en', // REAL content language
        includedLanguages: 'en,es',
        autoDisplay: false
    }, 'google_translate_element');
}
</script>
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<script>
(function () {
    const defaultLang = 'es';
    const cookieName = 'googtrans';

    function getCookie() {
        return document.cookie.split('; ').find(row => row.startsWith(cookieName));
    }

    function setCookie(lang) {
        document.cookie = `${cookieName}=/en/${lang}; path=/`;
        document.cookie = `${cookieName}=/en/${lang}; path=/; domain=${location.hostname}`;
    }

    if (!getCookie()) {
        setCookie(defaultLang);
        location.reload();
    }
})();
</script>
<script>
function changeLanguage(lang) {
    document.cookie = `googtrans=/en/${lang}; path=/`;
    document.cookie = `googtrans=/en/${lang}; path=/; domain=${location.hostname}`;
    location.reload();
}
</script>

@yield('script')
</body>
</html>

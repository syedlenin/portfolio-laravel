@php
    $siteName   = $settings['owner_name'] ?? config('app.name');
    $designation = config('portfolio.designation');
    $pageTitle  = trim($__env->yieldContent('title'));
    $fullTitle  = $pageTitle !== '' ? $pageTitle . ' · ' . $siteName : $siteName . ' · ' . $designation;
    $description = trim($__env->yieldContent('meta_description')) !== ''
        ? trim($__env->yieldContent('meta_description'))
        : ($settings['meta_description'] ?? config('portfolio.hero.intro'));
    $ogImage = file_exists(public_path('images/og-image.jpg')) ? asset('images/og-image.jpg') : null;
    $favicon = file_exists(public_path('images/favicon.png')) ? asset('images/favicon.png') : null;
    $initial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($siteName, 0, 1));
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="author" content="{{ $siteName }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if($ogImage)
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    @else
    <meta name="twitter:card" content="summary">
    @endif

    @if($favicon)
    <link rel="icon" href="{{ $favicon }}">
    @else
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='4' fill='%231c1c1a'/%3E%3Ctext x='16' y='23' font-family='monospace' font-size='20' font-weight='700' text-anchor='middle' fill='%23f8f7f4'%3E{{ $initial }}%3C/text%3E%3C/svg%3E">
    @endif

    {{-- Apply the saved theme before first paint to avoid a flash. --}}
    <script>
        (function () {
            document.documentElement.classList.add('js');
            try {
                var t = localStorage.getItem('portfolio-theme');
                if (!t) t = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                document.documentElement.setAttribute('data-theme', t);
            } catch (e) {}
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">

    @stack('head')
</head>
<body>
    <a class="skip-link" href="#main">Skip to content</a>

    @include('layouts.navbar')

    <main id="main">
        @yield('content')
    </main>

    @include('layouts.footer')

    <script src="{{ asset('js/site.js') }}" defer></script>
    @stack('scripts')
</body>
</html>

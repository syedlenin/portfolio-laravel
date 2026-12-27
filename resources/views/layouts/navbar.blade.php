@php
    $siteName = $settings['owner_name'] ?? config('app.name');
    $links = [
        ['route' => 'projects.index', 'match' => 'projects.*', 'label' => 'Projects'],
        ['route' => 'about',          'match' => 'about',      'label' => 'About'],
        ['route' => 'skills',         'match' => 'skills',     'label' => 'Skills'],
        ['route' => 'services',       'match' => 'services',   'label' => 'Services'],
    ];
    if (config('portfolio.show_blog')) {
        $links[] = ['route' => 'blog.index', 'match' => 'blog.*', 'label' => 'Blog'];
    }
    $links[] = ['route' => 'contact', 'match' => 'contact', 'label' => 'Contact'];
@endphp
<header class="site-header">
    <div class="wrap header-inner">
        <a class="site-name" href="{{ route('home') }}">
            {{ $siteName }}
            <span class="site-role">{{ config('portfolio.designation') }}</span>
        </a>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">Menu</button>

        <nav id="site-nav" class="site-nav" aria-label="Primary">
            <ul>
                @foreach($links as $link)
                <li>
                    <a href="{{ route($link['route']) }}"
                       @if(request()->routeIs($link['match'])) aria-current="page" @endif>{{ $link['label'] }}</a>
                </li>
                @endforeach
                @auth
                <li><a href="{{ route('admin.dashboard') }}">Admin</a></li>
                @endauth
                <li>
                    <button class="theme-toggle" type="button" aria-label="Switch colour theme">
                        <span data-theme-label>Dark</span>
                    </button>
                </li>
            </ul>
        </nav>
    </div>
</header>

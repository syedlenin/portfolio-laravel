@php
    $siteName = $settings['owner_name'] ?? config('app.name');
@endphp
<footer class="site-footer">
    <div class="wrap footer-inner">
        <p>&copy; {{ date('Y') }} {{ $siteName }}</p>

        <ul class="footer-links">
            @if(!empty($settings['contact_email']))
            <li><a href="mailto:{{ $settings['contact_email'] }}">Email</a></li>
            @endif
            @if(!empty($settings['github_url']))
            <li><a href="{{ $settings['github_url'] }}" rel="noopener me" target="_blank">GitHub</a></li>
            @endif
            @if(!empty($settings['linkedin_url']))
            <li><a href="{{ $settings['linkedin_url'] }}" rel="noopener me" target="_blank">LinkedIn</a></li>
            @endif
        </ul>

        <p class="muted">Laravel 12 · {{ $settings['location'] ?? 'Dhaka, Bangladesh' }}</p>
    </div>
</footer>

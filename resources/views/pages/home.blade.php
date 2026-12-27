@extends('layouts.app')

@push('head')
@php
    $sameAs = array_values(array_filter([$settings['github_url'] ?? null, $settings['linkedin_url'] ?? null]));
    $person = array_filter([
        '@context' => 'https://schema.org',
        '@type'    => 'Person',
        'name'     => $settings['owner_name'] ?? null,
        'jobTitle' => config('portfolio.designation'),
        'url'      => url('/'),
        'sameAs'   => $sameAs ?: null,
    ]);
@endphp
<script type="application/ld+json">{!! json_encode($person, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')

{{-- Intro --}}
<section class="wrap hero">
    <div class="hero-text">
        <h1>{{ config('portfolio.hero.headline') }}</h1>
        <p class="lede">{{ config('portfolio.hero.intro') }}</p>
        <p>{{ config('portfolio.hero.current') }}</p>

        <p class="text-links">
            <a href="#experience-heading">Current work</a>
            <a href="{{ route('projects.index') }}">Selected projects</a>
            @if(!empty($settings['cv_file']))
            <a href="{{ asset('storage/' . $settings['cv_file']) }}" download="Syed_Mahathir_Md_Lenin_CV.pdf">Download CV</a>
            @endif
        </p>
    </div>

    <dl class="facts">
        <div>
            <dt>Based in</dt>
            <dd>{{ $settings['location'] ?? 'Dhaka, Bangladesh' }}</dd>
        </div>
        <div>
            <dt>Experience</dt>
            <dd>{{ (int) ($settings['years_experience'] ?? 3) }}+ years</dd>
        </div>
        <div>
            <dt>Works with</dt>
            <dd>{{ config('portfolio.facts.stack') }}</dd>
        </div>
        <div>
            <dt>Education</dt>
            <dd>{{ config('portfolio.facts.education') }}</dd>
        </div>
        @if(!empty($settings['contact_email']))
        <div>
            <dt>Email</dt>
            <dd><a href="mailto:{{ $settings['contact_email'] }}">{{ $settings['contact_email'] }}</a></dd>
        </div>
        @endif
        @if(!empty($settings['github_url']) || !empty($settings['linkedin_url']))
        <div>
            <dt>Elsewhere</dt>
            <dd>
                @if(!empty($settings['github_url']))<a href="{{ $settings['github_url'] }}" rel="noopener me" target="_blank">GitHub</a>@endif
                @if(!empty($settings['github_url']) && !empty($settings['linkedin_url'])) · @endif
                @if(!empty($settings['linkedin_url']))<a href="{{ $settings['linkedin_url'] }}" rel="noopener me" target="_blank">LinkedIn</a>@endif
            </dd>
        </div>
        @endif
    </dl>
</section>

{{-- Experience: current role in detail, earlier roles as a list --}}
@if(!empty($experiences))
@php
    $current = $experiences[0];
    $earlier = array_slice($experiences, 1);
@endphp
<section class="wrap section" aria-labelledby="experience-heading">
    <div class="section-label">
        <h2 id="experience-heading">Experience</h2>
        <a href="{{ route('about') }}">Full history</a>
    </div>
    <div class="section-body">
        <div class="current-role">
            <p class="timeline-period">{{ $current['period'] ?? '' }}</p>
            <h3>{{ $current['title'] ?? '' }}</h3>
            @php $meta = array_filter([$current['company'] ?? '', $current['note'] ?? '']); @endphp
            @if($meta)<p class="muted">{{ implode(' · ', $meta) }}</p>@endif

            @if(!empty($current['points']))
            <ul class="points">
                @foreach($current['points'] as $point)
                <li>{{ $point }}</li>
                @endforeach
            </ul>
            @elseif(!empty($current['description']))
            <p>{{ $current['description'] }}</p>
            @endif
        </div>

        @if($earlier)
        <p class="subhead">Before that</p>
        <ol class="timeline timeline-compact">
            @foreach($earlier as $job)
            <li>
                <span class="timeline-period">{{ $job['period'] ?? '' }}</span>
                <span class="timeline-main"><strong>{{ $job['title'] ?? '' }}</strong>@if(!empty($job['company']))<span class="muted">, {{ $job['company'] }}</span>@endif</span>
            </li>
            @endforeach
        </ol>
        @endif
    </div>
</section>
@endif

{{-- Selected work --}}
@if($featuredProjects->isNotEmpty())
<section class="wrap section" aria-labelledby="work-heading">
    <div class="section-label">
        <h2 id="work-heading">Selected work</h2>
        <a href="{{ route('projects.index') }}">All projects</a>
    </div>
    <div class="section-body">
        @include('partials.project-list', ['projects' => $featuredProjects])
    </div>
</section>
@endif

{{-- Stack --}}
@if($skillsByCategory->isNotEmpty())
<section class="wrap section" aria-labelledby="stack-heading">
    <div class="section-label">
        <h2 id="stack-heading">Stack</h2>
        <a href="{{ route('skills') }}">Full list</a>
    </div>
    <div class="section-body">
        <dl class="stack">
            @foreach($skillsByCategory as $category => $skills)
            <div>
                <dt>{{ \App\Models\Skill::make(['category' => $category])->category_label }}</dt>
                <dd>
                    <ul class="inline-list">
                        @foreach($skills as $skill)
                        <li>{{ $skill->name }}</li>
                        @endforeach
                    </ul>
                </dd>
            </div>
            @endforeach
        </dl>
    </div>
</section>
@endif

{{-- Contact --}}
<section class="wrap section" aria-labelledby="contact-heading">
    <div class="section-label">
        <h2 id="contact-heading">Contact</h2>
    </div>
    <div class="section-body">
        <p class="lede">The quickest way to reach me is email. The <a href="{{ route('contact') }}">contact form</a> works too.</p>
        @if(!empty($settings['contact_email']))
        <p class="big-link"><a href="mailto:{{ $settings['contact_email'] }}">{{ $settings['contact_email'] }}</a></p>
        @endif
    </div>
</section>

@endsection

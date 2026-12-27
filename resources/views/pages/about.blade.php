@extends('layouts.app')

@section('title', 'About')
@section('meta_description', 'Background, work experience and education of ' . ($settings['owner_name'] ?? 'the developer') . ', a full-stack developer working mainly with Laravel and PHP.')

@section('content')
@php
    $bio = trim($settings['about_bio'] ?? config('portfolio.hero.intro'));
    $paragraphs = preg_split('/\R{2,}/', $bio) ?: [$bio];
@endphp

<header class="wrap page-head">
    <h1>About</h1>
</header>

{{-- Profile --}}
<section class="wrap section" aria-labelledby="profile-heading">
    <div class="section-label"><h2 id="profile-heading">Profile</h2></div>
    <div class="section-body prose">
        @if(!empty($settings['avatar']))
        <img class="portrait" src="{{ asset('storage/' . $settings['avatar']) }}"
             alt="Portrait of {{ $settings['owner_name'] ?? 'the developer' }}" width="160" height="160" loading="lazy">
        @endif

        @foreach($paragraphs as $paragraph)
        <p>{{ trim($paragraph) }}</p>
        @endforeach

        <p class="text-links">
            @if(!empty($settings['cv_file']))
            <a href="{{ asset('storage/' . $settings['cv_file']) }}" download="Syed_Mahathir_Md_Lenin_CV.pdf">Download CV</a>
            @endif
            <a href="{{ route('contact') }}">Get in touch</a>
        </p>
    </div>
</section>

{{-- Experience --}}
@if(!empty($experiences))
<section class="wrap section" aria-labelledby="experience-heading">
    <div class="section-label"><h2 id="experience-heading">Experience</h2></div>
    <div class="section-body">
        <ol class="timeline">
            @foreach($experiences as $job)
            <li>
                <div class="timeline-period">{{ $job['period'] ?? '' }}</div>
                <div class="timeline-main">
                    <h3>{{ $job['title'] ?? '' }}</h3>
                    @php
                        $meta = array_filter([$job['company'] ?? '', $job['note'] ?? '']);
                    @endphp
                    @if($meta)
                    <p class="muted">{{ implode(' · ', $meta) }}</p>
                    @endif

                    @if(!empty($job['points']))
                    <ul class="points">
                        @foreach($job['points'] as $point)
                        <li>{{ $point }}</li>
                        @endforeach
                    </ul>
                    @elseif(!empty($job['description']))
                    <p>{{ $job['description'] }}</p>
                    @endif
                </div>
            </li>
            @endforeach
        </ol>
    </div>
</section>
@endif

{{-- Education --}}
@if(!empty($educations))
<section class="wrap section" aria-labelledby="education-heading">
    <div class="section-label"><h2 id="education-heading">Education</h2></div>
    <div class="section-body">
        <ol class="timeline">
            @foreach($educations as $edu)
            <li>
                <div class="timeline-period">{{ $edu['period'] ?? '' }}</div>
                <div class="timeline-main">
                    <h3>{{ $edu['degree'] ?? '' }}</h3>
                    @php
                        $meta = array_filter([$edu['institution'] ?? '', $edu['detail'] ?? ($edu['description'] ?? '')]);
                    @endphp
                    <p class="muted">{{ implode(' · ', $meta) }}</p>
                </div>
            </li>
            @endforeach
        </ol>
    </div>
</section>
@endif

{{-- Ongoing study --}}
@if(!empty(config('portfolio.study')))
<section class="wrap section" aria-labelledby="study-heading">
    <div class="section-label"><h2 id="study-heading">Also studying</h2></div>
    <div class="section-body">
        <ul class="points">
            @foreach(config('portfolio.study') as $item)
            <li>{{ $item }}</li>
            @endforeach
        </ul>
    </div>
</section>
@endif
@endsection

@extends('layouts.app')

@section('title', $project->title)
@section('meta_description', $project->short_description)

@section('content')
@php
    $paragraphs = $project->full_description ? preg_split('/\R{2,}/', trim($project->full_description)) : [];
    $gallery    = $project->images;
    $first      = $gallery->first();
@endphp

<article>
    <header class="wrap project-head">
        <p class="back"><a href="{{ route('projects.index') }}">&larr; All projects</a></p>

        <div class="project-head-grid">
            <div>
                <h1>{{ $project->title }}</h1>
                <p class="lede">{{ $project->short_description }}</p>

                @if($project->live_demo_url || $project->github_url)
                <p class="text-links">
                    @if($project->live_demo_url)
                    <a href="{{ $project->live_demo_url }}" rel="noopener" target="_blank">Live site &#8599;</a>
                    @endif
                    @if($project->github_url)
                    <a href="{{ $project->github_url }}" rel="noopener" target="_blank">Source code &#8599;</a>
                    @endif
                </p>
                @endif
            </div>

            <dl class="facts">
                <div>
                    <dt>Type</dt>
                    <dd>{{ $project->category_label }}</dd>
                </div>
                @if($project->client_name)
                <div>
                    <dt>Client</dt>
                    <dd>{{ $project->client_name }}</dd>
                </div>
                @endif
                @if($project->completion_date)
                <div>
                    <dt>Completed</dt>
                    <dd>{{ $project->completion_date->format('M Y') }}</dd>
                </div>
                @endif
                @if($project->technologies)
                <div>
                    <dt>Stack</dt>
                    <dd>{{ implode(', ', $project->technologies) }}</dd>
                </div>
                @endif
            </dl>
        </div>
    </header>

    @if($first || $project->thumbnail)
    <div class="wrap">
        <div class="gallery" data-gallery>
            <figure class="gallery-main">
                <img data-gallery-main
                     src="{{ $first ? $first->image_url : $project->thumbnail_url }}"
                     alt="{{ $first->caption ?? $project->title }}">
                <figcaption data-gallery-caption>{{ $first->caption ?? '' }}</figcaption>
            </figure>

            @if($gallery->count() > 1)
            <ul class="gallery-thumbs">
                @foreach($gallery as $image)
                <li>
                    <button type="button"
                            data-src="{{ $image->image_url }}"
                            data-alt="{{ $image->caption ?? $project->title }}"
                            data-caption="{{ $image->caption }}"
                            aria-label="Show image {{ $loop->iteration }} of {{ $gallery->count() }}"
                            @if($loop->first) aria-current="true" @endif>
                        <img src="{{ $image->image_url }}" alt="" loading="lazy">
                    </button>
                </li>
                @endforeach
            </ul>
            @endif
        </div>
    </div>
    @endif

    @if($paragraphs)
    <section class="wrap section" aria-labelledby="overview-heading">
        <div class="section-label"><h2 id="overview-heading">Overview</h2></div>
        <div class="section-body prose">
            @foreach($paragraphs as $paragraph)
            <p>{{ trim($paragraph) }}</p>
            @endforeach
        </div>
    </section>
    @endif

    @if($project->features)
    <section class="wrap section" aria-labelledby="features-heading">
        <div class="section-label"><h2 id="features-heading">What it does</h2></div>
        <div class="section-body">
            <ul class="points">
                @foreach($project->features as $feature)
                <li>{{ $feature }}</li>
                @endforeach
            </ul>
        </div>
    </section>
    @endif

    @if($project->challenges || $project->solutions)
    <section class="wrap section" aria-labelledby="notes-heading">
        <div class="section-label">
            <h2 id="notes-heading">{{ $project->challenges && $project->solutions ? 'Challenge and approach' : ($project->challenges ? 'Challenge' : 'Approach') }}</h2>
        </div>
        <div class="section-body prose">
            @if($project->challenges)
            <p>@if($project->solutions)<strong>Challenge.</strong> @endif{{ $project->challenges }}</p>
            @endif
            @if($project->solutions)
            <p>@if($project->challenges)<strong>Approach.</strong> @endif{{ $project->solutions }}</p>
            @endif
        </div>
    </section>
    @endif
</article>

@if($relatedProjects->isNotEmpty())
<section class="wrap section" aria-labelledby="more-heading">
    <div class="section-label"><h2 id="more-heading">More work</h2></div>
    <div class="section-body">
        @include('partials.project-list', ['projects' => $relatedProjects])
    </div>
</section>
@endif
@endsection

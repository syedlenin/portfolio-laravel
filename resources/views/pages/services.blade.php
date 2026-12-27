@extends('layouts.app')

@section('title', 'Services')
@section('meta_description', 'Backend and full-stack development services: Laravel applications, APIs, integrations, database work and deployment.')

@section('content')
<header class="wrap page-head">
    <h1>Services</h1>
    <p class="muted">What I can take on, and how a project usually runs.</p>
</header>

<section class="wrap section-plain" aria-label="Services">
    @forelse($services as $service)
    <div class="section service">
        <div class="section-label">
            <h2>{{ $service->title }}</h2>
            @php
                $price = $service->price_range ?: ($service->starting_price ? '$' . number_format($service->starting_price) . ($service->price_unit ? ' / ' . $service->price_unit : '') : null);
            @endphp
            @if($price)
            <span class="muted mono">from {{ $price }}</span>
            @endif
        </div>
        <div class="section-body">
            <p>{{ $service->description }}</p>
            @if($service->features)
            <ul class="inline-list muted service-features">
                @foreach(preg_split('/\R/', $service->features) as $feature)
                @if(trim($feature) !== '')
                <li>{{ trim($feature) }}</li>
                @endif
                @endforeach
            </ul>
            @endif
        </div>
    </div>
    @empty
    <p class="empty">Services will be listed here.</p>
    @endforelse
</section>

<section class="wrap section" aria-labelledby="process-heading">
    <div class="section-label"><h2 id="process-heading">How a project runs</h2></div>
    <div class="section-body">
        <ol class="steps">
            @foreach(config('portfolio.process') as $step)
            <li>
                <strong>{{ $step['title'] }}</strong>
                <span class="muted">{{ $step['text'] }}</span>
            </li>
            @endforeach
        </ol>
        <p class="text-links"><a href="{{ route('contact') }}">Discuss a project</a></p>
    </div>
</section>
@endsection

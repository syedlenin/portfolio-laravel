@extends('layouts.app')

@section('title', $post->meta_title ?: $post->title)
@section('meta_description', $post->meta_description ?: ($post->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($post->content), 160)))

@section('content')
<article>
    <header class="wrap page-head">
        <p class="back"><a href="{{ route('blog.index') }}">&larr; All articles</a></p>
        <h1>{{ $post->title }}</h1>
        <p class="post-meta mono muted">
            <time datetime="{{ ($post->published_at ?? $post->created_at)->toDateString() }}">{{ ($post->published_at ?? $post->created_at)->format('F j, Y') }}</time>
            · {{ $post->read_time }}
            @if($post->category) · {{ $post->category }} @endif
        </p>
    </header>

    <div class="wrap">
        <div class="prose article-body">
            @if($post->thumbnail)
            <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="" loading="lazy">
            @endif

            {!! $post->content !!}

            @if($post->tags)
            <p class="post-meta mono muted">
                Tags:
                {{ collect(explode(',', $post->tags))->map(fn ($t) => trim($t))->filter()->implode(', ') }}
            </p>
            @endif
        </div>
    </div>
</article>

@if($recentPosts->isNotEmpty())
<section class="wrap section" aria-labelledby="recent-heading">
    <div class="section-label"><h2 id="recent-heading">More articles</h2></div>
    <div class="section-body">
        @foreach($recentPosts->take(3) as $recent)
        <article class="post-row">
            <p class="post-meta mono muted">{{ ($recent->published_at ?? $recent->created_at)->format('M j, Y') }}</p>
            <h3 class="post-title"><a href="{{ route('blog.show', $recent->slug) }}" class="row-link">{{ $recent->title }}</a></h3>
        </article>
        @endforeach
    </div>
</section>
@endif
@endsection

@extends('layouts.app')

@section('title', 'Blog')
@section('meta_description', 'Articles on Laravel, PHP and backend development.')

@section('content')
<header class="wrap page-head">
    <h1>Blog</h1>
    <form class="filters" role="search" action="{{ route('blog.index') }}" method="get">
        <label for="blog-search" class="sr-only">Search articles</label>
        <input type="search" id="blog-search" name="search" value="{{ request('search') }}" placeholder="Search articles">
        <button class="btn btn-quiet" type="submit">Search</button>
    </form>
</header>

<section class="wrap section-plain" aria-label="Articles">
    @forelse($posts as $post)
    <article class="post-row">
        <p class="post-meta mono muted">
            <time datetime="{{ ($post->published_at ?? $post->created_at)->toDateString() }}">{{ ($post->published_at ?? $post->created_at)->format('M j, Y') }}</time>
            · {{ $post->read_time }}
            @if($post->category) · {{ $post->category }} @endif
        </p>
        <h2 class="post-title"><a href="{{ route('blog.show', $post->slug) }}" class="row-link">{{ $post->title }}</a></h2>
        <p class="muted">{{ $post->excerpt ?? \Illuminate\Support\Str::limit(strip_tags($post->content), 160) }}</p>
    </article>
    @empty
    <p class="empty">No articles yet.</p>
    @endforelse

    @if($posts->hasPages())
    <nav class="pager" aria-label="Pagination">
        @if($posts->onFirstPage()) <span class="muted">&larr; Newer</span> @else <a href="{{ $posts->previousPageUrl() }}" rel="prev">&larr; Newer</a> @endif
        <span class="muted">Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}</span>
        @if($posts->hasMorePages()) <a href="{{ $posts->nextPageUrl() }}" rel="next">Older &rarr;</a> @else <span class="muted">Older &rarr;</span> @endif
    </nav>
    @endif
</section>
@endsection

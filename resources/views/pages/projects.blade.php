@extends('layouts.app')

@section('title', 'Projects')
@section('meta_description', 'Selected software projects: insurance and healthcare platforms, a live academic ERP and a real-time sports messaging backend.')

@section('content')
@php
    $activeCategory = request('category', 'all');
    $search = request('search');
@endphp

<header class="wrap page-head">
    <h1>Projects</h1>
    <p class="muted">{{ $totalCount }} {{ \Illuminate\Support\Str::plural('project', $totalCount) }}, most relevant first.</p>
</header>

<section class="wrap section-plain" aria-label="Project list">
    <form class="filters" role="search" action="{{ route('projects.index') }}" method="get" data-project-filter>
        <label for="project-search" class="sr-only">Search projects</label>
        <input type="search" id="project-search" name="search" value="{{ $search }}"
               placeholder="Search by name, description or technology" autocomplete="off">
        @if($activeCategory !== 'all')
        <input type="hidden" name="category" value="{{ $activeCategory }}">
        @endif
        <button class="btn btn-quiet" type="submit">Search</button>
    </form>

    @if($categories->count() > 1)
    <ul class="filter-list" aria-label="Filter by category">
        <li>
            <a href="{{ route('projects.index', array_filter(['search' => $search])) }}"
               data-category="all" @if($activeCategory === 'all') aria-current="true" @endif>All</a>
        </li>
        @foreach($categories as $key => $category)
        <li>
            <a href="{{ route('projects.index', array_filter(['category' => $key, 'search' => $search])) }}"
               data-category="{{ $key }}" @if($activeCategory === $key) aria-current="true" @endif>
                {{ $category['label'] }} <span class="muted">{{ $category['count'] }}</span>
            </a>
        </li>
        @endforeach
    </ul>
    @endif

    <div data-project-results aria-live="polite">
        @include('partials.project-list')
    </div>
</section>
@endsection

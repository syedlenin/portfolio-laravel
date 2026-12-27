@extends('layouts.app')

@section('title', 'Skills')
@section('meta_description', 'Languages, frameworks, databases, infrastructure and security tooling used for backend and full-stack web development.')

@section('content')
<header class="wrap page-head">
    <h1>Skills</h1>
    <p class="muted">Grouped by area. Experience for each is described on the <a href="{{ route('about') }}">about page</a>.</p>
</header>

<section class="wrap section-plain" aria-label="Skills by area">
    @forelse($skillsByCategory as $category => $skills)
    <div class="section skill-group">
        <div class="section-label">
            <h2>{{ \App\Models\Skill::make(['category' => $category])->category_label }}</h2>
        </div>
        <div class="section-body">
            <ul class="stack-list">
                @foreach($skills as $skill)
                <li>
                    <span class="stack-name">{{ $skill->name }}</span>
                    @if($skill->description)
                    <span class="muted">{{ $skill->description }}</span>
                    @endif
                </li>
                @endforeach
            </ul>
        </div>
    </div>
    @empty
    <p class="empty">No skills have been added yet.</p>
    @endforelse
</section>
@endsection

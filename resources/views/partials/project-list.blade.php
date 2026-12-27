@php
    $paginated = $projects instanceof \Illuminate\Contracts\Pagination\Paginator;
    $offset    = $paginated ? ($projects->firstItem() ?? 1) - 1 : 0;
@endphp

@if($projects->count())
<ol class="project-list">
    @foreach($projects as $project)
    <li class="project-row">
        <span class="project-index" aria-hidden="true">{{ str_pad($offset + $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>

        <div class="project-main">
            <h3 class="project-title">
                <a href="{{ route('projects.show', $project->slug) }}" class="row-link">{{ $project->title }}</a>
            </h3>
            <p class="project-summary">{{ $project->short_description }}</p>
            @if($project->technologies)
            <p class="project-stack">{{ implode(' · ', $project->technologies) }}</p>
            @endif
        </div>

        <div class="project-side">
            @if($project->completion_date)
            <span class="project-year">{{ $project->completion_date->format('Y') }}</span>
            @endif
            <span class="project-links">
                @if($project->live_demo_url)
                <a href="{{ $project->live_demo_url }}" rel="noopener" target="_blank">Live<span class="sr-only"> site of {{ $project->title }}</span> &#8599;</a>
                @endif
                @if($project->github_url)
                <a href="{{ $project->github_url }}" rel="noopener" target="_blank">Code<span class="sr-only"> for {{ $project->title }}</span> &#8599;</a>
                @endif
            </span>
        </div>
    </li>
    @endforeach
</ol>

@if($paginated && $projects->hasPages())
<nav class="pager" aria-label="Pagination">
    @if($projects->onFirstPage())
    <span class="muted">&larr; Newer</span>
    @else
    <a href="{{ $projects->previousPageUrl() }}" rel="prev">&larr; Newer</a>
    @endif
    <span class="muted">Page {{ $projects->currentPage() }} of {{ $projects->lastPage() }}</span>
    @if($projects->hasMorePages())
    <a href="{{ $projects->nextPageUrl() }}" rel="next">Older &rarr;</a>
    @else
    <span class="muted">Older &rarr;</span>
    @endif
</nav>
@endif
@else
<p class="empty">No projects match that search.</p>
@endif

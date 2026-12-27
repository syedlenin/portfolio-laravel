@extends('admin.layouts.admin')

@section('title', 'Projects')
@section('breadcrumb')
<li class="breadcrumb-item active">Projects</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">Projects</h4>
        <p style="color:var(--text-muted);font-size:0.85rem;margin:0">Manage your portfolio projects</p>
    </div>
    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary-custom">
        <i class="bi bi-plus-lg"></i> Add Project
    </a>
</div>

<!-- Filters -->
<div class="admin-card mb-4">
    <div class="admin-card-body">
        <form method="GET" class="row g-3 align-items-end form-admin">
            <div class="col-md-4">
                <label>Search</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Project name...">
            </div>
            <div class="col-md-3">
                <label>Category</label>
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach(['Laravel','PHP','React','Vue','E-commerce','Hotel Management','ERP','Cyber Security','Others'] as $cat)
                    <option value="{{ $cat }}" {{ request('category')==$cat?'selected':'' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label>Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="published" {{ request('status')=='published'?'selected':'' }}>Published</option>
                    <option value="draft" {{ request('status')=='draft'?'selected':'' }}>Draft</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-outline-custom me-2"><i class="bi bi-search"></i> Filter</button>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-sm" style="color:var(--text-muted)">Clear</a>
            </div>
        </form>
    </div>
</div>

<div class="admin-card">
    <div class="admin-card-body p-0">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Project</th>
                    <th>Category</th>
                    <th>Views</th>
                    <th>Featured</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                <tr>
                    <td style="color:var(--text-muted);font-size:0.8rem">{{ $project->id }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($project->thumbnail)
                            <img src="{{ asset('storage/'.$project->thumbnail) }}" alt="" style="width:40px;height:30px;object-fit:cover;border-radius:6px">
                            @else
                            <div style="width:40px;height:30px;background:var(--bg-tertiary);border-radius:6px;display:flex;align-items:center;justify-content:center;color:var(--text-muted);font-size:0.7rem"><i class="bi bi-image"></i></div>
                            @endif
                            <div>
                                <div style="font-weight:500">{{ Str::limit($project->title, 35) }}</div>
                                @if($project->tech_stack)
                                <div style="font-size:0.7rem;color:var(--text-muted)">{{ Str::limit($project->tech_stack, 40) }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td><span class="badge-status badge-read">{{ $project->category }}</span></td>
                    <td>{{ number_format($project->views) }}</td>
                    <td>
                        <form action="{{ route('admin.projects.toggle-featured', $project) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn-action btn btn-sm" title="{{ $project->is_featured ? 'Remove Featured' : 'Mark Featured' }}"
                                style="background:{{ $project->is_featured ? 'rgba(234,179,8,0.15)' : 'var(--bg-tertiary)' }};color:{{ $project->is_featured ? '#eab308' : 'var(--text-muted)' }}">
                                <i class="bi bi-star{{ $project->is_featured ? '-fill' : '' }}"></i>
                            </button>
                        </form>
                    </td>
                    <td>
                        <form action="{{ route('admin.projects.toggle-published', $project) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" class="badge-status {{ $project->is_published ? 'badge-active' : 'badge-inactive' }}" style="border:none;cursor:pointer;background-color:unset">
                                {{ $project->is_published ? 'Published' : 'Draft' }}
                            </button>
                        </form>
                    </td>
                    <td style="font-size:0.8rem;color:var(--text-muted)">{{ $project->created_at->format('M d, Y') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('projects.show', $project->slug) }}" target="_blank" class="btn-action btn btn-sm" style="background:rgba(67,203,255,0.1);color:#43CBFF" title="View"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('admin.projects.edit', $project) }}" class="btn-action btn btn-sm" style="background:rgba(108,99,255,0.1);color:var(--accent-primary)" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Delete this project?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action btn btn-sm" style="background:rgba(239,68,68,0.1);color:#ef4444" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5">
                        <i class="bi bi-folder-x display-4" style="color:var(--text-muted)"></i>
                        <p class="mt-2" style="color:var(--text-muted)">No projects found. <a href="{{ route('admin.projects.create') }}">Add your first project</a>.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($projects->hasPages())
    <div class="admin-card-body border-top" style="border-color:var(--border-color)!important">
        {{ $projects->links('vendor.pagination.bootstrap-5') }}
    </div>
    @endif
</div>
@endsection

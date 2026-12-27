@extends('admin.layouts.admin')

@section('title', 'Blog Posts')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 fw-bold">Blog Posts</h1>
        <p class="text-muted mb-0">Manage your blog content</p>
    </div>
    <a href="{{ route('admin.blog.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>New Post
    </a>
</div>

{{-- Filters --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-6">
                <input type="text" name="search" value="{{ request('search') }}"
                    class="form-control" placeholder="Search posts...">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="published" @selected(request('status')=='published')>Published</option>
                    <option value="draft"     @selected(request('status')=='draft')>Draft</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                <a href="{{ route('admin.blog.index') }}" class="btn btn-outline-secondary flex-fill">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Post</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Published</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                @if($post->thumbnail)
                                <img src="{{ asset('storage/'.$post->thumbnail) }}"
                                    class="rounded" width="56" height="40"
                                    style="object-fit:cover;" alt="">
                                @else
                                <div class="bg-secondary rounded d-flex align-items-center justify-content-center"
                                    style="width:56px;height:40px;">
                                    <i class="bi bi-file-text text-white"></i>
                                </div>
                                @endif
                                <div>
                                    <div class="fw-semibold">{{ Str::limit($post->title, 55) }}</div>
                                    @if($post->excerpt)
                                    <small class="text-muted">{{ Str::limit($post->excerpt, 60) }}</small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($post->category)
                            <span class="badge bg-info text-dark">{{ $post->category }}</span>
                            @else
                            <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.blog.toggle-published', $post) }}">
                                @csrf @method('PATCH')
                                <button type="submit"
                                    class="btn btn-sm {{ $post->is_published ? 'btn-success' : 'btn-warning' }}">
                                    {{ $post->is_published ? 'Published' : 'Draft' }}
                                </button>
                            </form>
                        </td>
                        <td>
                            <small class="text-muted">
                                {{ $post->created_at->format('M d, Y') }}
                            </small>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.blog.edit', $post) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.blog.destroy', $post) }}"
                                    onsubmit="return confirm('Delete this post?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-file-text fs-1 d-block mb-2 opacity-25"></i>
                            No blog posts found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($posts->hasPages())
    <div class="card-footer bg-transparent">
        {{ $posts->links() }}
    </div>
    @endif
</div>
@endsection

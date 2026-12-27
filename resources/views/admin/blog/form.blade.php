@extends('admin.layouts.admin')

@section('title', isset($post->id) ? 'Edit Post' : 'New Post')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1 fw-bold">{{ isset($post->id) ? 'Edit Post' : 'New Post' }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.blog.index') }}">Blog</a></li>
                <li class="breadcrumb-item active">{{ isset($post->id) ? 'Edit' : 'Create' }}</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.blog.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Back
    </a>
</div>

<form method="POST"
    action="{{ isset($post->id) ? route('admin.blog.update', $post) : route('admin.blog.store') }}"
    enctype="multipart/form-data">
    @csrf
    @if(isset($post->id)) @method('PUT') @endif

    <div class="row g-4">
        {{-- Main Content --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent fw-semibold">Post Content</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $post->title) }}"
                            class="form-control @error('title') is-invalid @enderror"
                            placeholder="Enter post title" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Excerpt</label>
                        <textarea name="excerpt" rows="2"
                            class="form-control @error('excerpt') is-invalid @enderror"
                            placeholder="Short summary (shown in listings)...">{{ old('excerpt', $post->excerpt) }}</textarea>
                        @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Content <span class="text-danger">*</span></label>
                        <textarea name="content" id="content" rows="18"
                            class="form-control @error('content') is-invalid @enderror"
                            placeholder="Write your post content here...">{{ old('content', $post->content) }}</textarea>
                        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="col-lg-4">
            {{-- Publish --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent fw-semibold">Publish</div>
                <div class="card-body">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="is_published"
                            id="is_published" value="1"
                            {{ old('is_published', $post->is_published) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_published">Published</label>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Publish Date</label>
                        <input type="datetime-local" name="published_at"
                            value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"
                            class="form-control">
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>
                            {{ isset($post->id) ? 'Update Post' : 'Create Post' }}
                        </button>
                        @if(isset($post->id))
                        <a href="{{ route('blog.show', $post->slug) }}" target="_blank"
                            class="btn btn-outline-secondary">
                            <i class="bi bi-eye me-2"></i>View Post
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Category & Tags --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent fw-semibold">Category & Tags</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <input type="text" name="category"
                            value="{{ old('category', $post->category) }}"
                            class="form-control" placeholder="e.g. Laravel, PHP, Tutorial">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tags</label>
                        <input type="text" name="tags"
                            value="{{ old('tags', $post->tags) }}"
                            class="form-control" placeholder="tag1, tag2, tag3">
                        <div class="form-text">Comma-separated tags</div>
                    </div>
                </div>
            </div>

            {{-- Thumbnail --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent fw-semibold">Featured Image</div>
                <div class="card-body">
                    @if(isset($post->id) && $post->thumbnail)
                    <div class="mb-3">
                        <img src="{{ asset('storage/'.$post->thumbnail) }}"
                            class="img-fluid rounded" alt="Current thumbnail">
                        <p class="text-muted small mt-1">Current image</p>
                    </div>
                    @endif
                    <input type="file" name="thumbnail" class="form-control" accept="image/*">
                    <div class="form-text">JPG, PNG, WebP — max 2MB</div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

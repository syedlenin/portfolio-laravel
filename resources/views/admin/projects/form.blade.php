@extends('admin.layouts.admin')

@section('title', isset($project) ? 'Edit Project' : 'Add Project')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.projects.index') }}" style="color:var(--text-muted)">Projects</a></li>
<li class="breadcrumb-item active">{{ isset($project) ? 'Edit' : 'Add' }}</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">{{ isset($project) ? 'Edit Project' : 'Add New Project' }}</h4>
    <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-custom btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<form action="{{ isset($project) ? route('admin.projects.update', $project) : route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="form-admin">
    @csrf
    @if(isset($project)) @method('PUT') @endif

    <div class="row g-4">
        <!-- Left Column -->
        <div class="col-lg-8">
            <div class="admin-card mb-4">
                <div class="admin-card-header"><h6>Project Information</h6></div>
                <div class="admin-card-body">
                    <div class="mb-3">
                        <label>Project Title *</label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $project->title ?? '') }}" placeholder="My Awesome Project" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label>Short Description *</label>
                        <textarea name="short_description" class="form-control @error('short_description') is-invalid @enderror"
                                  rows="2" placeholder="Brief one-line description...">{{ old('short_description', $project->short_description ?? '') }}</textarea>
                        @error('short_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label>Full Description *</label>
                        <textarea name="full_description" id="full_description" class="form-control @error('full_description') is-invalid @enderror"
                                  rows="8">{{ old('full_description', $project->full_description ?? '') }}</textarea>
                        @error('full_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label>Features (one per line)</label>
                        <textarea name="features" class="form-control" rows="5"
                                  placeholder="User authentication&#10;Role-based permissions&#10;Real-time notifications">{{ old('features', is_array($project->features ?? null) ? implode("\n", $project->features) : '') }}</textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label>Challenges Faced</label>
                            <textarea name="challenges" class="form-control" rows="3">{{ old('challenges', $project->challenges ?? '') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label>Solutions Implemented</label>
                            <textarea name="solutions" class="form-control" rows="3">{{ old('solutions', $project->solutions ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="admin-card mb-4">
                <div class="admin-card-header"><h6>Links & URLs</h6></div>
                <div class="admin-card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label>Live Demo URL</label>
                            <input type="url" name="live_demo_url" class="form-control" value="{{ old('live_demo_url', $project->live_demo_url ?? '') }}" placeholder="https://...">
                        </div>
                        <div class="col-md-6">
                            <label>GitHub Repository URL</label>
                            <input type="url" name="github_url" class="form-control" value="{{ old('github_url', $project->github_url ?? '') }}" placeholder="https://github.com/...">
                        </div>
                    </div>
                </div>
            </div>

            @if(isset($project) && $project->images->isNotEmpty())
            <div class="admin-card">
                <div class="admin-card-header"><h6>Current Gallery</h6></div>
                <div class="admin-card-body">
                    <div class="row g-2">
                        @foreach($project->images as $img)
                        <div class="col-3">
                            <div style="position:relative">
                                <img src="{{ asset('storage/'.$img->image_path) }}" class="img-fluid rounded" style="aspect-ratio:16/9;object-fit:cover">
                                <form action="{{ route('admin.projects.delete-image', $img) }}" method="POST" style="position:absolute;top:4px;right:4px">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm" style="background:rgba(239,68,68,0.9);color:#fff;border-radius:6px;padding:2px 6px;font-size:0.7rem" onclick="return confirm('Delete image?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Right Column -->
        <div class="col-lg-4">
            <div class="admin-card mb-4">
                <div class="admin-card-header"><h6>Thumbnail</h6></div>
                <div class="admin-card-body">
                    <div class="image-preview-box" id="thumbnailBox" onclick="document.getElementById('thumbnail').click()">
                        @if(isset($project) && $project->thumbnail)
                        <img src="{{ asset('storage/'.$project->thumbnail) }}" id="thumbnailPreview">
                        @else
                        <div class="upload-placeholder" id="thumbnailPlaceholder">
                            <i class="bi bi-image display-6"></i>
                            <p class="mt-2 mb-0 small">Click to upload thumbnail</p>
                        </div>
                        @endif
                    </div>
                    <input type="file" name="thumbnail" id="thumbnail" class="d-none" accept="image/*" onchange="previewThumbnail(event)">
                    <p class="text-muted small mt-2 mb-0">Recommended: 1280x720px, max 2MB</p>
                </div>
            </div>

            <div class="admin-card mb-4">
                <div class="admin-card-header"><h6>Gallery Images</h6></div>
                <div class="admin-card-body">
                    <input type="file" name="gallery_images[]" id="gallery" class="form-control" multiple accept="image/*">
                    <p class="text-muted small mt-2 mb-0">Select multiple images for the project gallery</p>
                </div>
            </div>

            <div class="admin-card mb-4">
                <div class="admin-card-header"><h6>Project Details</h6></div>
                <div class="admin-card-body">
                    <div class="mb-3">
                        <label>Category *</label>
                        <select name="category" class="form-select" required>
                            <option value="">Select Category</option>
                            @foreach(['laravel'=>'Laravel','php'=>'PHP','react'=>'React','vue'=>'Vue.js','ecommerce'=>'E-Commerce','hotel'=>'Hotel Management','erp'=>'ERP System','cybersecurity'=>'Cyber Security','others'=>'Others'] as $value => $label)
                            <option value="{{ $value }}" {{ old('category', $project->category ?? '') == $value ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Technology Stack</label>
                        <input type="text" name="technologies" class="form-control"
                               value="{{ old('technologies', is_array($project->technologies ?? null) ? implode(', ', $project->technologies) : '') }}"
                               placeholder="Laravel, Vue.js, MySQL, Redis">
                        <div class="form-text text-muted">Comma-separated list</div>
                    </div>
                    <div class="mb-3">
                        <label>Client Name</label>
                        <input type="text" name="client_name" class="form-control" value="{{ old('client_name', $project->client_name ?? '') }}" placeholder="Client or Personal">
                    </div>
                    <div class="mb-3">
                        <label>Completion Date</label>
                        <input type="date" name="completion_date" class="form-control" value="{{ old('completion_date', isset($project->completion_date) ? $project->completion_date->format('Y-m-d') : '') }}">
                    </div>
                    <div class="mb-3">
                        <label>Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $project->sort_order ?? 0) }}">
                    </div>
                </div>
            </div>

            <div class="admin-card mb-4">
                <div class="admin-card-header"><h6>Visibility</h6></div>
                <div class="admin-card-body">
                    <div class="form-check form-switch mb-3">
                        <input type="checkbox" name="is_published" id="is_published" class="form-check-input" value="1"
                               {{ old('is_published', $project->is_published ?? true) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_published">Published (visible on site)</label>
                    </div>
                    <div class="form-check form-switch">
                        <input type="checkbox" name="is_featured" id="is_featured" class="form-check-input" value="1"
                               {{ old('is_featured', $project->is_featured ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_featured">Featured (show on homepage)</label>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary-custom w-100">
                <i class="bi bi-check2-circle"></i> {{ isset($project) ? 'Update Project' : 'Create Project' }}
            </button>
        </div>
    </div>
</form>

@push('scripts')
<script>
function previewThumbnail(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = (ev) => {
        const box = document.getElementById('thumbnailBox');
        box.innerHTML = `<img src="${ev.target.result}" id="thumbnailPreview" style="width:100%;height:100%;object-fit:cover">`;
    };
    reader.readAsDataURL(file);
}
</script>
@endpush
@endsection

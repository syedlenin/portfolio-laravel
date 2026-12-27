@extends('admin.layouts.admin')

@section('title', isset($testimonial) ? 'Edit Testimonial' : 'Add Testimonial')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.testimonials.index') }}" style="color:var(--text-muted)">Testimonials</a></li>
<li class="breadcrumb-item active">{{ isset($testimonial) ? 'Edit' : 'Add' }}</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">{{ isset($testimonial) ? 'Edit' : 'Add' }} Testimonial</h4>
    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline-custom btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="admin-card-body">
                <form action="{{ isset($testimonial) ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data" class="form-admin">
                    @csrf
                    @if(isset($testimonial)) @method('PUT') @endif

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label>Client Name *</label>
                            <input type="text" name="client_name" class="form-control" value="{{ old('client_name', $testimonial->client_name ?? '') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>Position / Title</label>
                            <input type="text" name="client_position" class="form-control" value="{{ old('client_position', $testimonial->client_position ?? '') }}" placeholder="CEO, CTO, Developer...">
                        </div>
                        <div class="col-md-6">
                            <label>Company</label>
                            <input type="text" name="client_company" class="form-control" value="{{ old('client_company', $testimonial->client_company ?? '') }}">
                        </div>
                        <div class="col-md-6">
                            <label>Related Project</label>
                            <input type="text" name="project_name" class="form-control" value="{{ old('project_name', $testimonial->project_name ?? '') }}" placeholder="Optional">
                        </div>
                        <div class="col-md-6">
                            <label>Rating</label>
                            <select name="rating" class="form-select">
                                @for($i=5;$i>=1;$i--)
                                <option value="{{ $i }}" {{ old('rating', $testimonial->rating ?? 5) == $i ? 'selected' : '' }}>{{ $i }} Stars</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-12">
                            <label>Testimonial Content *</label>
                            <textarea name="content" class="form-control" rows="5" required>{{ old('content', $testimonial->content ?? '') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label>Avatar Photo</label>
                            <input type="file" name="client_avatar" class="form-control" accept="image/*">
                            @if(isset($testimonial) && $testimonial->client_avatar)
                            <div class="mt-2"><img src="{{ asset('storage/'.$testimonial->client_avatar) }}" alt="" style="width:50px;height:50px;border-radius:50%;object-fit:cover"></div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <label>Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}">
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch mb-2">
                                <input type="checkbox" name="is_published" id="is_published" class="form-check-input" value="1"
                                       {{ old('is_published', $testimonial->is_published ?? true) ? 'checked' : '' }}>
                                <label for="is_published" class="form-check-label">Published (visible on site)</label>
                            </div>
                            <div class="form-check form-switch">
                                <input type="checkbox" name="is_featured" id="is_featured" class="form-check-input" value="1"
                                       {{ old('is_featured', $testimonial->is_featured ?? false) ? 'checked' : '' }}>
                                <label for="is_featured" class="form-check-label">Featured (show on homepage)</label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary-custom w-100 mt-4">
                        <i class="bi bi-check2-circle"></i> {{ isset($testimonial) ? 'Update' : 'Add' }} Testimonial
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

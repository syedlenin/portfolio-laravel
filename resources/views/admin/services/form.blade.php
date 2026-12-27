@extends('admin.layouts.admin')

@section('title', isset($service) ? 'Edit Service' : 'Add Service')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.services.index') }}" style="color:var(--text-muted)">Services</a></li>
<li class="breadcrumb-item active">{{ isset($service) ? 'Edit' : 'Add' }}</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">{{ isset($service) ? 'Edit' : 'Add' }} Service</h4>
    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-custom btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="admin-card-body">
                <form action="{{ isset($service) ? route('admin.services.update', $service) : route('admin.services.store') }}" method="POST" class="form-admin">
                    @csrf
                    @if(isset($service)) @method('PUT') @endif

                    <div class="row g-3">
                        <div class="col-12">
                            <label>Service Title *</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title', $service->title ?? '') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label>Icon Class (Bootstrap Icons)</label>
                            <input type="text" name="icon" class="form-control" value="{{ old('icon', $service->icon ?? '') }}" placeholder="bi bi-code-slash">
                        </div>
                        <div class="col-md-6">
                            <label>Price Range</label>
                            <input type="text" name="price_range" class="form-control" value="{{ old('price_range', $service->price_range ?? '') }}" placeholder="$500">
                        </div>
                        <div class="col-12">
                            <label>Description *</label>
                            <textarea name="description" class="form-control" rows="4" required>{{ old('description', $service->description ?? '') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label>Features (one per line)</label>
                            <textarea name="features" class="form-control" rows="5">{{ old('features', $service->features ?? '') }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label>Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $service->sort_order ?? 0) }}">
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check form-switch">
                                <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1"
                                       {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
                                <label for="is_active">Active</label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary-custom w-100 mt-4">
                        <i class="bi bi-check2-circle"></i> {{ isset($service) ? 'Update' : 'Create' }} Service
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

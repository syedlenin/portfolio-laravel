@extends('admin.layouts.admin')

@section('title', isset($skill) ? 'Edit Skill' : 'Add Skill')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.skills.index') }}" style="color:var(--text-muted)">Skills</a></li>
<li class="breadcrumb-item active">{{ isset($skill) ? 'Edit' : 'Add' }}</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">{{ isset($skill) ? 'Edit Skill' : 'Add Skill' }}</h4>
    <a href="{{ route('admin.skills.index') }}" class="btn btn-outline-custom btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="admin-card-body">
                <form action="{{ isset($skill) ? route('admin.skills.update', $skill) : route('admin.skills.store') }}" method="POST" class="form-admin">
                    @csrf
                    @if(isset($skill)) @method('PUT') @endif

                    <div class="mb-3">
                        <label>Skill Name *</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $skill->name ?? '') }}" placeholder="e.g., Laravel" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label>Category *</label>
                        <select name="category" class="form-select" required>
                            @foreach(['backend','frontend','database','devops','security','other'] as $cat)
                            <option value="{{ $cat }}" {{ old('category', $skill->category ?? '') == $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Proficiency Level *</label>
                        <select name="level" class="form-select" required>
                            @foreach(['beginner','intermediate','advanced','expert'] as $lvl)
                            <option value="{{ $lvl }}" {{ old('level', $skill->level ?? 'intermediate') == $lvl ? 'selected' : '' }}>{{ ucfirst($lvl) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Percentage ({{ old('percentage', $skill->percentage ?? 80) }}%) *</label>
                        <input type="range" name="percentage" class="form-range" min="0" max="100" step="5"
                               value="{{ old('percentage', $skill->percentage ?? 80) }}"
                               oninput="this.previousElementSibling.textContent='Percentage ('+this.value+'%) *'">
                    </div>

                    <div class="mb-3">
                        <label>Icon Class (Bootstrap Icons)</label>
                        <input type="text" name="icon_class" class="form-control"
                               value="{{ old('icon_class', $skill->icon_class ?? '') }}" placeholder="bi bi-code-slash">
                        <div class="form-text text-muted">Visit <a href="https://icons.getbootstrap.com" target="_blank">Bootstrap Icons</a> for icon classes</div>
                    </div>

                    <div class="mb-3">
                        <label>Description (optional)</label>
                        <textarea name="description" class="form-control" rows="2">{{ old('description', $skill->description ?? '') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label>Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $skill->sort_order ?? 0) }}">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check2-circle"></i> {{ isset($skill) ? 'Update Skill' : 'Add Skill' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('admin.layouts.admin')

@section('title', 'Skills')
@section('breadcrumb')
<li class="breadcrumb-item active">Skills</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">Skills</h4>
        <p style="color:var(--text-muted);font-size:0.85rem;margin:0">Manage technical skills displayed on your portfolio</p>
    </div>
    <a href="{{ route('admin.skills.create') }}" class="btn btn-primary-custom">
        <i class="bi bi-plus-lg"></i> Add Skill
    </a>
</div>

<div class="admin-card">
    <div class="admin-card-body p-0">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Skill</th>
                    <th>Category</th>
                    <th>Level</th>
                    <th>Proficiency</th>
                    <th>Order</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($skills as $skill)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($skill->icon_class)
                            <div style="width:32px;height:32px;background:rgba(108,99,255,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--accent-primary)">
                                <i class="{{ $skill->icon_class }}"></i>
                            </div>
                            @endif
                            <span style="font-weight:500">{{ $skill->name }}</span>
                        </div>
                    </td>
                    <td><span class="badge-status badge-read">{{ ucfirst($skill->category) }}</span></td>
                    <td><span class="badge-status badge-active">{{ ucfirst($skill->level ?? 'intermediate') }}</span></td>
                    <td style="min-width:140px">
                        <div class="d-flex align-items-center gap-2">
                            <div style="flex:1;height:6px;background:var(--bg-tertiary);border-radius:3px;overflow:hidden">
                                <div style="height:100%;width:{{ $skill->percentage }}%;background:var(--gradient-primary);border-radius:3px"></div>
                            </div>
                            <span style="font-size:0.75rem;font-weight:600;min-width:30px">{{ $skill->percentage }}%</span>
                        </div>
                    </td>
                    <td>{{ $skill->sort_order }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.skills.edit', $skill) }}" class="btn-action btn btn-sm" style="background:rgba(108,99,255,0.1);color:var(--accent-primary)"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.skills.destroy', $skill) }}" method="POST" onsubmit="return confirm('Delete this skill?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action btn btn-sm" style="background:rgba(239,68,68,0.1);color:#ef4444"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-5" style="color:var(--text-muted)">No skills yet. <a href="{{ route('admin.skills.create') }}">Add your first skill</a>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

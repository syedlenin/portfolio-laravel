@extends('admin.layouts.admin')

@section('title', 'Services')
@section('breadcrumb')
<li class="breadcrumb-item active">Services</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">Services</h4>
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary-custom"><i class="bi bi-plus-lg"></i> Add Service</a>
</div>
<div class="admin-card">
    <div class="admin-card-body p-0">
        <table class="admin-table">
            <thead>
                <tr><th>Icon</th><th>Title</th><th>Price Range</th><th>Order</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($services as $s)
                <tr>
                    <td><div style="width:36px;height:36px;background:rgba(108,99,255,0.1);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--accent-primary)"><i class="{{ $s->icon ?? 'bi bi-code-slash' }}"></i></div></td>
                    <td>
                        <div style="font-weight:500">{{ $s->title }}</div>
                        <div style="font-size:0.75rem;color:var(--text-muted)">{{ Str::limit($s->description, 60) }}</div>
                    </td>
                    <td>{{ $s->price_range ?? '—' }}</td>
                    <td>{{ $s->sort_order }}</td>
                    <td><span class="badge-status {{ $s->is_active ? 'badge-active' : 'badge-inactive' }}">{{ $s->is_active ? 'Active' : 'Hidden' }}</span></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.services.edit', $s) }}" class="btn-action btn btn-sm" style="background:rgba(108,99,255,0.1);color:var(--accent-primary)"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.services.destroy', $s) }}" method="POST" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action btn btn-sm" style="background:rgba(239,68,68,0.1);color:#ef4444"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4" style="color:var(--text-muted)">No services yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

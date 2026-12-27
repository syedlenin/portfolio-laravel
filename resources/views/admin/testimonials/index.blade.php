@extends('admin.layouts.admin')

@section('title', 'Testimonials')
@section('breadcrumb')
<li class="breadcrumb-item active">Testimonials</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">Testimonials</h4>
    <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary-custom"><i class="bi bi-plus-lg"></i> Add Testimonial</a>
</div>

<div class="admin-card">
    <div class="admin-card-body p-0">
        <table class="admin-table">
            <thead>
                <tr><th>Client</th><th>Content</th><th>Rating</th><th>Order</th><th>Status</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($testimonials as $t)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($t->client_avatar)
                            <img src="{{ asset('storage/'.$t->client_avatar) }}" alt="" style="width:36px;height:36px;border-radius:50%;object-fit:cover">
                            @else
                            <div style="width:36px;height:36px;border-radius:50%;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:0.85rem">{{ strtoupper(substr($t->client_name,0,1)) }}</div>
                            @endif
                            <div>
                                <div style="font-weight:500">{{ $t->client_name }}</div>
                                <div style="font-size:0.75rem;color:var(--text-muted)">{{ $t->client_position }}@if($t->client_company), {{ $t->client_company }}@endif</div>
                            </div>
                        </div>
                    </td>
                    <td style="max-width:250px;font-size:0.85rem;color:var(--text-muted)">{{ Str::limit($t->content, 80) }}</td>
                    <td>
                        <div style="color:#eab308">
                            @for($i=1;$i<=5;$i++) <i class="bi bi-star{{ $i <= ($t->rating ?? 5) ? '-fill' : '' }}" style="font-size:0.75rem"></i> @endfor
                        </div>
                    </td>
                    <td>{{ $t->sort_order }}</td>
                    <td><span class="badge-status {{ $t->is_published ? 'badge-active' : 'badge-inactive' }}">{{ $t->is_published ? 'Active' : 'Hidden' }}</span></td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.testimonials.edit', $t) }}" class="btn-action btn btn-sm" style="background:rgba(108,99,255,0.1);color:var(--accent-primary)"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.testimonials.destroy', $t) }}" method="POST" onsubmit="return confirm('Delete?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action btn btn-sm" style="background:rgba(239,68,68,0.1);color:#ef4444"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4" style="color:var(--text-muted)">No testimonials yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('admin.layouts.admin')

@section('title', 'Message from ' . $message->name)
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.messages.index') }}" style="color:var(--text-muted)">Messages</a></li>
<li class="breadcrumb-item active">View</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h4 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">Message Detail</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-custom btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
        <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject }}" class="btn btn-primary-custom btn-sm"><i class="bi bi-reply"></i> Reply via Email</a>
        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Delete this message?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-sm" style="background:rgba(239,68,68,0.1);color:#ef4444;border:1px solid rgba(239,68,68,0.2);border-radius:10px;padding:6px 14px"><i class="bi bi-trash"></i> Delete</button>
        </form>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h6 class="mb-1">{{ $message->subject }}</h6>
                    <small style="color:var(--text-muted)">Received {{ $message->created_at->format('F d, Y \a\t H:i') }}</small>
                </div>
                @php $statusColors = ['unread'=>'badge-pending','read'=>'badge-read','replied'=>'badge-active','archived'=>'badge-inactive'] @endphp
                <span class="badge-status {{ $statusColors[$message->status] ?? 'badge-read' }}">{{ ucfirst($message->status) }}</span>
            </div>
            <div class="admin-card-body">
                <div class="message-body" style="line-height:1.8;white-space:pre-wrap;font-size:0.95rem">{{ $message->message }}</div>
            </div>
        </div>

        @if($message->admin_notes)
        <div class="admin-card mt-3">
            <div class="admin-card-header"><h6><i class="bi bi-sticky me-2"></i>Admin Note</h6></div>
            <div class="admin-card-body">
                <p style="white-space:pre-wrap">{{ $message->admin_notes }}</p>
            </div>
        </div>
        @endif

        <!-- Update Note -->
        <div class="admin-card mt-3">
            <div class="admin-card-header"><h6>Add / Update Note</h6></div>
            <div class="admin-card-body">
                <form action="{{ route('admin.messages.note', $message) }}" method="POST" class="form-admin">
                    @csrf @method('PATCH')
                    <textarea name="admin_notes" class="form-control mb-3" rows="3" placeholder="Internal notes...">{{ $message->admin_notes }}</textarea>
                    <button type="submit" class="btn btn-outline-custom btn-sm">Save Note</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-card mb-3">
            <div class="admin-card-header"><h6>Sender Info</h6></div>
            <div class="admin-card-body">
                <div class="mb-3 text-center">
                    <div style="width:60px;height:60px;border-radius:50%;background:var(--gradient-primary);display:flex;align-items:center;justify-content:center;font-family:'Syne',sans-serif;font-weight:700;font-size:1.5rem;color:#fff;margin:0 auto 0.75rem">
                        {{ strtoupper(substr($message->name, 0, 1)) }}
                    </div>
                    <div style="font-weight:600;font-size:1rem">{{ $message->name }}</div>
                </div>
                <div class="d-flex flex-column gap-2" style="font-size:0.875rem">
                    <div><i class="bi bi-envelope me-2" style="color:var(--accent-primary)"></i><a href="mailto:{{ $message->email }}" style="color:var(--text-primary)">{{ $message->email }}</a></div>
                    @if($message->phone)<div><i class="bi bi-telephone me-2" style="color:var(--accent-primary)"></i>{{ $message->phone }}</div>@endif
                    @if($message->budget)<div><i class="bi bi-currency-dollar me-2" style="color:var(--accent-primary)"></i>Budget: {{ $message->budget }}</div>@endif
                </div>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header"><h6>Update Status</h6></div>
            <div class="admin-card-body">
                <form action="{{ route('admin.messages.status', $message) }}" method="POST" class="form-admin">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select mb-3">
                        @foreach(['unread','read','replied','archived'] as $s)
                        <option value="{{ $s }}" {{ $message->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary-custom w-100 btn-sm">Update Status</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

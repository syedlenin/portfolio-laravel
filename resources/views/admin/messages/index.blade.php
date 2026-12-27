@extends('admin.layouts.admin')

@section('title', 'Messages')
@section('breadcrumb')
<li class="breadcrumb-item active">Messages</li>
@endsection

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">Contact Messages</h4>
        <p style="color:var(--text-muted);font-size:0.85rem;margin:0">Manage incoming contact form submissions</p>
    </div>
    <div class="d-flex gap-2">
        <form action="{{ route('admin.messages.bulk-action') }}" method="POST" id="bulkForm">
            @csrf
            <div class="d-flex gap-2">
                <select name="action" class="form-select form-select-sm" style="width:auto">
                    <option value="">Bulk Action</option>
                    <option value="mark_read">Mark as Read</option>
                    <option value="delete">Delete Selected</option>
                </select>
                <button type="submit" class="btn btn-outline btn-sm" onclick="return confirmBulk()">Apply</button>
            </div>
        </form>
    </div>
</div>

<!-- Filter Tabs -->
<div class="d-flex gap-2 mb-4 flex-wrap">
    @foreach(['all','unread','read','replied','archived'] as $tab)
    <a href="{{ route('admin.messages.index', ['status' => $tab === 'all' ? '' : $tab]) }}"
       class="btn btn-sm {{ request('status', '') === ($tab === 'all' ? '' : $tab) ? 'btn-primary' : 'btn-outline' }}">
        {{ ucfirst($tab) }}
        @if($tab !== 'all')
        <span class="ms-1" style="opacity:0.7">{{ \App\Models\ContactMessage::where('status',$tab)->count() }}</span>
        @endif
    </a>
    @endforeach
</div>

<div class="admin-card">
    <div class="admin-card-body p-0">
        <table class="admin-table" style="table-layout:fixed;width:100%">
            <thead>
                <tr>
                    <th style="width:40px"><input type="checkbox" id="selectAll" onchange="toggleAll(this)"></th>
                    <th style="width:18%">From</th>
                    <th style="width:28%">Subject</th>
                    <th style="width:10%">Budget</th>
                    <th style="width:8%">Date</th>
                    <th style="width:9%">Status</th>
                    <th style="width:12%">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($messages as $msg)
                <tr style="{{ $msg->status === 'unread' ? 'background:rgba(108,99,255,0.03)' : '' }}">
                    <td><input type="checkbox" name="ids[]" value="{{ $msg->id }}" form="bulkForm" class="msg-checkbox"></td>
                    <td style="overflow:hidden">
                        <div style="font-weight:{{ $msg->status === 'unread' ? '600' : '400' }};white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $msg->name }}</div>
                        <div style="font-size:0.75rem;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $msg->email }}</div>
                    </td>
                    <td style="overflow:hidden">
                        <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-weight:{{ $msg->status === 'unread' ? '500' : '400' }}">
                            @if($msg->status === 'unread')<i class="bi bi-circle-fill me-1" style="color:var(--accent-primary);font-size:0.5rem"></i>@endif
                            {{ $msg->subject }}
                        </div>
                        <div style="font-size:0.75rem;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ Str::limit($msg->message, 60) }}</div>
                    </td>
                    <td style="font-size:0.8rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $msg->budget ?? '—' }}</td>
                    <td style="font-size:0.8rem;color:var(--text-muted)">
                        <div>{{ $msg->created_at->format('M d') }}</div>
                        <div>{{ $msg->created_at->format('H:i') }}</div>
                    </td>
                    <td>
                        @php $statusColors = ['unread'=>'badge-pending','read'=>'badge-read','replied'=>'badge-active','archived'=>'badge-inactive'] @endphp
                        <span class="badge-status {{ $statusColors[$msg->status] ?? 'badge-read' }}">{{ ucfirst($msg->status) }}</span>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.messages.show', $msg) }}" class="btn-action btn btn-sm" style="background:rgba(108,99,255,0.1);color:var(--accent-primary)" title="View"><i class="bi bi-eye"></i></a>
                            <a href="mailto:{{ $msg->email }}" class="btn-action btn btn-sm" style="background:rgba(67,203,255,0.1);color:#43CBFF" title="Reply"><i class="bi bi-reply"></i></a>
                            <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST" onsubmit="return confirm('Delete this message?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action btn btn-sm" style="background:rgba(239,68,68,0.1);color:#ef4444" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-5" style="color:var(--text-muted)"><i class="bi bi-inbox display-4 d-block mb-2"></i>No messages found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($messages->hasPages())
    <div class="admin-card-body" style="border-top:1px solid var(--border-color)">{{ $messages->links('vendor.pagination.bootstrap-5') }}</div>
    @endif
</div>

@push('scripts')
<script>
function toggleAll(cb) {
    document.querySelectorAll('.msg-checkbox').forEach(c => c.checked = cb.checked);
}
function confirmBulk() {
    const checked = document.querySelectorAll('.msg-checkbox:checked').length;
    if (!checked) { alert('Please select at least one message.'); return false; }
    const action = document.querySelector('[name="action"]').value;
    if (!action) { alert('Please select an action.'); return false; }
    if (action === 'delete') return confirm(`Delete ${checked} selected message(s)?`);
    return true;
}
</script>
@endpush
@endsection
@extends('admin.layouts.admin')

@section('title', 'Dashboard')
@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="page-heading d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4>Dashboard</h4>
        <p style="color:var(--text-muted);font-size:0.85rem;margin:0">Welcome back, {{ auth()->user()->name }}! Here's what's happening.</p>
    </div>
    <div class="text-end" style="font-size:0.8rem;color:var(--text-muted)">
        <i class="bi bi-clock"></i> {{ now()->format('D, M d Y') }}
    </div>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    @foreach([
        ['icon'=>'bi bi-folder2-open','label'=>'Total Projects','value'=>$stats['projects'] ?? 0,'color'=>'#6C63FF','bg'=>'rgba(108,99,255,0.15)'],
        ['icon'=>'bi bi-envelope','label'=>'Total Messages','value'=>$stats['messages'] ?? 0,'color'=>'#43CBFF','bg'=>'rgba(67,203,255,0.15)'],
        ['icon'=>'bi bi-chat-quote','label'=>'Testimonials','value'=>$stats['testimonials'] ?? 0,'color'=>'#FF6584','bg'=>'rgba(255,101,132,0.15)'],
        ['icon'=>'bi bi-bar-chart-line','label'=>'Skills Listed','value'=>$stats['skills'] ?? 0,'color'=>'#22c55e','bg'=>'rgba(34,197,94,0.15)'],
    ] as $stat)
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="stat-card-icon" style="background:{{ $stat['bg'] }};color:{{ $stat['color'] }}">
                <i class="{{ $stat['icon'] }}"></i>
            </div>
            <div class="stat-card-value">{{ $stat['value'] }}</div>
            <div class="stat-card-label">{{ $stat['label'] }}</div>
            <div class="stat-card-bg"><i class="{{ $stat['icon'] }}"></i></div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="stat-card-icon" style="background:rgba(234,179,8,0.15);color:#eab308">
                <i class="bi bi-envelope-exclamation"></i>
            </div>
            <div class="stat-card-value" style="color:#eab308">{{ $stats['unread_messages'] ?? 0 }}</div>
            <div class="stat-card-label">Unread Messages</div>
            <div class="stat-card-bg"><i class="bi bi-envelope-exclamation"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="stat-card-icon" style="background:rgba(108,99,255,0.15);color:var(--accent-primary)">
                <i class="bi bi-star-fill"></i>
            </div>
            <div class="stat-card-value">{{ $stats['featured'] ?? 0 }}</div>
            <div class="stat-card-label">Featured Projects</div>
            <div class="stat-card-bg"><i class="bi bi-star-fill"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="stat-card-icon" style="background:rgba(67,203,255,0.15);color:#43CBFF">
                <i class="bi bi-newspaper"></i>
            </div>
            <div class="stat-card-value">{{ $stats['blog_posts'] ?? 0 }}</div>
            <div class="stat-card-label">Blog Posts</div>
            <div class="stat-card-bg"><i class="bi bi-newspaper"></i></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="stat-card-icon" style="background:rgba(34,197,94,0.15);color:#22c55e">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-card-value">{{ $stats['subscribers'] ?? 0 }}</div>
            <div class="stat-card-label">Subscribers</div>
            <div class="stat-card-bg"><i class="bi bi-people"></i></div>
        </div>
    </div>
</div>

<div class="row g-3">
    <!-- Recent Messages -->
    <div class="col-lg-7">
        <div class="admin-card">
            <div class="admin-card-header">
                <h6><i class="bi bi-envelope me-2" style="color:var(--accent-primary)"></i>Recent Messages</h6>
                <a href="{{ route('admin.messages.index') }}" class="btn btn-sm btn-outline-custom">View All</a>
            </div>
            <div class="admin-card-body p-0">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Sender</th>
                            <th>Subject</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentMessages as $msg)
                        <tr>
                            <td>
                                <div style="font-weight:500">{{ $msg->name }}</div>
                                <div style="font-size:0.75rem;color:var(--text-muted)">{{ $msg->email }}</div>
                            </td>
                            <td style="max-width:180px">
                                <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $msg->subject }}</div>
                            </td>
                            <td style="font-size:0.8rem;color:var(--text-muted)">{{ $msg->created_at->diffForHumans() }}</td>
                            <td>
                                <span class="badge-status {{ $msg->status === 'unread' ? 'badge-pending' : 'badge-read' }}">
                                    {{ ucfirst($msg->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.messages.show', $msg) }}" class="btn-action btn btn-sm" style="background:rgba(108,99,255,0.1);color:var(--accent-primary)">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-4" style="color:var(--text-muted)">No messages yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Top Projects -->
    <div class="col-lg-5">
        <div class="admin-card h-100">
            <div class="admin-card-header">
                <h6><i class="bi bi-bar-chart me-2" style="color:#43CBFF"></i>Top Projects by Views</h6>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-sm btn-outline-custom">Manage</a>
            </div>
            <div class="admin-card-body p-0">
                <table class="admin-table">
                    <thead>
                        <tr><th>Project</th><th>Views</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse($topProjects as $project)
                        <tr>
                            <td>
                                <div style="font-weight:500;font-size:0.85rem">{{ Str::limit($project->title, 30) }}</div>
                                <div style="font-size:0.7rem;color:var(--text-muted)">{{ $project->category }}</div>
                            </td>
                            <td>
                                <span style="font-family:'Syne',sans-serif;font-weight:600">{{ number_format($project->views) }}</span>
                            </td>
                            <td>
                                <span class="badge-status {{ $project->is_published ? 'badge-active' : 'badge-inactive' }}">
                                    {{ $project->is_published ? 'Live' : 'Draft' }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center py-4" style="color:var(--text-muted)">No projects yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-3 mt-1">
    <div class="col-12">
        <div class="admin-card">
            <div class="admin-card-header">
                <h6><i class="bi bi-lightning me-2" style="color:#eab308"></i>Quick Actions</h6>
            </div>
            <div class="admin-card-body">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary-custom btn-sm"><i class="bi bi-plus"></i> New Project</a>
                    <a href="{{ route('admin.skills.create') }}" class="btn btn-outline-custom btn-sm"><i class="bi bi-plus"></i> Add Skill</a>
                    <a href="{{ route('admin.services.create') }}" class="btn btn-outline-custom btn-sm"><i class="bi bi-plus"></i> Add Service</a>
                    <a href="{{ route('admin.testimonials.create') }}" class="btn btn-outline-custom btn-sm"><i class="bi bi-plus"></i> Add Testimonial</a>
                    <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-custom btn-sm"><i class="bi bi-envelope"></i> Check Messages</a>
                    <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-custom btn-sm"><i class="bi bi-gear"></i> Site Settings</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

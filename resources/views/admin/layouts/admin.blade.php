<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Admin Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        :root {
            --sidebar-width: 260px;
            --topbar-height: 64px;
        }
        .admin-wrapper { display: flex; min-height: 100vh; }
        .admin-sidebar {
            width: var(--sidebar-width);
            background: var(--bg-secondary);
            border-right: 1px solid var(--border-color);
            position: fixed; top: 0; left: 0; height: 100vh;
            overflow-y: auto; z-index: 1000;
            transition: transform 0.3s ease;
            display: flex; flex-direction: column;
        }
        .admin-sidebar.collapsed { transform: translateX(-100%); }
        .sidebar-brand {
            padding: 1.5rem;
            border-bottom: 1px solid var(--border-color);
            display: flex; align-items: center; gap: 0.75rem;
        }
        .sidebar-brand-icon {
            width: 40px; height: 40px; border-radius: 10px;
            background: var(--gradient-primary);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; color: #fff;
        }
        .sidebar-brand-text { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1.1rem; }
        .sidebar-nav { padding: 1rem 0; flex: 1; }
        .nav-section-label {
            padding: 0.5rem 1.5rem;
            font-size: 0.7rem; font-weight: 600; letter-spacing: 0.1em;
            text-transform: uppercase; color: var(--text-muted); margin-top: 0.5rem;
        }
        .sidebar-nav-link {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.65rem 1.5rem; color: var(--text-secondary);
            text-decoration: none; font-size: 0.9rem; font-weight: 500;
            border-left: 3px solid transparent;
            transition: all 0.2s ease; position: relative;
        }
        .sidebar-nav-link:hover, .sidebar-nav-link.active {
            color: var(--accent-primary); background: rgba(108, 99, 255, 0.08);
            border-left-color: var(--accent-primary);
        }
        .sidebar-nav-link .nav-badge {
            margin-left: auto; background: var(--accent-primary);
            color: #fff; font-size: 0.7rem; padding: 2px 7px; border-radius: 10px;
        }
        .sidebar-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--border-color);
        }
        .sidebar-user {
            display: flex; align-items: center; gap: 0.75rem;
        }
        .sidebar-user-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: var(--gradient-primary);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: #fff; font-size: 0.9rem; flex-shrink: 0;
            overflow: hidden;
        }
        .sidebar-user-name { font-size: 0.85rem; font-weight: 600; }
        .sidebar-user-role { font-size: 0.7rem; color: var(--text-muted); }

        .admin-main {
            margin-left: var(--sidebar-width);
            flex: 1; display: flex; flex-direction: column;
            min-height: 100vh; transition: margin 0.3s ease;
        }
        .admin-main.expanded { margin-left: 0; }
        .admin-topbar {
            height: var(--topbar-height);
            background: var(--bg-secondary);
            border-bottom: 1px solid var(--border-color);
            display: flex; align-items: center;
            padding: 0 1.5rem; position: sticky; top: 0; z-index: 999;
            gap: 1rem;
        }
        .topbar-toggle { background: none; border: none; color: var(--text-primary); font-size: 1.2rem; cursor: pointer; padding: 0.25rem; }
        .topbar-breadcrumb { flex: 1; }
        .topbar-breadcrumb .breadcrumb { margin: 0; }
        .topbar-actions { display: flex; align-items: center; gap: 0.75rem; }
        .topbar-btn {
            background: var(--bg-tertiary); border: 1px solid var(--border-color);
            color: var(--text-primary); width: 38px; height: 38px;
            border-radius: 10px; display: flex; align-items: center; justify-content: center;
            cursor: pointer; text-decoration: none; font-size: 1rem;
            transition: all 0.2s; position: relative;
        }
        .topbar-btn:hover { background: var(--accent-primary); border-color: var(--accent-primary); color: #fff; }
        .notification-badge {
            position: absolute; top: -4px; right: -4px;
            background: #FF6584; color: #fff; font-size: 0.6rem;
            width: 16px; height: 16px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }
        .admin-content {
            flex: 1; padding: 1.5rem;
            background: var(--bg-primary);
        }
        .page-heading { margin-bottom: 1.5rem; }
        .page-heading h4 { font-family: 'Syne', sans-serif; font-weight: 700; margin: 0; }
        .stat-card {
            background: var(--bg-secondary); border: 1px solid var(--border-color);
            border-radius: 16px; padding: 1.25rem; position: relative; overflow: hidden;
        }
        .stat-card-icon {
            width: 48px; height: 48px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; margin-bottom: 0.75rem;
        }
        .stat-card-value { font-family: 'Syne', sans-serif; font-size: 1.8rem; font-weight: 700; line-height: 1; }
        .stat-card-label { font-size: 0.8rem; color: var(--text-muted); margin-top: 0.25rem; }
        .stat-card-bg { position: absolute; right: -10px; bottom: -10px; font-size: 5rem; opacity: 0.05; }
        .admin-table { width: 100%; }
        .admin-table thead th {
            background: var(--bg-tertiary); color: var(--text-muted);
            font-size: 0.75rem; font-weight: 600; text-transform: uppercase;
            letter-spacing: 0.05em; padding: 0.875rem 1rem; border: none;
        }
        .admin-table tbody td {
            padding: 0.875rem 1rem; border-bottom: 1px solid var(--border-color);
            vertical-align: middle; color: var(--text-primary); font-size: 0.875rem;
        }
        .admin-table tbody tr:last-child td { border-bottom: none; }
        .admin-table tbody tr:hover td { background: rgba(108,99,255,0.04); }
        .admin-card {
            background: var(--bg-secondary); border: 1px solid var(--border-color);
            border-radius: 16px; overflow: hidden;
        }
        .admin-card-header {
            padding: 1rem 1.25rem; border-bottom: 1px solid var(--border-color);
            display: flex; align-items: center; justify-content: space-between;
        }
        .admin-card-header h6 { margin: 0; font-family: 'Syne', sans-serif; font-weight: 600; }
        .admin-card-body { padding: 1.25rem; }
        .btn-action {
            width: 32px; height: 32px; border-radius: 8px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 0.8rem; border: 1px solid transparent;
        }
        .badge-status {
            font-size: 0.7rem; padding: 4px 10px; border-radius: 20px; font-weight: 600;
        }
        .badge-active { background: rgba(34,197,94,0.15); color: #22c55e; }
        .badge-inactive { background: rgba(239,68,68,0.15); color: #ef4444; }
        .badge-pending { background: rgba(234,179,8,0.15); color: #eab308; }
        .badge-read { background: rgba(108,99,255,0.15); color: var(--accent-primary); }
        .form-admin .form-control, .form-admin .form-select, .form-admin textarea {
            background: var(--bg-tertiary); border: 1px solid var(--border-color);
            color: var(--text-primary); border-radius: 10px; padding: 0.625rem 0.875rem;
        }
        .form-admin .form-control:focus, .form-admin .form-select:focus, .form-admin textarea:focus {
            background: var(--bg-tertiary); border-color: var(--accent-primary);
            color: var(--text-primary); box-shadow: 0 0 0 3px rgba(108,99,255,0.15);
        }
        .form-admin label { font-size: 0.85rem; font-weight: 500; margin-bottom: 0.375rem; color: var(--text-secondary); }
        .image-preview-box {
            width: 100%; aspect-ratio: 16/9;
            border: 2px dashed var(--border-color); border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; overflow: hidden; position: relative;
            background: var(--bg-tertiary);
        }
        .image-preview-box img { width: 100%; height: 100%; object-fit: cover; }
        .image-preview-box .upload-placeholder { text-align: center; color: var(--text-muted); }
        @media (max-width: 991px) {
            .admin-sidebar { transform: translateX(-100%); }
            .admin-sidebar.show { transform: translateX(0); }
            .admin-main { margin-left: 0; }
            .sidebar-overlay { display: block !important; }
        }
        .sidebar-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.5); z-index: 999;
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="admin-wrapper">
    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon"><i class="bi bi-code-slash"></i></div>
            <div>
                <div class="sidebar-brand-text">Portfolio</div>
                <div style="font-size:0.7rem;color:var(--text-muted)">Admin Panel</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">Main</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="nav-section-label">Content</div>
            <a href="{{ route('admin.projects.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                <i class="bi bi-folder2-open"></i> Projects
            </a>
            <a href="{{ route('admin.skills.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.skills.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line"></i> Skills
            </a>
            <a href="{{ route('admin.services.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                <i class="bi bi-briefcase"></i> Services
            </a>
            <a href="{{ route('admin.testimonials.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                <i class="bi bi-chat-quote"></i> Testimonials
            </a>

            <a href="{{ route('admin.blog.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.blog.*') ? 'active' : '' }}">
                <i class="bi bi-pencil-square"></i> Blog Posts
            </a>

            <div class="nav-section-label">Communication</div>
            <a href="{{ route('admin.messages.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                <i class="bi bi-envelope"></i> Messages
                @php $unreadCount = \App\Models\ContactMessage::where('status','unread')->count(); @endphp
                @if($unreadCount > 0)
                <span class="nav-badge">{{ $unreadCount }}</span>
                @endif
            </a>

            <div class="nav-section-label">System</div>
            <a href="{{ route('admin.settings.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i> Settings
            </a>
            <a href="{{ route('admin.profile.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i> My Profile
            </a>
            <a href="{{ route('home') }}" target="_blank" class="sidebar-nav-link">
                <i class="bi bi-box-arrow-up-right"></i> View Site
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="sidebar-user-avatar">
                    @if(auth()->user()->avatar ?? false)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar">
                    @else
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    @endif
                </div>
                <div>
                    <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                    <div class="sidebar-user-role">Administrator</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- Main Content -->
    <main class="admin-main" id="adminMain">
        <!-- Topbar -->
        <div class="admin-topbar">
            <button class="topbar-toggle" onclick="toggleSidebar()">
                <i class="bi bi-list"></i>
            </button>
            <div class="topbar-breadcrumb">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0" style="font-size:0.85rem">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color:var(--text-muted)">Admin</a></li>
                        @yield('breadcrumb')
                    </ol>
                </nav>
            </div>
            <div class="topbar-actions">
                <a href="{{ route('admin.messages.index') }}" class="topbar-btn" title="Messages">
                    <i class="bi bi-envelope"></i>
                    @if($unreadCount ?? 0 > 0)
                    <span class="notification-badge">{{ $unreadCount }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.settings.index') }}" class="topbar-btn" title="Settings">
                    <i class="bi bi-gear"></i>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="topbar-btn" title="Logout">
                        <i class="bi bi-box-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Page Content -->
        <div class="admin-content">
            @if(session('success'))
            <div class="alert alert-success-custom alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
            @endif
            @if(session('error'))
            <div class="alert alert-danger-custom alert-dismissible fade show mb-3" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSidebar() {
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    sidebar.classList.toggle('show');
    overlay.style.display = sidebar.classList.contains('show') ? 'block' : 'none';
}
// Auto-dismiss alerts
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(a => {
        const bsAlert = bootstrap.Alert.getOrCreateInstance(a);
        bsAlert.close();
    });
}, 4000);
</script>
@stack('scripts')
</body>
</html>

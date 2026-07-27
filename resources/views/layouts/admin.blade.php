<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - NV Coffee POS')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 72px;
            --sidebar-bg: #0f172a;
            --sidebar-bg-gradient: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            --sidebar-hover: rgba(59, 130, 246, 0.15);
            --sidebar-active: #3b82f6;
            --text-color: #e2e8f0;
            --text-muted: #94a3b8;
        }

        body {
            min-height: 100vh;
            overflow-x: hidden;
            background: #f8fafc;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: var(--sidebar-bg-gradient);
            color: var(--text-color);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            overflow-x: hidden;
            overflow-y: auto;
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.25);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar-header {
            padding: 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 72px;
        }

        .sidebar-brand {
            font-size: 1.2rem;
            font-weight: 800;
            color: #fff;
            text-decoration: none;
            white-space: nowrap;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            letter-spacing: -0.5px;
            transition: all 0.3s ease;
        }

        .sidebar-brand .brand-icon {
            width: 36px;
            height: 36px;
            background: var(--sidebar-active);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        .sidebar-brand span {
            background: linear-gradient(135deg, #60a5fa, #3b82f6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .sidebar.collapsed .sidebar-brand .brand-text {
            opacity: 0;
            width: 0;
            margin: 0;
            display: none;
        }

        .sidebar-nav {
            padding: 1.25rem 0.75rem;
            list-style: none;
            margin: 0;
        }

        .sidebar-nav-item {
            margin: 0.35rem 0;
            position: relative;
        }

        .sidebar-nav-link {
            display: flex;
            align-items: center;
            padding: 0.85rem 1rem;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.25s ease;
            white-space: nowrap;
            overflow: hidden;
            position: relative;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .sidebar-nav-link:hover {
            background: var(--sidebar-hover);
            color: #e2e8f0;
            transform: translateX(4px);
        }

        .sidebar-nav-link.active {
            background: var(--sidebar-active);
            color: #fff;
            box-shadow: 0 4px 16px rgba(59, 130, 246, 0.35);
        }

        .sidebar-nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 60%;
            background: #fff;
            border-radius: 0 4px 4px 0;
        }

        .sidebar-nav-link i {
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }

        .sidebar-nav-text {
            margin-left: 0.85rem;
            opacity: 1;
            transition: opacity 0.2s ease, margin 0.3s ease;
        }

        .sidebar.collapsed .sidebar-nav-text {
            opacity: 0;
            width: 0;
            margin: 0;
            display: none;
        }

        .sidebar.collapsed .sidebar-nav-link {
            justify-content: center;
            padding: 0.85rem;
        }

        .sidebar.collapsed .sidebar-nav-link i {
            margin: 0;
        }

        .sidebar.collapsed .sidebar-nav-item {
            margin: 0.5rem 0.5rem;
        }

        .sidebar-footer {
            padding: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            position: absolute;
            bottom: 0;
            width: 100%;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            min-height: 100vh;
        }

        .main-content.expanded {
            margin-left: var(--sidebar-collapsed-width);
        }

        .top-bar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.85rem 1.75rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }

        .content-area {
            padding: 1.75rem;
        }

        @media (max-width: 767.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0 !important;
            }
            .top-bar {
                padding: 0.85rem 1.25rem;
            }
            .content-area {
                padding: 1.25rem;
            }
        }

        @media (min-width: 768px) {
            .sidebar {
                transform: translateX(0) !important;
            }
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            backdrop-filter: blur(4px);
        }

        .sidebar-backdrop.show {
            display: block;
        }

        .btn-sidebar-toggle {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #475569;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .btn-sidebar-toggle:hover {
            background: #e2e8f0;
            color: #1e293b;
            transform: scale(1.05);
        }

        .card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            transition: all 0.25s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar Backdrop (mobile only) -->
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
                    <span class="brand-icon">
                        <i class="bi bi-cup-hot-fill text-white"></i>
                    </span>
                    <span class="brand-text">NV <span>Coffee</span></span>
                </a>
            </div>

            <ul class="sidebar-nav">
                <li class="sidebar-nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span class="sidebar-nav-text">Dashboard</span>
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a href="{{ route('admin.menu.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.menu.*') ? 'active' : '' }}">
                        <i class="bi bi-cup-hot"></i>
                        <span class="sidebar-nav-text">Menu</span>
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a href="{{ route('admin.users.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="bi bi-people"></i>
                        <span class="sidebar-nav-text">Users</span>
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a href="{{ route('admin.reports.index') }}" class="sidebar-nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text"></i>
                        <span class="sidebar-nav-text">Reports</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-nav-link w-100 border-0 bg-transparent p-0">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="sidebar-nav-text">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="main-content flex-grow-1" id="mainContent">
            <div class="top-bar">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-sm btn-sidebar-toggle" id="sidebarToggle">
                        <i class="bi bi-list" id="toggleIcon"></i>
                    </button>
                    <h5 class="mb-0 fw-bold text-dark">@yield('page-title', 'Dashboard')</h5>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small d-none d-sm-inline">Welcome, {{ auth()->user()->name }}</span>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="content-area">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const toggleIcon = document.getElementById('toggleIcon');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');

        function syncIcons(collapsed) {
            const iconClass = collapsed ? 'bi-chevron-left' : 'bi-list';
            if (toggleIcon) {
                toggleIcon.classList.remove('bi-list', 'bi-chevron-left');
                toggleIcon.classList.add(iconClass);
            }
        }

        function toggleSidebar() {
            if (window.innerWidth < 768) {
                sidebar.classList.toggle('show');
                sidebarBackdrop.classList.toggle('show');
            } else {
                const isCollapsed = sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('expanded');
                syncIcons(isCollapsed);
            }
        }

        function closeSidebar() {
            sidebar.classList.remove('show');
            sidebar.classList.remove('collapsed');
            mainContent.classList.remove('expanded');
            sidebarBackdrop.classList.remove('show');
            syncIcons(false);
        }

        function resetSidebarState() {
            sidebar.classList.remove('show', 'collapsed');
            mainContent.classList.remove('expanded');
            sidebarBackdrop.classList.remove('show');
            syncIcons(false);
        }

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', toggleSidebar);
        }

        if (sidebarBackdrop) {
            sidebarBackdrop.addEventListener('click', closeSidebar);
        }

        document.addEventListener('click', function(e) {
            if (window.innerWidth < 768) {
                if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                    closeSidebar();
                }
            }
        });

        window.addEventListener('resize', function() {
            resetSidebarState();
        });
    </script>
    @yield('scripts')
</body>
</html>

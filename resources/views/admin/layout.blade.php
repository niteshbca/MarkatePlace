<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page-title', 'Admin') — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        html, body { height: 100%; margin: 0; padding: 0; }
        body {
            font-family: 'Outfit', sans-serif;
            background: #f8fafc;
            color: #1e293b;
            -webkit-font-smoothing: antialiased;
        }

        /* ── LAYOUT WRAPPER ── */
        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* ── SIDEBAR ── */
        #sidebar {
            width: 260px;
            min-width: 260px;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 60;
            transition: transform 0.25s ease;
            overflow-y: auto;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 28px 24px 24px;
            border-bottom: 1px solid #f1f5f9;
        }
        .sidebar-logo-icon {
            width: 40px; height: 40px;
            background: #2563eb;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(37,99,235,0.25);
        }
        .sidebar-logo-text {
            font-size: 1.2rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
        }
        .sidebar-logo-text span { color: #2563eb; }

        .sidebar-nav { 
            flex: 1; 
            padding: 20px 0; 
        }

        .sidebar-section-label {
            font-size: 10px;
            font-weight: 800;
            color: #94a3b8;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0 24px;
            margin: 16px 0 8px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 20px;
            margin: 2px 12px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 500;
            color: #64748b;
            text-decoration: none;
            transition: all 0.15s;
        }
        .sidebar-link svg { width: 18px; height: 18px; flex-shrink: 0; }
        .sidebar-link:hover { background: #f1f5f9; color: #1e293b; }
        .sidebar-link.active {
            background: #eff6ff;
            color: #2563eb;
            font-weight: 600;
        }

        .sidebar-footer {
            padding: 20px 16px;
            border-top: 1px solid #f1f5f9;
        }
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 14px;
            background: #f8fafc;
            border-radius: 12px;
            margin-bottom: 12px;
        }
        .sidebar-avatar {
            width: 38px; height: 38px;
            background: #dbeafe;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.85rem;
            font-weight: 800;
            color: #2563eb;
            flex-shrink: 0;
        }
        .sidebar-user-name { 
            font-size: 0.82rem; 
            font-weight: 700; 
            color: #1e293b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar-user-role { 
            font-size: 0.7rem; 
            color: #94a3b8; 
            font-weight: 500; 
        }
        .btn-logout {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 700;
            color: #ef4444;
            background: transparent;
            border: none;
            cursor: pointer;
            transition: background 0.15s;
        }
        .btn-logout:hover { background: #fef2f2; }

        /* ── MAIN AREA ── */
        .main-area {
            margin-left: 260px;
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* ── TOPBAR ── */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
            padding: 0 36px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .topbar-left { display: flex; align-items: center; gap: 16px; }
        .topbar-title { 
            font-size: 1.25rem; 
            font-weight: 800; 
            color: #0f172a; 
            letter-spacing: -0.02em;
        }
        .hamburger {
            display: none;
            padding: 8px;
            border-radius: 8px;
            background: #f1f5f9;
            border: none;
            cursor: pointer;
            color: #64748b;
        }
        .topbar-right { display: flex; align-items: center; gap: 16px; }
        .topbar-date { 
            text-align: right;
            display: none;
        }
        @media (min-width: 640px) { .topbar-date { display: block; } }
        .topbar-date-main { font-size: 0.82rem; font-weight: 700; color: #1e293b; }
        .topbar-date-sub { font-size: 0.7rem; color: #94a3b8; font-weight: 500; }
        .topbar-bell {
            width: 38px; height: 38px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: flex; align-items: center; justify-content: center;
            color: #94a3b8;
            cursor: pointer;
        }

        /* ── PAGE CONTENT ── */
        .page-content {
            padding: 36px;
            flex: 1;
        }

        /* ── FLASH MESSAGE ── */
        .flash-success {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 14px 18px;
            border-radius: 12px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 28px;
        }

        /* ── STAT CARDS ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-bottom: 32px;
        }
        @media (max-width: 1100px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 640px)  { .stats-grid { grid-template-columns: 1fr; } }

        .stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
        }
        .stat-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
        }
        .stat-label {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #94a3b8;
        }
        .stat-number {
            font-size: 2.25rem;
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.04em;
            line-height: 1;
            margin-bottom: 8px;
        }
        .stat-desc {
            font-size: 0.78rem;
            font-weight: 600;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        /* ── DATA CARD (table wrapper) ── */
        .data-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
        }
        .data-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 22px 28px;
            border-bottom: 1px solid #f1f5f9;
        }
        .data-card-title {
            font-size: 0.95rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.01em;
        }
        .data-card-link {
            font-size: 0.78rem;
            font-weight: 700;
            color: #2563eb;
            text-decoration: none;
        }
        .data-card-link:hover { text-decoration: underline; }

        /* ── TABLE ── */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead tr {
            background: #f8fafc;
        }
        .data-table thead th {
            padding: 14px 28px;
            font-size: 10px;
            font-weight: 800;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            text-align: left;
        }
        .data-table tbody tr {
            border-top: 1px solid #f1f5f9;
            transition: background 0.1s;
        }
        .data-table tbody tr:hover { background: #f8fafc; }
        .data-table tbody td {
            padding: 18px 28px;
            font-size: 0.875rem;
            color: #475569;
            vertical-align: middle;
        }

        /* ── BADGES ── */
        .badge {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 99px;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .badge-success { background: #dcfce7; color: #15803d; }
        .badge-danger  { background: #fee2e2; color: #b91c1c; }
        .badge-info    { background: #dbeafe; color: #1d4ed8; }

        /* ── FORM ELEMENTS ── */
        .form-control {
            width: 100%;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 0.9rem;
            font-family: 'Outfit', sans-serif;
            color: #1e293b;
            background: #f8fafc;
            transition: all 0.15s;
            outline: none;
        }
        .form-control:focus {
            border-color: #2563eb;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }
        .form-label {
            display: block;
            font-size: 0.7rem;
            font-weight: 800;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 8px;
        }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: all 0.15s;
            text-decoration: none;
        }
        .btn-primary {
            background: #2563eb;
            color: #fff;
            padding: 12px 24px;
            font-size: 0.875rem;
            box-shadow: 0 4px 12px rgba(37,99,235,0.2);
        }
        .btn-primary:hover { background: #1d4ed8; transform: translateY(-1px); }
        .btn-edit {
            background: #eff6ff;
            color: #2563eb;
            padding: 7px 14px;
            font-size: 0.75rem;
        }
        .btn-edit:hover { background: #2563eb; color: #fff; }
        .btn-danger {
            background: #fef2f2;
            color: #ef4444;
            padding: 7px 14px;
            font-size: 0.75rem;
        }
        .btn-danger:hover { background: #ef4444; color: #fff; }
        .btn-warning {
            background: #fffbeb;
            color: #d97706;
            padding: 7px 14px;
            font-size: 0.75rem;
        }
        .btn-warning:hover { background: #d97706; color: #fff; }
        .btn-ghost {
            background: #f1f5f9;
            color: #64748b;
            padding: 12px;
        }
        .btn-ghost:hover { background: #e2e8f0; }

        /* ── OVERLAY ── */
        #overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.35);
            z-index: 55;
        }
        #overlay.show { display: block; }

        /* ── MOBILE ── */
        @media (max-width: 1024px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.open { transform: translateX(0); }
            .main-area { margin-left: 0; }
            .hamburger { display: flex; }
            .page-content { padding: 24px 20px; }
            .topbar { padding: 0 20px; }
        }
    </style>
</head>
<body>

<div id="overlay" onclick="closeSidebar()"></div>

<div class="layout">

    <!-- ══ SIDEBAR ══ -->
    <aside id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-logo" style="text-decoration:none">
            <div class="sidebar-logo-icon">
                <svg width="20" height="20" fill="none" stroke="white" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <span class="sidebar-logo-text">Markate<span>.</span></span>
        </a>

        <nav class="sidebar-nav">
            <div class="sidebar-section-label">Dashboard</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Overview
            </a>

            <div class="sidebar-section-label" style="margin-top:24px">Management</div>
            <a href="{{ route('admin.products') }}" class="sidebar-link {{ request()->routeIs('admin.products*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                All Listings
            </a>
            <a href="{{ route('admin.users') }}" class="sidebar-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                Users
            </a>
            <a href="{{ route('admin.categories') }}" class="sidebar-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                Categories
            </a>

            <div class="sidebar-section-label" style="margin-top:24px">Site</div>
            <a href="{{ route('home') }}" target="_blank" class="sidebar-link">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Visit Website
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-user">
                <div class="sidebar-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
                <div style="min-width:0">
                    <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                    <div class="sidebar-user-role">Administrator</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- ══ MAIN ══ -->
    <div class="main-area">
        <header class="topbar">
            <div class="topbar-left">
                <button class="hamburger" onclick="toggleSidebar()">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <h1 class="topbar-title">@yield('page-title', 'Overview')</h1>
            </div>
            <div class="topbar-right">
                <div class="topbar-date">
                    <div class="topbar-date-main">{{ now()->format('l, d F Y') }}</div>
                    <div class="topbar-date-sub">Admin Panel</div>
                </div>
                <div class="topbar-bell">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </div>
            </div>
        </header>

        <main class="page-content">
            @if(session('success'))
                <div class="flash-success">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="flash-success" style="background:#fef2f2;border-color:#fecaca;color:#b91c1c">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('overlay').classList.toggle('show');
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('overlay').classList.remove('show');
}
</script>
</body>
</html>

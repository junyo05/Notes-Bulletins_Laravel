<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniPortal — @yield('title', 'Dashboard')</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --navy: #1a2744;
            --navy-mid: #243352;
            --blue: #2d4a8a;
            --blue-light: #3d6dd4;
            --accent: #4f8ef7;
            --bg: #f0f2f7;
            --white: #ffffff;
            --text: #1a2744;
            --text-muted: #6b7a99;
            --border: #dde3f0;
            --shadow: 0 4px 24px rgba(26,39,68,0.10);
            --radius: 14px;
            --sidebar-w: 240px;
        }

        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--navy);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 22px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .brand-icon {
            width: 36px; height: 36px;
            background: var(--blue-light);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
        }

        .brand-name {
            color: white;
            font-weight: 700;
            font-size: 16px;
            letter-spacing: 0.3px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 16px 12px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.15s;
        }

        .nav-link:hover { background: rgba(255,255,255,0.08); color: white; }
        .nav-link.active { background: var(--blue-light); color: white; }

        .nav-link svg { width: 18px; height: 18px; flex-shrink: 0; }

        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        .switch-role-btn {
            width: 100%;
            padding: 9px 12px;
            background: transparent;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 8px;
            color: rgba(255,255,255,0.6);
            font-size: 13px;
            cursor: pointer;
            transition: all 0.15s;
            text-align: left;
        }
        .switch-role-btn:hover { background: rgba(255,255,255,0.08); color: white; }

        /* ── MAIN ── */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ── TOPBAR ── */
        .topbar {
            background: white;
            border-bottom: 1px solid var(--border);
            padding: 0 28px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-muted);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .notif-btn {
            width: 36px; height: 36px;
            background: var(--bg);
            border: none;
            border-radius: 10px;
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            position: relative;
        }

        .notif-badge {
            position: absolute;
            top: 6px; right: 6px;
            width: 8px; height: 8px;
            background: #ef4444;
            border-radius: 50%;
            border: 2px solid white;
        }

        .user-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--navy);
            padding: 6px 14px 6px 6px;
            border-radius: 50px;
            cursor: pointer;
        }

        .user-avatar {
            width: 30px; height: 30px;
            background: var(--blue-light);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white;
            font-size: 11px;
            font-weight: 700;
        }

        .user-info { display: flex; flex-direction: column; }
        .user-name { color: white; font-size: 13px; font-weight: 600; line-height: 1.2; }
        .user-email { color: rgba(255,255,255,0.55); font-size: 11px; }

        /* ── PAGE CONTENT ── */
        .page-content {
            padding: 28px;
            flex: 1;
        }

        /* ── STAT CARDS ── */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            border-radius: var(--radius);
            padding: 22px;
            border: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .stat-label { font-size: 13px; color: var(--text-muted); margin-bottom: 8px; }
        .stat-value { font-size: 28px; font-weight: 700; color: var(--text); line-height: 1; }
        .stat-sub { font-size: 12px; color: var(--text-muted); margin-top: 6px; }

        .stat-icon {
            width: 40px; height: 40px;
            background: var(--bg);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
        }

        /* ── CARDS ── */
        .card {
            background: white;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            overflow: hidden;
        }

        .card-header {
            padding: 18px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
        }

        .card-title { font-size: 15px; font-weight: 600; }
        .card-link { font-size: 13px; color: var(--blue-light); text-decoration: none; font-weight: 500; }
        .card-link:hover { text-decoration: underline; }

        .card-body { padding: 0; }

        /* ── GRID LAYOUT ── */
        .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .three-col { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; }

        /* ── BADGES ── */
        .badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-provisional { background: #fff3cd; color: #9a6500; }
        .badge-validated { background: #d1fae5; color: #065f46; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-review { background: #dbeafe; color: #1e40af; }
        .badge-resolved { background: #d1fae5; color: #065f46; }
        .badge-submitted { background: #dbeafe; color: #1e40af; }
        .badge-locked { background: #d1fae5; color: #065f46; }
        .badge-not-submitted { background: #fee2e2; color: #991b1b; }
        .badge-inprogress { background: #fef3c7; color: #92400e; }

        /* ── LIST ROWS ── */
        .list-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 22px;
            border-bottom: 1px solid var(--border);
        }
        .list-row:last-child { border-bottom: none; }
        .list-row:hover { background: #fafbfd; }

        .list-row-left { display: flex; flex-direction: column; gap: 2px; }
        .list-row-name { font-size: 14px; font-weight: 500; }
        .list-row-sub { font-size: 12px; color: var(--text-muted); }
        .list-row-right { display: flex; align-items: center; gap: 12px; }
        .list-row-value { font-size: 15px; font-weight: 700; }

        /* ── PAGE HEADER ── */
        .page-header { margin-bottom: 24px; }
        .page-header h1 { font-size: 24px; font-weight: 700; margin-bottom: 4px; }
        .page-header p { color: var(--text-muted); font-size: 14px; }

        /* ── PROGRESS BAR ── */
        .progress-bar {
            height: 5px;
            background: var(--bg);
            border-radius: 99px;
            overflow: hidden;
            margin-top: 10px;
        }
        .progress-fill {
            height: 100%;
            background: var(--navy);
            border-radius: 99px;
        }

        /* ── ARROW LINK ── */
        .arrow-link {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 18px;
        }
        .arrow-link:hover { color: var(--blue-light); }

        /* ── BUTTONS ── */
        .btn {
            padding: 9px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.15s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-primary { background: var(--navy); color: white; }
        .btn-primary:hover { background: var(--blue); }
        .btn-outline { background: white; color: var(--text); border: 1px solid var(--border); }
        .btn-outline:hover { background: var(--bg); }
        .btn-sm { padding: 6px 12px; font-size: 13px; }
    </style>
    @stack('styles')
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">🎓</div>
        <span class="brand-name">UniPortal</span>
    </div>

    <nav class="sidebar-nav">
        @yield('nav-links')
    </nav>

    <!-- <div class="sidebar-footer">
        <a href="{{ route('welcome') }}" class="switch-role-btn">⇄ Changer de rôle</a>
    </div> -->
    <div class="sidebar-footer">
    <!-- <a href="{{ route('welcome') }}" class="switch-role-btn">Changer de Role</a> -->
    
    <form method="POST" action="{{ route('logout') }}" style="margin-top: 15px;">
        @csrf
        <button type="submit" class="switch-role-btn" style="width:100%;cursor:pointer;border:none;background:transparent;color:rgba(255,255,255,0.6);text-align:left;padding:9px 12px;border-radius:8px;border:1px solid rgba(255,255,255,0.2);font-size:13px">
            Se deconnecter
        </button>
    </form>
</div>
</aside>

<!-- MAIN -->
<div class="main-wrapper">
    <!-- TOPBAR -->
    <header class="topbar">
        <span class="topbar-title">@yield('portal-name')</span>
        <div class="topbar-right">
            <button class="notif-btn">
                🔔
                @hasSection('has-notif')
                    <span class="notif-badge"></span>
                @endif
            </button>
            <div class="user-chip">
                <div class="user-avatar">@yield('user-initials')</div>
                <div class="user-info">
                    <span class="user-name">@yield('user-name')</span>
                    <span class="user-email">@yield('user-email')</span>
                </div>
            </div>
        </div>
    </header>

    <!-- PAGE -->
    <main class="page-content">
        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>

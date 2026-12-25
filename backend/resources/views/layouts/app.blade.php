<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'لوحة التحكم') | أفق</title>
    <style>
        :root {
            --bg: #0b0d12;
            --surface: #131720;
            --surface-2: #1a202c;
            --text: #f3f5f8;
            --muted: #9aa3b2;
            --border: rgba(255,255,255,.09);
            --accent: #ff7a00;
            --ok: #22c55e;
            --warn: #eab308;
            --danger: #ef4444;
            --radius: 14px;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "IBM Plex Sans Arabic", "Tajawal", system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            display: grid;
            grid-template-columns: 250px 1fr;
            min-height: 100vh;
        }
        .sidebar {
            background: var(--surface);
            border-inline-end: 1px solid var(--border);
            padding: 1.5rem 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }
        .brand { font-size: 1.25rem; font-weight: 800; padding: 0 0.75rem 1.25rem; border-bottom: 1px solid var(--border); margin-bottom: 0.75rem; }
        .brand span { color: var(--accent); }
        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.7rem 0.9rem;
            border-radius: 10px;
            color: var(--muted);
            text-decoration: none;
            font-weight: 500;
        }
        .nav-link:hover, .nav-link.active { background: rgba(255,122,0,.14); color: var(--text); }
        .nav-link.active { color: var(--accent); }
        .main { display: flex; flex-direction: column; min-width: 0; }
        .topbar {
            height: 64px;
            padding-inline: 1.5rem;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(19,23,32,.6);
        }
        .content { padding: 1.5rem; display: grid; gap: 1.5rem; }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.25rem;
        }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; }
        .stat-label { color: var(--muted); font-size: 0.88rem; }
        .stat-value { font-size: 1.85rem; font-weight: 800; margin-top: 0.25rem; }
        .btn {
            display: inline-flex; align-items: center; gap: 0.4rem;
            padding: 0.6rem 1rem; border-radius: 10px; border: 1px solid var(--border);
            background: var(--surface-2); color: var(--text); text-decoration: none;
            font-weight: 600; cursor: pointer; font-family: inherit; font-size: 0.9rem;
        }
        .btn-primary { background: var(--accent); color: #111; border-color: transparent; }
        .btn-danger { background: rgba(239,68,68,.15); color: #fca5a5; border-color: rgba(239,68,68,.3); }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.92rem; }
        th, td { padding: 0.85rem; border-bottom: 1px solid var(--border); text-align: right; white-space: nowrap; }
        th { color: var(--muted); font-weight: 600; }
        .badge { padding: 0.2rem 0.6rem; border-radius: 999px; font-size: 0.78rem; font-weight: 600; }
        .badge-ok { background: rgba(34,197,94,.16); color: #86efac; }
        .badge-warn { background: rgba(234,179,8,.16); color: #fde047; }
        .field { display: grid; gap: 0.4rem; }
        .field label { font-size: 0.88rem; color: var(--muted); font-weight: 600; }
        .field input, .field textarea, .field select {
            width: 100%; padding: 0.65rem 0.85rem; border-radius: 10px;
            border: 1px solid var(--border); background: var(--bg); color: var(--text);
            font-family: inherit; font-size: 0.92rem;
        }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem; }
        .alert { padding: 0.8rem 1rem; border-radius: 10px; background: rgba(34,197,94,.14); border: 1px solid rgba(34,197,94,.3); color: #bbf7d0; }
        @media (max-width: 820px) {
            body { grid-template-columns: 1fr; }
            .sidebar { flex-direction: row; flex-wrap: wrap; align-items: center; }
            .brand { border-bottom: 0; padding-bottom: 0; margin-bottom: 0; }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="brand">أفق <span>ADMIN</span></div>
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">الرئيسية</a>
        <a class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}" href="{{ route('admin.projects.index') }}">المشاريع</a>
        <a class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}">الخدمات</a>
        <a class="nav-link" href="{{ url('/') }}" target="_blank" style="margin-top: auto;">عرض الموقع ↗</a>
    </aside>

    <div class="main">
        <header class="topbar">
            <strong>@yield('page_title', 'لوحة التحكم')</strong>
            @yield('topbar_actions')
        </header>

        <main class="content">
            @if(session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>

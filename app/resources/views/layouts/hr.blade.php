<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HR') — {{ config('app.name') }}</title>
    <style>
        :root { --bg:#0f172a; --panel:#1e293b; --accent:#38bdf8; --text:#e2e8f0; --muted:#94a3b8; }
        * { box-sizing: border-box; }
        body { margin: 0; font-family: system-ui, sans-serif; background: #f1f5f9; color: #0f172a; }
        .shell { display: flex; min-height: 100vh; }
        .sidebar { width: 240px; background: var(--bg); color: var(--text); padding: 1.25rem; }
        .sidebar h1 { font-size: 1.1rem; margin: 0 0 1.5rem; color: #fff; }
        .sidebar a { display: block; color: var(--muted); text-decoration: none; padding: .5rem .75rem; border-radius: 6px; margin-bottom: .25rem; }
        .sidebar a:hover, .sidebar a.active { background: var(--panel); color: #fff; }
        .main { flex: 1; padding: 1.5rem 2rem; }
        .card { background: #fff; border-radius: 8px; padding: 1.25rem; box-shadow: 0 1px 3px rgb(0 0 0 / .08); margin-bottom: 1rem; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 1rem; }
        .stat h3 { margin: 0; font-size: 1.75rem; }
        .stat p { margin: .25rem 0 0; color: var(--muted); font-size: .875rem; }
        table { width: 100%; border-collapse: collapse; font-size: .9rem; }
        th, td { text-align: left; padding: .5rem; border-bottom: 1px solid #e2e8f0; }
        .user { margin-top: 2rem; font-size: .8rem; color: var(--muted); }
        form.logout { margin-top: .75rem; }
        button.link { background: none; border: none; color: var(--accent); cursor: pointer; padding: 0; font: inherit; }
    </style>
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <h1>{{ config('app.name') }}</h1>
        <nav>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ url('/api/employees') }}" target="_blank" rel="noopener">Employees API</a>
            <a href="{{ url('/api/sites') }}" target="_blank" rel="noopener">Sites API</a>
            <a href="{{ url('/api/roster') }}" target="_blank" rel="noopener">Roster API</a>
        </nav>
        <div class="user">
            Signed in as <strong>{{ auth()->user()->username }}</strong> ({{ auth()->user()->role }})
            <form class="logout" method="post" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="link">Log out</button>
            </form>
        </div>
    </aside>
    <main class="main">
        @yield('content')
    </main>
</div>
</body>
</html>
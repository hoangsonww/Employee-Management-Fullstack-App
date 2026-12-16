<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in — {{ config('app.name') }}</title>
    <style>
        body { margin: 0; min-height: 100vh; display: flex; align-items: center; justify-content: center; font-family: system-ui, sans-serif; background: #0f172a; }
        .card { background: #fff; padding: 2rem; border-radius: 10px; width: 100%; max-width: 380px; box-shadow: 0 20px 50px rgb(0 0 0 / .35); }
        h1 { margin: 0 0 .25rem; font-size: 1.35rem; }
        p.sub { margin: 0 0 1.5rem; color: #64748b; font-size: .9rem; }
        label { display: block; font-size: .85rem; font-weight: 600; margin-bottom: .35rem; }
        input { width: 100%; padding: .6rem .75rem; border: 1px solid #cbd5e1; border-radius: 6px; margin-bottom: 1rem; }
        button { width: 100%; padding: .65rem; background: #0284c7; color: #fff; border: none; border-radius: 6px; font-weight: 600; cursor: pointer; }
        .error { background: #fef2f2; color: #b91c1c; padding: .6rem .75rem; border-radius: 6px; font-size: .85rem; margin-bottom: 1rem; }
    </style>
</head>
<body>
<div class="card">
    <h1>{{ config('app.name') }}</h1>
    <p class="sub">Workforce &amp; roster (I3E-style stack)</p>
    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif
    <form method="post" action="{{ route('login.submit') }}">
        @csrf
        <label for="username">Username</label>
        <input id="username" name="username" value="{{ old('username') }}" required autofocus>
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>
        <button type="submit">Sign in</button>
    </form>
</div>
</body>
</html>
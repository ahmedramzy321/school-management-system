<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} — Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="auth-shell">
    <div class="card auth-card">
        <div class="brand">⬡ SMS Console</div>
        <h2 style="text-align:center;">Sign in</h2>
        <p style="text-align:center; color: var(--text-dim); margin-bottom: 18px;">Enterprise School Management Platform</p>
        @if ($errors->any())
            <div style="color: var(--danger); margin-bottom: 12px;">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="{{ route('login') }}">@csrf
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group" style="display:flex; align-items:center; gap:8px;">
                <input type="checkbox" name="remember" id="remember" style="width:auto;"><label for="remember" style="margin:0;">Remember me</label>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">Sign in</button>
        </form>
        <div style="text-align:center; margin-top:14px;"><a href="{{ route('password.request') }}">Forgot password?</a></div>
    </div>
</div>
</body>
</html>

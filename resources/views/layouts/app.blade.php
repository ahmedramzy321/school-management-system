<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} — @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="app">
    @include('layouts.sidebar')
    <div class="main">
        @include('layouts.navbar')
        <div class="content">
            @if (session('success'))
                <div class="toast-stack"><div class="toast success">{{ session('success') }}</div></div>
            @endif
            @if ($errors->any())
                <div class="card" style="border-color: rgba(255,91,107,0.5); margin-bottom: 16px;">
                    <strong style="color: var(--danger);">Please fix the following:</strong>
                    <ul style="margin: 8px 0 0 16px; color: var(--text-dim);">
                        @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
</body>
</html>

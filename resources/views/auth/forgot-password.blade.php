<!doctype html><html><head><meta charset="utf-8"><title>Forgot password</title>@vite(['resources/css/app.css'])</head>
<body><div class="auth-shell"><div class="card auth-card">
<h2>Reset your password</h2>
<form method="POST" action="{{ route('password.email') }}">@csrf
<div class="form-group"><label>Email</label><input type="email" name="email" required></div>
<button class="btn btn-primary" style="width:100%; justify-content:center;">Send reset link</button>
</form></div></div></body></html>

<!doctype html><html><head><meta charset="utf-8"><title>Reset password</title>@vite(['resources/css/app.css'])</head>
<body><div class="auth-shell"><div class="card auth-card">
<h2>Set a new password</h2>
<form method="POST" action="{{ route('password.update') }}">@csrf
<input type="hidden" name="token" value="{{ $token }}">
<div class="form-group"><label>Email</label><input type="email" name="email" required></div>
<div class="form-group"><label>New password</label><input type="password" name="password" required></div>
<div class="form-group"><label>Confirm password</label><input type="password" name="password_confirmation" required></div>
<button class="btn btn-primary" style="width:100%; justify-content:center;">Reset password</button>
</form></div></div></body></html>

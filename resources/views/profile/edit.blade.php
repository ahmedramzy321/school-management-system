@extends('layouts.app')
@section('title','Profile')
@section('page_title','Your Profile')
@section('content')
<div class="card" style="max-width:640px;">
    <h1>Profile</h1>
    <form method="POST" action="{{ route('profile.update') }}">@csrf @method('PUT')
        <div class="form-group"><label>Name</label><input name="name" value="{{ old('name', $user->name) }}" required></div>
        <div class="form-group"><label>Email</label><input value="{{ $user->email }}" disabled></div>
        <div class="form-group"><label>Phone</label><input name="phone" value="{{ old('phone', $user->phone) }}"></div>
        <div class="form-group"><label>New password (optional)</label><input type="password" name="password"></div>
        <div class="form-group"><label>Confirm password</label><input type="password" name="password_confirmation"></div>
        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection

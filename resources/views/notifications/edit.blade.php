@extends('layouts.app')
@section('title','Edit Notifications')
@section('page_title','Edit Notifications')
@section('content')
    <div class="page-head"><h1>Edit Notifications</h1></div>
    <div class="card" style="max-width:720px;">
        <form method="POST" action="{{ route('notifications.update', $notification->id) }}">@csrf @method('PUT')
            <div class="form-group"><label>Name / Title</label>
                <input name="name" value="{{ old('name', $notification->name ?? '') }}" required>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('notifications.index') }}" class="btn">Cancel</a>
        </form>
    </div>
@endsection

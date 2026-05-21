@extends('layouts.app')
@section('title','Edit Users')
@section('page_title','Edit Users')
@section('content')
    <div class="page-head"><h1>Edit Users</h1></div>
    <div class="card" style="max-width:720px;">
        <form method="POST" action="{{ route('users.update', $user->id) }}">@csrf @method('PUT')
            <div class="form-group"><label>Name / Title</label>
                <input name="name" value="{{ old('name', $user->name) }}" required>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('users.index') }}" class="btn">Cancel</a>
        </form>
    </div>
@endsection

@extends('layouts.app')
@section('title','Edit Roles & Permissions')
@section('page_title','Edit Roles & Permissions')
@section('content')
    <div class="page-head"><h1>Edit Roles & Permissions</h1></div>
    <div class="card" style="max-width:720px;">
        <form method="POST" action="{{ route('roles.update', $role->id) }}">@csrf @method('PUT')
            <div class="form-group"><label>Name / Title</label>
                <input name="name" value="{{ old('name', $role->name) }}" required>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('roles.index') }}" class="btn">Cancel</a>
        </form>
    </div>
@endsection

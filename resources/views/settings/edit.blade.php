@extends('layouts.app')
@section('title','Edit Settings')
@section('page_title','Edit Settings')
@section('content')
    <div class="page-head"><h1>Edit Settings</h1></div>
    <div class="card" style="max-width:720px;">
        <form method="POST" action="{{ route('settings.update', $setting->id) }}">@csrf @method('PUT')
            <div class="form-group"><label>Name / Title</label>
                <input name="name" value="{{ old('name', $setting->name) }}" required>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('settings.index') }}" class="btn">Cancel</a>
        </form>
    </div>
@endsection

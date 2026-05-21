@extends('layouts.app')
@section('title','Edit Activity Logs')
@section('page_title','Edit Activity Logs')
@section('content')
    <div class="page-head"><h1>Edit Activity Logs</h1></div>
    <div class="card" style="max-width:720px;">
        <form method="POST" action="{{ route('activities.update', $activity->id) }}">@csrf @method('PUT')
            <div class="form-group"><label>Name / Title</label>
                <input name="name" value="{{ old('name', $activity->name ?? '') }}" required>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('activities.index') }}" class="btn">Cancel</a>
        </form>
    </div>
@endsection

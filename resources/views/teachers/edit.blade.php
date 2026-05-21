@extends('layouts.app')
@section('title','Edit Teachers')
@section('page_title','Edit Teachers')
@section('content')
    <div class="page-head"><h1>Edit Teachers</h1></div>
    <div class="card" style="max-width:720px;">
        <form method="POST" action="{{ route('teachers.update', $item->id) }}">@csrf @method('PUT')
            <div class="form-group"><label>Name / Title</label>
                <input name="name" value="{{ old('name', $item->name) }}" required>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('teachers.index') }}" class="btn">Cancel</a>
        </form>
    </div>
@endsection

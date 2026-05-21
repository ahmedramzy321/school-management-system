@extends('layouts.app')
@section('title','Edit Sections')
@section('page_title','Edit Sections')
@section('content')
    <div class="page-head"><h1>Edit Sections</h1></div>
    <div class="card" style="max-width:720px;">
        <form method="POST" action="{{ route('sections.update', $section->id) }}">@csrf @method('PUT')
            <div class="form-group"><label>Name / Title</label>
                <input name="name" value="{{ old('name', $section->name) }}" required>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('sections.index') }}" class="btn">Cancel</a>
        </form>
    </div>
@endsection

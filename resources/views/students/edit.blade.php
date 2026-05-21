@extends('layouts.app')
@section('title','Edit Students')
@section('page_title','Edit Students')
@section('content')
    <div class="page-head"><h1>Edit Students</h1></div>
    <div class="card" style="max-width:720px;">
        <form method="POST" action="{{ route('students.update', $item->id) }}">@csrf @method('PUT')
            <div class="form-group"><label>Name / Title</label>
                <input name="name" value="{{ old('name', $item->name ?? '') }}" required>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('students.index') }}" class="btn">Cancel</a>
        </form>
    </div>
@endsection

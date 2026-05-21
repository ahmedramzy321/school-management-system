@extends('layouts.app')
@section('title','Edit Exams')
@section('page_title','Edit Exams')
@section('content')
    <div class="page-head"><h1>Edit Exams</h1></div>
    <div class="card" style="max-width:720px;">
        <form method="POST" action="{{ route('exams.update', $item->id) }}">@csrf @method('PUT')
            <div class="form-group"><label>Name / Title</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $item->name ?? '') }}" required>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('exams.index') }}" class="btn">Cancel</a>
        </form>
    </div>
@endsection

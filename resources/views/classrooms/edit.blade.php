@extends('layouts.app')
@section('title','Edit Classrooms')
@section('page_title','Edit Classrooms')
@section('content')
    <div class="page-head"><h1>Edit Classrooms</h1></div>
    <div class="card" style="max-width:720px;">
        <form method="POST" action="{{ route('classrooms.update', $classroom->id) }}">@csrf @method('PUT')
            <div class="form-group"><label>Name / Title</label>
                <input name="name" value="{{ old('name', $classroom->name) }}" required>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('classrooms.index') }}" class="btn">Cancel</a>
        </form>
    </div>
@endsection

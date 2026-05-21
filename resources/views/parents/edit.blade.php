@extends('layouts.app')
@section('title','Edit Parents')
@section('page_title','Edit Parents')
@section('content')
    <div class="page-head"><h1>Edit Parents</h1></div>
    <div class="card" style="max-width:720px;">
        <form method="POST" action="{{ route('parents.update', $parent->id) }}">@csrf @method('PUT')
            <div class="form-group"><label>Name / Title</label>
                <input name="name" value="{{ old('name', $parent->name ?? '') }}" required>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('parents.index') }}" class="btn">Cancel</a>
        </form>
    </div>
@endsection

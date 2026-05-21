@extends('layouts.app')
@section('title','Edit Academic Years')
@section('page_title','Edit Academic Years')
@section('content')
    <div class="page-head"><h1>Edit Academic Years</h1></div>
    <div class="card" style="max-width:720px;">
        <form method="POST" action="{{ route('academic-years.update', $item->id) }}">@csrf @method('PUT')
            <div class="form-group"><label>Name / Title</label>
                <input type="text" name="name" value="{{ old('name', $item->name ?? '') }}" required>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('academic-years.index') }}" class="btn">Cancel</a>
        </form>
    </div>
@endsection

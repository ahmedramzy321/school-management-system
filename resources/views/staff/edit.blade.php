@extends('layouts.app')
@section('title','Edit Staff')
@section('page_title','Edit Staff')
@section('content')
    <div class="page-head"><h1>Edit Staff</h1></div>
    <div class="card" style="max-width:720px;">
        <form method="POST" action="{{ route('staff.update', $item->id) }}">@csrf @method('PUT')
            <div class="form-group"><label>Name / Title</label>
                <input name="name" value="{{ old('name', $item->name) }}" required>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('staff.index') }}" class="btn">Cancel</a>
        </form>
    </div>
@endsection

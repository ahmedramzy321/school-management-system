@extends('layouts.app')
@section('title','Edit Attendance')
@section('page_title','Edit Attendance')
@section('content')
    <div class="page-head"><h1>Edit Attendance</h1></div>
    <div class="card" style="max-width:720px;">
        <form method="POST" action="{{ route('attendance.update', $item->id) }}">
            @csrf
            @method('PUT')
            <div class="form-group"><label>Name / Title</label>
                <input name="name" value="{{ old('name', $item->name ?? '') }}" required>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('attendance.index') }}" class="btn">Cancel</a>
        </form>
    </div>
@endsection

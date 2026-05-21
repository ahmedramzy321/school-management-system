@extends('layouts.app')
@section('title','New Attendance')
@section('page_title','New Attendance')
@section('content')
    <div class="page-head"><h1>Create Attendance</h1></div>
    <div class="card" style="max-width:720px;">
        <form method="POST" action="{{ route('attendance.store') }}">@csrf
            <div class="form-group"><label>Name / Title</label><input name="name" required></div>
            <div class="form-group"><label>Notes</label><textarea name="notes" rows="4"></textarea></div>
            <button class="btn btn-primary">Save</button>
            <a href="{{ route('attendance.index') }}" class="btn">Cancel</a>
        </form>
    </div>
@endsection

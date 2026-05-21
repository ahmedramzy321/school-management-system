@extends('layouts.app')
@section('title','New Parents')
@section('page_title','New Parents')
@section('content')
    <div class="page-head"><h1>Create Parents</h1></div>
    <div class="card" style="max-width:720px;">
        <form method="POST" action="{{ route('parents.store') }}">@csrf
            <div class="form-group"><label>Name / Title</label><input name="name" required></div>
            <div class="form-group"><label>Notes</label><textarea name="notes" rows="4"></textarea></div>
            <button class="btn btn-primary">Save</button>
            <a href="{{ route('parents.index') }}" class="btn">Cancel</a>
        </form>
    </div>
@endsection

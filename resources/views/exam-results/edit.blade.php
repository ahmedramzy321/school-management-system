@extends('layouts.app')
@section('title','Edit Exam Results')
@section('page_title','Edit Exam Results')
@section('content')
    <div class="page-head"><h1>Edit Exam Results</h1></div>
    <div class="card" style="max-width:720px;">
        <form method="POST" action="{{ route('exam-results.update', $examResult->id) }}">@csrf @method('PUT')
            <div class="form-group"><label>Name / Title</label>
                <input type="text" name="name" value="{{ old('name', $examResult->name ?? '') }}" required>
            </div>
            <button class="btn btn-primary">Update</button>
            <a href="{{ route('exam-results.index') }}" class="btn">Cancel</a>
        </form>
    </div>
@endsection

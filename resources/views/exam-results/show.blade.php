@extends('layouts.app')
@section('title','Exam Results Detail')
@section('page_title','Exam Results Detail')
@section('content')
    <div class="card">
        <h1>Exam Results #{{ $examResult->id }}</h1>
        <pre class="mono">{{ json_encode($examResult, JSON_PRETTY_PRINT) }}</pre>
        <a href="{{ route('exam-results.index') }}" class="btn">Back</a>
    </div>
@endsection

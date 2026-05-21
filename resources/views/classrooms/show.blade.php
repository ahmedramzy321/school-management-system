@extends('layouts.app')
@section('title','Classrooms Detail')
@section('page_title','Classrooms Detail')
@section('content')
    <div class="card">
        <h1>Classrooms #{{ $classroom->id }}</h1>
        <pre class="mono">{{ json_encode($classroom, JSON_PRETTY_PRINT) }}</pre>
        <a href="{{ route('classrooms.index') }}" class="btn">Back</a>
    </div>
@endsection

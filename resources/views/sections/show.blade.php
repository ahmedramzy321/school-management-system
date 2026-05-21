@extends('layouts.app')
@section('title','Sections Detail')
@section('page_title','Sections Detail')
@section('content')
    <div class="card">
        <h1>Sections #{{ $section->id }}</h1>

        <div class="mono" style="margin: 12px 0;">
            <div><strong>Name:</strong> {{ $section->name ?? '—' }}</div>
            <div><strong>Capacity:</strong> {{ $section->capacity ?? '—' }}</div>
            <div><strong>Classroom:</strong> {{ $section->classroom->name ?? '—' }}</div>
            <div><strong>Students:</strong> {{ $section->students_count ?? 0 }}</div>
        </div>

        <a href="{{ route('sections.index') }}" class="btn">Back</a>
    </div>
@endsection

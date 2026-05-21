@extends('layouts.app')
@section('title','Exams Detail')
@section('page_title','Exams Detail')
@section('content')
    <div class="card">
        <h1>Exams #{{ $item->id }}</h1>
        <div class="mono" style="margin: 12px 0;">
            <div><strong>Name:</strong> {{ $item->name ?? '—' }}</div>
            <div><strong>Created:</strong> {{ $item->created_at?->format('Y-m-d') ?? '—' }}</div>
        </div>
        <a href="{{ route('exams.index') }}" class="btn">Back</a>
    </div>
@endsection

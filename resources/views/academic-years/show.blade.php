@extends('layouts.app')
@section('title','Academic Years Detail')
@section('page_title','Academic Years Detail')
@section('content')
    <div class="card">
        <h1>Academic Years #{{ $item->id }}</h1>
        <div class="mono" style="margin: 12px 0;">
            <div><strong>Name:</strong> {{ $item->name ?? '—' }}</div>
            <div><strong>Created:</strong> {{ $item->created_at?->format('Y-m-d') ?? '—' }}</div>
        </div>
        <a href="{{ route('academic-years.index') }}" class="btn">Back</a>
    </div>
@endsection

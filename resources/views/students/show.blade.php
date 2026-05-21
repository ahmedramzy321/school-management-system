@extends('layouts.app')
@section('title','Students Detail')
@section('page_title','Students Detail')
@section('content')
    <div class="card">
        <h1>Students #{{ $item->id }}</h1>
        <div class="mono" style="margin: 12px 0;">
            <div><strong>Name:</strong> {{ $item->name ?? '—' }}</div>
            <div><strong>Created:</strong> {{ $item->created_at?->format('Y-m-d') ?? '—' }}</div>
        </div>
        <a href="{{ route('students.index') }}" class="btn">Back</a>
    </div>
@endsection

@extends('layouts.app')
@section('title','Parent Details')
@section('page_title','Parent Details')
@section('content')
    <div class="card">
        <h1>Parent #{{ $parent->id }}</h1>

        <div class="mono" style="margin: 12px 0;">
            <div><strong>Name:</strong> {{ $parent->user->name ?? '—' }}</div>
            <div><strong>Email:</strong> {{ $parent->user->email ?? '—' }}</div>
            <div><strong>Relation:</strong> {{ ucfirst($parent->relation ?? '') ?: '—' }}</div>
            <div><strong>National ID:</strong> {{ $parent->national_id ?? '—' }}</div>
            <div><strong>Occupation:</strong> {{ $parent->occupation ?? '—' }}</div>
            <div><strong>Students:</strong> {{ $parent->students?->count() ?? 0 }}</div>
        </div>

        <a href="{{ route('parents.index') }}" class="btn">Back</a>
    </div>
@endsection

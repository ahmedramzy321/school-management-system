@extends('layouts.app')
@section('title','Subjects Detail')
@section('page_title','Subjects Detail')
@section('content')
    <div class="card">
        <h1>Subjects #{{ $item->id }}</h1>

        <div class="mono" style="margin: 12px 0;">
            <div><strong>Code:</strong> {{ $item->code ?? '—' }}</div>
            <div><strong>Name:</strong> {{ $item->name ?? '—' }}</div>
            <div><strong>Credits:</strong> {{ $item->credits ?? '—' }}</div>
            <div><strong>Description:</strong> {{ $item->description ?? '—' }}</div>
            <div><strong>Academic Year ID:</strong> {{ $item->academic_year_id ?? '—' }}</div>
        </div>

        <a href="{{ route('subjects.index') }}" class="btn">Back</a>
    </div>
@endsection

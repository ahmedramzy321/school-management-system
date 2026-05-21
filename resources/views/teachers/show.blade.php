@extends('layouts.app')
@section('title','Teachers Detail')
@section('page_title','Teachers Detail')
@section('content')
    <div class="card">
        <h1>Teachers #{{ $item->id }}</h1>

        <div class="mono" style="margin: 12px 0;">
            <div><strong>Name:</strong> {{ $item->user->name ?? '—' }}</div>
            <div><strong>Email:</strong> {{ $item->user->email ?? '—' }}</div>
            <div><strong>Employee Code:</strong> {{ $item->employee_code ?? '—' }}</div>
            <div><strong>National ID:</strong> {{ $item->national_id ?? '—' }}</div>
            <div><strong>Specialization:</strong> {{ $item->specialization ?? '—' }}</div>
            <div><strong>Qualification:</strong> {{ $item->qualification ?? '—' }}</div>
            <div><strong>Salary:</strong> {{ isset($item->salary) ? number_format((float) $item->salary, 2) : '—' }}</div>
            <div><strong>Hired At:</strong> {{ $item->hired_at ?? '—' }}</div>
        </div>

        <a href="{{ route('teachers.index') }}" class="btn">Back</a>
    </div>
@endsection

@extends('layouts.app')
@section('title','Staff Detail')
@section('page_title','Staff Detail')
@section('content')
    <div class="card">
        <h1>Staff #{{ $item->id }}</h1>

        <div class="mono" style="margin: 12px 0;">
            <div><strong>Name:</strong> {{ $item->user->name ?? '—' }}</div>
            <div><strong>Email:</strong> {{ $item->user->email ?? '—' }}</div>
            <div><strong>Employee Code:</strong> {{ $item->employee_code ?? '—' }}</div>
            <div><strong>National ID:</strong> {{ $item->national_id ?? '—' }}</div>
            <div><strong>Position:</strong> {{ $item->position ?? '—' }}</div>
            <div><strong>Department:</strong> {{ $item->department ?? '—' }}</div>
            <div><strong>Salary:</strong> {{ isset($item->salary) ? number_format((float) $item->salary, 2) : '—' }}</div>
            <div><strong>Hired At:</strong> {{ $item->hired_at ?? '—' }}</div>
        </div>

        <a href="{{ route('staff.index') }}" class="btn">Back</a>
    </div>
@endsection

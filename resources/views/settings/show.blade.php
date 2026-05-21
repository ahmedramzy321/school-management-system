@extends('layouts.app')
@section('title','Settings Detail')
@section('page_title','Settings Detail')
@section('content')
    <div class="card">
        <h1>Settings #{{ $setting->id }}</h1>

        <div class="mono" style="margin: 12px 0;">
            <div><strong>Key:</strong> {{ $setting->key ?? '—' }}</div>
            <div><strong>Value:</strong> {{ $setting->value ?? '—' }}</div>
            <div><strong>Type:</strong> {{ $setting->type ?? '—' }}</div>
            <div><strong>Group:</strong> {{ $setting->group ?? '—' }}</div>
            <div><strong>Description:</strong> {{ $setting->description ?? '—' }}</div>
        </div>

        <a href="{{ route('settings.index') }}" class="btn">Back</a>
    </div>
@endsection

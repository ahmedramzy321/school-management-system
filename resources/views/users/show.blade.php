@extends('layouts.app')
@section('title','Users Detail')
@section('page_title','Users Detail')
@section('content')
    <div class="card">
        <h1>Users #{{ $user->id }}</h1>

        <div class="mono" style="margin: 12px 0;">
            <div><strong>Name:</strong> {{ $user->name ?? '—' }}</div>
            <div><strong>Email:</strong> {{ $user->email ?? '—' }}</div>
            <div><strong>Phone:</strong> {{ $user->phone ?? '—' }}</div>
            <div><strong>Active:</strong> {{ $user->is_active ? 'Yes' : 'No' }}</div>
            <div><strong>Last Login:</strong> {{ $user->last_login_at ?? '—' }}</div>
        </div>

        <a href="{{ route('users.index') }}" class="btn">Back</a>
    </div>
@endsection

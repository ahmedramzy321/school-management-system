@extends('layouts.app')
@section('title','Roles & Permissions Detail')
@section('page_title','Roles & Permissions Detail')
@section('content')
    <div class="card">
        <h1>Roles & Permissions #{{ $role->id }}</h1>

        <div class="mono" style="margin: 12px 0;">
            <div><strong>Name:</strong> {{ $role->name ?? '—' }}</div>
            <div><strong>Users:</strong> {{ $role->users_count ?? 0 }}</div>
            <div><strong>Permissions:</strong> {{ $role->permissions_count ?? 0 }}</div>
        </div>

        <a href="{{ route('roles.index') }}" class="btn">Back</a>
    </div>
@endsection

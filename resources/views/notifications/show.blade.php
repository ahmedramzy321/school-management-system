@extends('layouts.app')
@section('title','Notifications Detail')
@section('page_title','Notifications Detail')
@section('content')
    <div class="card">
        <h1>Notifications #{{ $notification->id }}</h1>
        <pre class="mono">{{ json_encode($notification, JSON_PRETTY_PRINT) }}</pre>
        <a href="{{ route('notifications.index') }}" class="btn">Back</a>
    </div>
@endsection

@extends('layouts.app')
@section('title','Activity Logs Detail')
@section('page_title','Activity Logs Detail')
@section('content')
    <div class="card">
        <h1>Activity Logs #{{ $activity->id }}</h1>
        <pre class="mono">{{ json_encode($activity, JSON_PRETTY_PRINT) }}</pre>
        <a href="{{ route('activities.index') }}" class="btn">Back</a>
    </div>
@endsection

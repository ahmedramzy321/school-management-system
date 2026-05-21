@extends('layouts.app')
@section('title','Notifications')
@section('page_title','Notifications')
@section('content')
    <div class="page-head">
        <h1>Notifications</h1>
        <a class="btn btn-primary" href="{{ route('notifications.create') }}">+ New</a>
    </div>
    <div class="card">
        <form method="GET" style="display:flex; gap:10px; margin-bottom: 14px;">
            <input type="search" name="search" placeholder="Search…" value="{{ request('search') }}">
            <button class="btn">Search</button>
        </form>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>ID</th><th>Name</th><th>Created</th><th></th></tr></thead>
                <tbody>
                    @forelse(($items ?? []) as $item)
                        <tr>
                            <td>#{{ $item->id }}</td>
                            <td>{{ $item->name ?? $item->title ?? $item->code ?? '—' }}</td>
                            <td>{{ $item->created_at?->format('Y-m-d') }}</td>
                            <td style="text-align:right;">
                                <a class="btn" href="{{ route('notifications.edit', $item->id) }}">Edit</a>
                                <form action="{{ route('notifications.destroy', $item->id) }}" method="POST" style="display:inline;" data-confirm="Delete this record?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="text-align:center; color: var(--text-dim); padding: 30px;">No records yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(isset($items) && method_exists($items,'links'))
            <div style="margin-top: 14px;">{{ $items->links() }}</div>
        @endif
    </div>
@endsection

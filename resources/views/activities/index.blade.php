@extends('layouts.app')
@section('title','Activity Logs')
@section('page_title','Activity Logs')
@section('content')
    <div class="page-head">
        <h1>Activity Logs</h1>
        <a class="btn btn-primary" href="{{ route('activities.create') }}">+ New</a>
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
                    <?php $items = $items ?? []; ?>
                    <?php if (count($items)): ?>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td>#{{ $item->id }}</td>
                                <td>{{ $item->name ?? $item->title ?? $item->code ?? '—' }}</td>
                                <td>{{ isset($item->created_at) ? $item->created_at->format('Y-m-d') : '' }}</td>
                                <td style="text-align:right;">
                                    <a class="btn" href="{{ route('activities.edit', $item->id) }}">Edit</a>
                                    <form action="{{ route('activities.destroy', $item->id) }}" method="POST" style="display:inline;" data-confirm="Delete this record?">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4" style="text-align:center; color: var(--text-dim); padding: 30px;">No records yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if (isset($items) && method_exists($items, 'links')): ?>
            <div style="margin-top: 14px;">{{ $items->links() }}</div>
        <?php endif; ?>
    </div>
@endsection

@extends('layouts.app')
@section('title','Academic Years')
@section('page_title','Academic Years')
@section('content')
    <div class="page-head">
        <h1>Academic Years</h1>
        <a class="btn btn-primary" href="{{ route('academic-years.create') }}">+ New</a>
    </div>
    <div class="card">
        <form method="GET" style="display:flex; gap:10px; margin-bottom: 14px;">
            <input type="search" name="search" placeholder="Search…" value="{{ request('search') }}">
            <button class="btn">Search</button>
        </form>
        <div class="table-wrap">
            @php /** @var \Illuminate\Support\Collection|\Illuminate\Pagination\LengthAwarePaginator|array $items */ @endphp
            <table class="table">
                <thead><tr><th>ID</th><th>Name</th><th>Created</th><th></th></tr></thead>
                <tbody>
                    @if(!empty($items) && count($items))
                        @foreach($items as $item)
                            <tr>
                                <td>#{{ $item->id ?? '—' }}</td>
                                <td>{{ $item->name ?? $item->title ?? $item->code ?? '—' }}</td>
                                <td>{{ $item->created_at?->format('Y-m-d') ?? '—' }}</td>
                                <td style="text-align:right;">
                                    <a class="btn" href="{{ route('academic-years.edit', $item->id) }}">Edit</a>
                                    <form action="{{ route('academic-years.destroy', $item->id) }}" method="POST" style="display:inline;" data-confirm="Delete this record?">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr><td colspan="4" style="text-align:center; color: var(--text-dim); padding: 30px;">No records yet.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
        @if(isset($items) && is_object($items) && method_exists($items,'links'))
            <div style="margin-top: 14px;">{{ $items->links() }}</div>
        @endif
    </div>
@endsection

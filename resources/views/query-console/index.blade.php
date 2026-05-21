@extends('layouts.app')
@section('title','Query Console')
@section('page_title','SQL Query Console')
@section('content')
    <div class="page-head">
        <h1>Query Console</h1>
        <span class="badge warning">READ-ONLY · SELECT only</span>
    </div>
    <div class="card">
        <form id="qc-form" style="display:flex; flex-direction:column; gap:12px;">
            @csrf
            <div style="display:flex; gap:12px; align-items:center;">
                <label style="margin:0; color: var(--text-dim);">Connection:</label>
                <select name="connection" style="max-width:200px;">
                    <option value="mysql">MySQL (primary)</option>
                    <option value="sqlsrv">SQL Server (enterprise)</option>
                </select>
                <span style="color: var(--text-dim); font-size:.85rem;">Tip: Ctrl/Cmd + Enter to run</span>
            </div>
            <textarea name="sql" class="query-editor" placeholder="SELECT * FROM students LIMIT 10;"></textarea>
            <div><button type="submit" class="btn btn-primary">▶ Run query</button></div>
        </form>

        <div class="query-meta" id="qc-meta" style="display:none;">
            <span>⏱ <strong id="qc-time">0</strong> ms</span>
            <span>↩ <strong id="qc-rows">0</strong> rows</span>
            <span id="qc-status"></span>
        </div>

        <div id="qc-output" style="margin-top: 16px;"></div>
    </div>

<script type="module">
const form = document.getElementById('qc-form');
const meta = document.getElementById('qc-meta');
const out  = document.getElementById('qc-output');

form.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') { e.preventDefault(); form.requestSubmit(); }
});

form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const fd = new FormData(form);
    out.innerHTML = '<p style="color: var(--text-dim);">Executing…</p>';
    try {
        const res = await window.SMS.ajaxJson("{{ route('query-console.run') }}", {
            method: 'POST',
            body: { sql: fd.get('sql'), connection: fd.get('connection'), _token: fd.get('_token') },
        });
        meta.style.display = 'flex';
        document.getElementById('qc-time').textContent = res.execution_time_ms ?? '—';
        document.getElementById('qc-rows').textContent = res.count ?? 0;
        document.getElementById('qc-status').innerHTML = res.success
            ? '<span class="badge success">success</span>'
            : `<span class="badge danger">${res.error ?? 'failed'}</span>`;
        if (!res.success) { out.innerHTML = ''; return; }

        const rows = res.rows || [];
        if (rows.length === 0) { out.innerHTML = '<p style="color: var(--text-dim);">No rows returned.</p>'; return; }
        const cols = Object.keys(rows[0]);
        out.innerHTML = `
          <div class="table-wrap"><table class="table results-table">
            <thead><tr>${cols.map(c => `<th>${c}</th>`).join('')}</tr></thead>
            <tbody>${rows.map(r => `<tr>${cols.map(c => `<td>${r[c] ?? ''}</td>`).join('')}</tr>`).join('')}</tbody>
          </table></div>`;
    } catch (err) {
        out.innerHTML = `<div class="toast error">${err.data?.message ?? err.message}</div>`;
    }
});
</script>
@endsection

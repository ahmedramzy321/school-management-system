@props(['label','value','icon' => '◆'])
<div class="card stat">
    <div style="display:flex; justify-content:space-between; align-items:flex-start;">
        <div>
            <div class="label">{{ $label }}</div>
            <div class="value" data-count="{{ $value }}">0</div>
        </div>
        <div style="font-size: 1.5rem; color: var(--neon);">{{ $icon }}</div>
    </div>
</div>

@props(['id','title'])
<div id="{{ $id }}" class="modal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.7); z-index:9000; place-items:center;">
    <div class="card" style="max-width: 520px; width: 90%;">
        <h3>{{ $title }}</h3>
        <div>{{ $slot }}</div>
    </div>
</div>

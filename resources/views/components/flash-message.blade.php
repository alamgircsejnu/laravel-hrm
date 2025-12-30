@props(['type' => 'success'])

@php
    $styles = [
        'success' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
        'error'   => 'bg-rose-100 text-rose-800 border-rose-300',
        'warning' => 'bg-amber-100 text-amber-800 border-amber-300',
        'info'    => 'bg-indigo-100 text-indigo-800 border-indigo-300',
    ];
@endphp

@if(session($type))
    <div class="mb-4 border rounded-lg px-4 py-3 {{ $styles[$type] }}">
        {{ session($type) }}
    </div>
@endif

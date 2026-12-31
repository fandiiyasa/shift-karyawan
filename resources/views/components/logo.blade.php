@props(['tone' => 'light'])

@php
    $onDark = $tone === 'on-dark';
    $tile = $onDark ? '#E3F1E9' : '#0B4A3C';
    $stroke = $onDark ? '#0B4A3C' : '#E3F1E9';
    $accent = $onDark ? '#D9A548' : '#E9B75A';
@endphp

<svg {{ $attributes->merge(['class' => 'h-10 w-10']) }} xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" role="img" aria-label="Jadwal Shift">
    <rect width="64" height="64" rx="18" fill="{{ $tile }}"/>
    <g fill="none" stroke="{{ $stroke }}" stroke-width="5" stroke-linecap="round">
        <path d="M17 32a15 15 0 0 1 13-14.8"/>
        <path d="M47 32a15 15 0 0 1-13 14.8"/>
    </g>
    <path d="M29.5 12.8 38.5 17l-9 4.2Z" fill="{{ $accent }}"/>
    <path d="M34.5 51.2 25.5 47l9-4.2Z" fill="{{ $accent }}"/>
    <circle cx="32" cy="32" r="4" fill="{{ $accent }}"/>
</svg>

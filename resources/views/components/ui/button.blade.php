@props(['variant' => 'primary', 'href' => null, 'type' => 'button'])

@php
    $base = 'inline-flex items-center justify-center gap-2 font-semibold px-6 py-3 rounded-full transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2';
    $variants = [
        'primary' => 'bg-primary text-white hover:bg-primary-light hover:shadow-glow',
        'secondary' => 'bg-secondary text-white hover:bg-secondary-dark hover:shadow-glow',
        'outline' => 'border-2 border-secondary text-secondary bg-transparent hover:bg-secondary/10',
        'ghost' => 'text-primary hover:bg-neutral-100',
        'accent' => 'bg-accent text-white hover:bg-accent-light',
    ];
    $classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
@props(['color' => 'neutral'])

@php
    $colors = [
        'primary' => 'bg-primary/10 text-primary',
        'secondary' => 'bg-secondary/10 text-secondary',
        'accent' => 'bg-accent/10 text-accent',
        'neutral' => 'bg-neutral-100 text-neutral-700',
    ];
    $class = $colors[$color] ?? $colors['neutral'];
@endphp

<span {{ $attributes->merge(['class' => "inline-block rounded-full px-4 py-1 text-sm font-medium {$class}"]) }}>
    {{ $slot }}
</span>
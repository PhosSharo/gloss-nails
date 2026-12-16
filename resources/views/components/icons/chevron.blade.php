@props(['class' => 'w-5 h-5', 'direction' => 'right'])

@php
    $rotation = match ($direction) {
        'left' => 'rotate-180',
        'up' => '-rotate-90',
        'down' => 'rotate-90',
        default => '',
    };
@endphp

<svg {{ $attributes->merge(['class' => trim('inline-block shrink-0 '.$class.' '.$rotation)]) }} width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
    <path d="M9 6.5 15 12l-6 5.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
</svg>

@props(['class' => '', 'direction' => 'right'])

@php
    $rotation = match ($direction) {
        'left' => 'rotate-180',
        'up' => '-rotate-90',
        'down' => 'rotate-90',
        default => '',
    };
@endphp

<svg {{ $attributes->merge(['class' => trim('gn-icon '.$class.' '.$rotation)]) }} width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
    <path d="m9 18 6-6-6-6" />
</svg>

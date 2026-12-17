@props(['class' => ''])
@php
    $iconClass = trim('gn-icon '.($class ?? ''));
@endphp

<svg {{ $attributes->merge(['class' => $iconClass]) }} width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
    <path d="M18 6 6 18" />
    <path d="m6 6 12 12" />
</svg>

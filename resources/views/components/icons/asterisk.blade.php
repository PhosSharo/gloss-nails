@props(['class' => ''])
<svg
    {{ $attributes->merge(['class' => trim('editorial-tagline-strip__star '.($class ?? ''))]) }}
    width="24"
    height="24"
    viewBox="0 0 24 24"
    fill="none"
    aria-hidden="true"
    focusable="false"
    overflow="visible"
>
    <g stroke="currentColor" stroke-width="1.25" stroke-linecap="square">
        <line x1="12" y1="4" x2="12" y2="20" />
        <line x1="4" y1="12" x2="20" y2="12" />
        <line x1="6.34" y1="6.34" x2="17.66" y2="17.66" />
        <line x1="17.66" y1="6.34" x2="6.34" y2="17.66" />
    </g>
</svg>

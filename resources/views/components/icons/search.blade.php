@props(['class' => ''])
<svg {{ $attributes->merge(['class' => trim('gn-icon '.($class ?? ''))]) }} width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
    <circle cx="11" cy="11" r="8" />
    <path d="m21 21-4.34-4.34" />
</svg>

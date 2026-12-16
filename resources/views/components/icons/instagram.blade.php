@props(['class' => 'w-5 h-5'])

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" aria-hidden="true">
    <rect x="4" y="4" width="16" height="16" rx="4.5" stroke="currentColor" stroke-width="1.5" />
    <circle cx="12" cy="12" r="3.25" stroke="currentColor" stroke-width="1.5" />
    <circle cx="17.1" cy="6.9" r="1" fill="currentColor" />
</svg>

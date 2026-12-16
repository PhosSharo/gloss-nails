@props(['class' => 'w-5 h-5'])

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" aria-hidden="true">
    <path
        d="M4.5 5.5h2.2l1.2 9.2a2.5 2.5 0 0 0 2.45 2.1h6.9a2.5 2.5 0 0 0 2.45-2.1l.75-5.6H8.1"
        stroke="currentColor"
        stroke-width="1.5"
        stroke-linecap="round"
        stroke-linejoin="round"
    />
    <circle cx="10" cy="19" r="1.25" fill="currentColor" />
    <circle cx="17" cy="19" r="1.25" fill="currentColor" />
</svg>

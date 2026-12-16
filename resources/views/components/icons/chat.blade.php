@props(['class' => 'w-5 h-5'])

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" aria-hidden="true">
    <path d="M7 8.5h10M7 12h6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
    <path d="M5 5.5c0-1.1.9-2 2-2h11a2 2 0 0 1 2 2v8.5a2 2 0 0 1-2 2h-8l-4 3.2V5.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
</svg>

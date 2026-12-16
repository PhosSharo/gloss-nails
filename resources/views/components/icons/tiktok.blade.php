@props(['class' => 'w-5 h-5'])

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" aria-hidden="true">
    <path
        d="M14 4.2v9.6a3.2 3.2 0 1 1-2.3-3.07V8.9a5.5 5.5 0 0 0 3.3 1.08V6.7a7.2 7.2 0 0 1-1.6-.23V4.2H14Z"
        fill="currentColor"
    />
    <path
        d="M16.5 5.8c.8.55 1.75.9 2.75.95V8.3a5.2 5.2 0 0 1-2.75-.78V13a4.5 4.5 0 1 1-4.5-4.5c.2 0 .4 0 .6.05v2.35a2.15 2.15 0 1 0 1.55 2.07V5.8h2.35Z"
        fill="currentColor"
        opacity=".55"
    />
</svg>

@props(['class' => 'w-5 h-5'])

<svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 24 24" fill="none" aria-hidden="true">
    <path d="m5 12 14-7-7 14v-5.5L5 12Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
</svg>

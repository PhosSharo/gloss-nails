@props(['class' => ''])
@php
    $iconClass = trim('inline-block h-5 w-5 shrink-0 ' . ($class ?? ''));
@endphp
<svg {{ $attributes->merge(["class" => $iconClass]) }} width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m12 3 1.4 5.2L19 10l-5.6 1.5L12 17l-1.4-5.5L5 10l5.6-1.5L12 3Z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/></svg>

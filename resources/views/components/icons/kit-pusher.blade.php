@props(['class' => ''])
@php
    $iconClass = trim('inline-block h-5 w-5 shrink-0 ' . ($class ?? ''));
@endphp
<svg {{ $attributes->merge(["class" => $iconClass]) }} width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 18 14 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><circle cx="15.5" cy="5" r="2" stroke="currentColor" stroke-width="1.3"/><path d="M5 18h3" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg>

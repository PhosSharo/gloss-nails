@props(['class' => ''])
@php
    $iconClass = trim('inline-block h-5 w-5 shrink-0 ' . ($class ?? ''));
@endphp
<svg {{ $attributes->merge(["class" => $iconClass]) }} width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 14 19 8M5 10l6-2" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><rect x="4" y="7" width="16" height="10" rx="2" stroke="currentColor" stroke-width="1.3"/></svg>

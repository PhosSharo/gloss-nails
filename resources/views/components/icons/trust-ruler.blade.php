@props(['class' => ''])
@php
    $iconClass = trim('inline-block h-5 w-5 shrink-0 ' . ($class ?? ''));
@endphp
<svg {{ $attributes->merge(["class" => $iconClass]) }} width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 9.5h12M7.5 9.5v4M11 9.5v3M14.5 9.5v4M18 9.5v3" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><rect x="4" y="8" width="16" height="6" rx="1.5" stroke="currentColor" stroke-width="1.4"/></svg>

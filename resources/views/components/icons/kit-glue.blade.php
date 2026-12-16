@props(['class' => ''])
@php
    $iconClass = trim('inline-block h-5 w-5 shrink-0 ' . ($class ?? ''));
@endphp
<svg {{ $attributes->merge(["class" => $iconClass]) }} width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="8" y="4" width="8" height="14" rx="2" stroke="currentColor" stroke-width="1.3"/><path d="M10 18h4v2h-4v-2Z" fill="currentColor" opacity=".5"/><path d="M10 8h4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>

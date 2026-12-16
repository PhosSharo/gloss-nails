@props(['class' => ''])
@php
    $iconClass = trim('inline-block h-5 w-5 shrink-0 ' . ($class ?? ''));
@endphp
<svg {{ $attributes->merge(["class" => $iconClass]) }} width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="6" y="5" width="12" height="14" rx="2" stroke="currentColor" stroke-width="1.3"/><path d="M9 9h6M9 12h6" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" opacity=".7"/></svg>

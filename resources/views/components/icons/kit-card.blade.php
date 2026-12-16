@props(['class' => ''])
@php
    $iconClass = trim('inline-block h-5 w-5 shrink-0 ' . ($class ?? ''));
@endphp
<svg {{ $attributes->merge(["class" => $iconClass]) }} width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="5" y="6" width="14" height="12" rx="2" stroke="currentColor" stroke-width="1.3"/><path d="M8 10h8M8 13h5" stroke="currentColor" stroke-width="1.1" stroke-linecap="round"/><circle cx="16.5" cy="13" r="1" fill="currentColor"/></svg>

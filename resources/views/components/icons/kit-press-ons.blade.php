@props(['class' => ''])
@php
    $iconClass = trim('inline-block h-5 w-5 shrink-0 ' . ($class ?? ''));
@endphp
<svg {{ $attributes->merge(["class" => $iconClass]) }} width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 16c0-4 2-8.5 3.5-10 .8-.9 1.8-1.3 2.5-.8.6.5.2 1.8-.8 3-1 1.2-2.5 4.2-2.5 7.8" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/><text x="14" y="16" font-size="6" fill="currentColor" font-family="sans-serif">24</text></svg>

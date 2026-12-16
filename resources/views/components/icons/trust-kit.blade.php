@props(['class' => ''])
@php
    $iconClass = trim('inline-block h-5 w-5 shrink-0 ' . ($class ?? ''));
@endphp
<svg {{ $attributes->merge(["class" => $iconClass]) }} width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4.5 8 12 4l7.5 4v8L12 20l-7.5-4V8Z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/><path d="M12 11.5V20" stroke="currentColor" stroke-width="1.3"/></svg>

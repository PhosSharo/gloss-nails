@props(['class' => ''])
@php
    $iconClass = trim('inline-block h-5 w-5 shrink-0 ' . ($class ?? ''));
@endphp
<svg {{ $attributes->merge(["class" => $iconClass]) }} width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3a8 8 0 0 0-6.8 12.1L4 21l5.9-1.2A8 8 0 1 0 12 3Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/><path d="M9.5 11.2c.3.8 1.1 1.6 2 2 .8.3 1.1.2 1.4-.1.3-.3.5-.7.7-.7.2 0 .7.1 1 .3.3.2.2.8-.1 1.3-.3.5-1.1 1.1-2.2 1.1-1 0-2-.4-2.8-1.2-1.2-1.2-1.7-2.6-1.4-3.8.2-.8 1-.8 1.4-.5.3.2.5.5.5.5" fill="currentColor"/></svg>

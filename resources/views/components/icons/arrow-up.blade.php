@props(['class' => ''])
<svg {{ $attributes->merge(['class' => trim('gn-icon '.($class ?? ''))]) }} width="11" height="11" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
    <path d="M12 19V5" />
    <path d="m5 12 7-7 7 7" />
</svg>

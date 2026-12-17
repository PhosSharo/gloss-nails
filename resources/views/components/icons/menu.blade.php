@props(['class' => ''])
<svg {{ $attributes->merge(['class' => trim('gn-icon '.($class ?? ''))]) }} width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
    <path d="M4 5h16" />
    <path d="M4 12h16" />
    <path d="M4 19h16" />
</svg>

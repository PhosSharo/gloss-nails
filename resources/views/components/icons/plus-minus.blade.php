@props(['class' => ''])
<svg {{ $attributes->merge(['class' => trim('gn-icon '.($class ?? ''))]) }} width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
    <path d="M5 12h14" />
    <g class="faq-icon__v">
        <path d="M12 5v14" />
    </g>
</svg>

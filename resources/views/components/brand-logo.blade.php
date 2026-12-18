@props([
    'alt' => 'Gloss Nails',
    'variant' => 'light',
    'class' => '',
])

@php
    $src = $variant === 'dark'
        ? \App\Support\Storefront\StorefrontAssets::logoDark()
        : \App\Support\Storefront\StorefrontAssets::logoLight();
@endphp

<img
    src="{{ $src }}"
    alt="{{ $alt }}"
    {{ $attributes->merge(['class' => trim('brand-logo '.$class)]) }}
    width="160"
    height="40"
    decoding="async"
/>

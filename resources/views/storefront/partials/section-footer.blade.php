<footer class="border-t border-line bg-canvas-warm py-10">
    <div class="mx-auto flex max-w-6xl flex-col gap-8 px-4 sm:px-6 md:flex-row md:items-start md:justify-between">
        <div>
            <p class="font-serif text-xl text-ink">{{ $settings->brand_name }}</p>
            <p class="mt-2 max-w-xs text-sm text-ink-muted">Press-on handmade untuk tampilan rapi dalam hitungan menit.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            @if ($settings->shopee_store_url)
                <a href="{{ $settings->shopee_store_url }}" target="_blank" rel="noopener noreferrer" class="press-tactile inline-flex items-center gap-2 rounded-full border border-line bg-surface px-4 py-2 text-sm font-medium text-ink">
                    <x-icons.shopee class="h-4 w-4" /> Shopee
                </a>
            @endif
            @if ($settings->instagram_url)
                <a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener noreferrer" class="press-tactile inline-flex items-center gap-2 rounded-full border border-line bg-surface px-4 py-2 text-sm font-medium text-ink">
                    <x-icons.instagram class="h-4 w-4" /> Instagram
                </a>
            @endif
            @if ($settings->tiktok_url)
                <a href="{{ $settings->tiktok_url }}" target="_blank" rel="noopener noreferrer" class="press-tactile inline-flex items-center gap-2 rounded-full border border-line bg-surface px-4 py-2 text-sm font-medium text-ink">
                    <x-icons.tiktok class="h-4 w-4" /> TikTok
                </a>
            @endif
            <a href="{{ $waGeneral }}" target="_blank" rel="noopener noreferrer" class="press-tactile inline-flex items-center gap-2 rounded-full border border-cta/30 bg-cta px-4 py-2 text-sm font-semibold text-white">
                <x-icons.whatsapp class="gn-icon--sm" width="14" height="14" /> WhatsApp
            </a>
        </div>
    </div>
    <p class="mx-auto mt-8 max-w-6xl px-4 text-center text-[11px] text-ink-muted sm:px-6">&copy; {{ date('Y') }} {{ $settings->brand_name }}. Handmade di Indonesia.</p>
</footer>

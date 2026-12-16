<div class="rounded-3xl border border-line bg-surface/80 p-4">
    <p class="text-xs font-medium text-ink-muted">Siluet lebar kuku — tap ukuran untuk melihat perubahan (mm)</p>
    <div class="relative mt-4 overflow-hidden rounded-2xl bg-gradient-to-b from-blush/40 to-canvas px-3 py-5">
        <svg viewBox="0 0 260 120" class="mx-auto h-auto w-full max-w-[280px]" aria-hidden="true">
            <template x-for="finger in sizingFingers()" :key="finger.key">
                <g class="nail-finger" :transform="`translate(${finger.x}, 98) scale(${finger.scale})`">
                    <path
                        d="M0,-46 C12,-46 18,-6 16,24 C14,44 0,48 -2,48 C-4,48 -16,42 -18,22 C-20,-4 -10,-46 0,-46 Z"
                        fill="rgba(226,104,132,0.22)"
                        stroke="rgba(53,43,51,0.18)"
                        stroke-width="1"
                    />
                    <path d="M-4,-34 C0,-8 4,8 8,18" stroke="rgba(255,255,255,0.65)" stroke-width="1.6" stroke-linecap="round" fill="none" />
                </g>
            </template>
        </svg>
        <dl class="mt-2 grid grid-cols-5 gap-1 text-center text-[10px] text-ink-muted">
            <template x-for="finger in sizingFingers()" :key="finger.key + '-mm'">
                <div>
                    <dt class="truncate" x-text="finger.label"></dt>
                    <dd class="tabular-price text-xs font-semibold text-ink" x-text="finger.mm + ' mm'"></dd>
                </div>
            </template>
        </dl>
    </div>
</div>

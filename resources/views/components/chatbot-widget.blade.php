@props(['brandName' => 'Gloss Nails', 'chatUrl' => '/chat'])

<div
    x-data="glossChatbot({ chatUrl: @js($chatUrl), brand: @js($brandName) })"
    x-cloak
    class="fixed inset-x-0 bottom-0 z-[45] flex justify-end p-4 pb-[max(1rem,env(safe-area-inset-bottom))] pointer-events-none md:inset-auto md:bottom-6 md:right-6 md:p-0"
    :class="$store.glossUi.productDetailOpen ? 'max-md:hidden md:opacity-0 md:pointer-events-none' : ''"
    @keydown.escape.window="if (open) { close(); }"
>
    <button
        type="button"
        class="press-tactile pointer-events-auto absolute bottom-4 right-4 inline-flex h-14 w-14 items-center justify-center rounded-full border border-white/60 bg-[linear-gradient(135deg,var(--color-blush)_0%,var(--color-lavender)_55%,var(--color-cta)_140%)] text-white shadow-[0_16px_40px_rgba(226,104,132,0.35)] md:bottom-0 md:right-0"
        :class="open ? 'scale-95 opacity-0 pointer-events-none' : 'opacity-100'"
        @click="openPanel()"
        aria-label="Buka asisten Gloss Nails"
        x-show="!open"
    >
        <x-icons.chat class="h-6 w-6 shrink-0" width="24" height="24" />
    </button>

    <div
        x-show="open"
        x-transition:enter="sheet-enter translate-y-6 md:translate-y-2 opacity-0"
        x-transition:enter-end="translate-y-0 opacity-100"
        x-transition:leave="sheet-enter translate-y-0 opacity-100"
        x-transition:leave-end="translate-y-6 md:translate-y-2 opacity-0"
        class="pointer-events-auto flex w-full max-w-none flex-col overflow-hidden rounded-t-[1.6rem] border border-line bg-surface shadow-[0_28px_70px_rgba(53,43,51,0.22)] max-h-[88dvh] md:h-[520px] md:w-[380px] md:max-h-[520px] md:rounded-[1.25rem]"
        role="dialog"
        aria-modal="true"
        aria-label="Asisten Gloss Nails"
        @click.outside="if (window.innerWidth >= 768) { close(); }"
    >
        <header class="flex shrink-0 items-center justify-between gap-3 border-b border-line bg-[linear-gradient(135deg,var(--color-blush)_0%,var(--color-lavender)_70%)] px-4 py-3.5">
            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-cta-deep">Konsultan</p>
                <p class="truncate font-serif text-lg text-ink" x-text="brand"></p>
            </div>
            <button type="button" class="press-tactile inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-line/70 bg-surface/90 text-ink" @click="close()" aria-label="Tutup asisten">
                <x-icons.close class="h-4 w-4 shrink-0" width="16" height="16" />
            </button>
        </header>

        <div class="min-h-0 flex-1 overflow-y-auto px-4 py-4" x-ref="scroll">
            <template x-for="(msg, index) in messages" :key="index">
                <div class="mb-3 flex" :class="msg.role === 'user' ? 'justify-end' : 'justify-start'">
                    <div
                        class="max-w-[88%] rounded-2xl px-3.5 py-2.5 text-sm leading-relaxed"
                        :class="msg.role === 'user' ? 'bg-cta text-white rounded-br-md' : 'border border-line bg-canvas text-ink rounded-bl-md'"
                    >
                        <template x-if="msg.role === 'assistant'">
                            <div class="chatbot-rich" x-html="linkify(msg.content)"></div>
                        </template>
                        <template x-if="msg.role === 'user'">
                            <p x-text="msg.content"></p>
                        </template>
                    </div>
                </div>
            </template>

            <div class="mb-2 flex justify-start" x-show="typing" x-cloak>
                <div class="rounded-2xl border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink-muted">
                    <span class="inline-flex gap-1 align-middle">
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-ink-muted"></span>
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-ink-muted [animation-delay:120ms]"></span>
                        <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-ink-muted [animation-delay:240ms]"></span>
                    </span>
                    <span class="ml-2">Mengetik...</span>
                </div>
            </div>
        </div>

        <div class="shrink-0 border-t border-line bg-surface px-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] pt-2">
            <div class="mb-2 flex flex-wrap gap-2" x-show="messages.length <= 1">
                <template x-for="chip in chips" :key="chip">
                    <button type="button" class="press-tactile rounded-full border border-line bg-canvas px-3 py-1.5 text-xs font-medium text-ink" @click="send(chip)" x-text="chip"></button>
                </template>
            </div>

            <form class="flex items-end gap-2" @submit.prevent="send()">
                <label class="sr-only" for="gloss-chat-input">Pesan</label>
                <textarea
                    id="gloss-chat-input"
                    x-ref="input"
                    x-model="draft"
                    rows="1"
                    class="max-h-28 min-h-[2.75rem] flex-1 resize-none rounded-2xl border border-line bg-canvas px-3.5 py-2.5 text-sm text-ink placeholder:text-ink-muted focus:border-cta focus:outline-none focus:ring-2 focus:ring-cta/25"
                    placeholder="Tanya ukuran, rekomendasi, atau cara order"
                    @keydown.enter.prevent="if (!$event.shiftKey) { send(); }"
                ></textarea>
                <button
                    type="submit"
                    class="press-tactile inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-cta text-white disabled:opacity-50"
                    :disabled="!draft.trim() || typing"
                    aria-label="Kirim pesan"
                >
                    <x-icons.send class="h-5 w-5 shrink-0" width="20" height="20" />
                </button>
            </form>
        </div>
    </div>
</div>

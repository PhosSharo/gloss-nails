@props(['brandName' => 'Gloss Nails', 'chatUrl' => '/chat'])

<div
    x-data="glossChatbot({ chatUrl: @js($chatUrl), brand: @js($brandName) })"
    x-cloak
    class="chatbot-root"
    @keydown.escape.window="if (open) { close(); }"
>
    <div
        class="chatbot-scrim"
        x-show="open && isMobileSheet"
        x-transition:enter="backdrop-enter opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="backdrop-enter opacity-100"
        x-transition:leave-end="opacity-0"
        @click="close()"
        aria-hidden="true"
    ></div>

    <div
        x-show="open && !$store.glossUi.productDetailOpen"
        x-transition:enter="chatbot-panel-enter"
        x-transition:enter-start="chatbot-panel-enter-start"
        x-transition:enter-end="chatbot-panel-enter-end"
        x-transition:leave="chatbot-panel-enter"
        x-transition:leave-start="chatbot-panel-enter-end"
        x-transition:leave-end="chatbot-panel-enter-start"
        class="chatbot-panel"
        role="dialog"
        aria-modal="true"
        aria-label="Asisten Gloss Nails"
        @click.outside="if (!isMobileSheet) { close(); }"
    >
        <header class="chatbot-panel__head">
            <div class="chatbot-panel__titles">
                <p class="chatbot-panel__eyebrow">Konsultan</p>
                <p class="chatbot-panel__brand" x-text="brand"></p>
            </div>
            <button type="button" class="chatbot-panel__close press-tactile" @click="close()" aria-label="Tutup asisten">
                <x-icons.close class="gn-icon--sm" width="14" height="14" />
            </button>
        </header>

        <div class="chatbot-panel__thread" x-ref="scroll">
            <template x-for="(msg, index) in messages" :key="index">
                <div class="chatbot-msg" :class="msg.role === 'user' ? 'chatbot-msg--user' : 'chatbot-msg--assistant'">
                    <div class="chatbot-bubble" :class="msg.role === 'user' ? 'chatbot-bubble--user' : 'chatbot-bubble--assistant'">
                        <template x-if="msg.role === 'assistant'">
                            <div class="chatbot-rich" x-html="linkify(msg.content)"></div>
                        </template>
                        <template x-if="msg.role === 'user'">
                            <p x-text="msg.content"></p>
                        </template>
                    </div>
                </div>
            </template>

            <div class="chatbot-msg chatbot-msg--assistant" x-show="typing" x-cloak>
                <div class="chatbot-bubble chatbot-bubble--assistant chatbot-bubble--typing">
                    <span class="chatbot-typing" aria-hidden="true">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                    <template x-if="typing">
                        <span>Mengetik…</span>
                    </template>
                </div>
            </div>
        </div>

        <div class="chatbot-panel__foot">
            <div class="chatbot-chips" x-show="messages.length <= 1">
                <template x-for="chip in chips" :key="chip">
                    <button type="button" class="chatbot-chip press-tactile" @click="send(chip)" x-text="chip"></button>
                </template>
            </div>

            <form class="chatbot-compose" @submit.prevent="send()">
                <label class="sr-only" for="gloss-chat-input">Pesan</label>
                <textarea
                    id="gloss-chat-input"
                    x-ref="input"
                    x-model="draft"
                    rows="1"
                    class="chatbot-input"
                    placeholder="Tanya ukuran, rekomendasi, atau cara order…"
                    autocomplete="off"
                    @keydown.enter.prevent="if (!$event.shiftKey) { send(); }"
                ></textarea>
                <button
                    type="submit"
                    class="chatbot-send press-tactile"
                    :disabled="!draft.trim() || typing"
                    aria-label="Kirim pesan"
                >
                    <x-icons.send class="gn-icon--sm" width="18" height="18" />
                </button>
            </form>
        </div>
    </div>
</div>

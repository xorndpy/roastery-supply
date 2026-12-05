{{-- Widget asisten chat (pojok kanan bawah). Menggantikan tombol WhatsApp melayang; WhatsApp tetap tersedia di dalam chat. --}}
@php
    $wa = !empty($site['contact_whatsapp']) ? preg_replace('/^0/', '62', preg_replace('/\D/', '', $site['contact_whatsapp'])) : null;
    $cfg = [
        'url'      => route('bot.ask'),
        'greeting' => 'Halo! Saya asisten ' . ($site['site_name'] ?? 'toko') . '. Mau tanya soal produk, cara order, garansi, atau cabang?',
        'chips'    => ['Produk apa saja?', 'Cara order', 'Garansi dan servis', 'Lokasi cabang'],
        'wa'       => $wa ? 'https://wa.me/' . $wa . '?text=' . rawurlencode('Halo ' . ($site['site_name'] ?? '') . ', saya ingin bertanya.') : null,
    ];
@endphp

<div x-data="chatWidget(@js($cfg))" x-cloak @keydown.escape.window="open = false">
    {{-- Tombol buka --}}
    <button type="button" x-show="!open" @click="open = true; $nextTick(() => $refs.inp && $refs.inp.focus())"
            class="fixed right-4 z-40 flex h-12 w-12 items-center justify-center rounded-full bg-brand text-white shadow-lg shadow-black/20 transition hover:scale-105 hover:shadow-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-copper-500 focus-visible:ring-offset-2 sm:right-5 sm:h-14 sm:w-14"
            style="bottom:max(1rem, env(safe-area-inset-bottom))" aria-label="Buka chat asisten">
        <svg class="h-6 w-6 sm:h-7 sm:w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/><path d="M9 11h6M9 14h4"/></svg>
    </button>

    {{-- Panel chat --}}
    <section x-show="open" x-transition.opacity.duration.150ms role="dialog" aria-label="Chat asisten"
             class="fixed right-4 z-50 flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-2xl sm:right-5"
             style="bottom:max(1rem, env(safe-area-inset-bottom)); width:calc(100vw - 2rem); max-width:22rem; height:min(34rem, calc(100dvh - 5rem))">
        <header class="flex items-center gap-3 bg-brand px-4 py-3 text-white">
            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-semibold">Asisten {{ $site['site_name'] ?? 'Toko' }}</p>
                <p class="text-xs text-white/70">Jawaban otomatis dari AI</p>
            </div>
            <template x-if="cfg.wa">
                <a :href="cfg.wa" target="_blank" rel="noopener noreferrer" class="rounded-lg px-2 py-1 text-xs text-white/90 hover:bg-white/10" aria-label="Chat admin lewat WhatsApp">Admin</a>
            </template>
            <button type="button" @click="open = false" class="flex h-8 w-8 items-center justify-center rounded-lg hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white" aria-label="Tutup chat">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </header>

        <div x-ref="list" class="flex-1 space-y-3 overflow-y-auto bg-stone-50 px-3 py-4" aria-live="polite">
            <template x-for="(m, i) in msgs" :key="i">
                <div :class="m.role === 'user' ? 'flex justify-end' : 'flex flex-col items-start gap-2'">
                    <div :class="m.role === 'user' ? 'max-w-[85%] rounded-2xl rounded-br-sm bg-brand px-3.5 py-2 text-sm text-white' : 'max-w-[90%] rounded-2xl rounded-bl-sm bg-white px-3.5 py-2 text-sm text-stone-800 ring-1 ring-stone-200'"
                         style="overflow-wrap:anywhere" x-html="html(m.text)"></div>
                    <template x-if="m.wa">
                        <a :href="m.wa" target="_blank" rel="noopener noreferrer" class="inline-flex items-center rounded-full bg-[#25D366] px-4 py-2 text-sm font-medium text-white hover:brightness-95">Tanya admin via WhatsApp</a>
                    </template>
                    <template x-if="m.contact">
                        <a :href="m.contact" class="inline-flex items-center rounded-full border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-800 hover:bg-stone-50">Hubungi admin</a>
                    </template>
                </div>
            </template>

            <div x-show="loading" class="flex">
                <div class="rounded-2xl rounded-bl-sm bg-white px-4 py-3 ring-1 ring-stone-200" aria-label="Asisten sedang mengetik">
                    <span class="inline-flex gap-1"><span class="h-1.5 w-1.5 animate-bounce rounded-full bg-stone-400"></span><span class="h-1.5 w-1.5 animate-bounce rounded-full bg-stone-400" style="animation-delay:.15s"></span><span class="h-1.5 w-1.5 animate-bounce rounded-full bg-stone-400" style="animation-delay:.3s"></span></span>
                </div>
            </div>

            <div x-show="msgs.length <= 1 && !loading" class="flex flex-wrap gap-2 pt-1">
                <template x-for="c in cfg.chips" :key="c">
                    <button type="button" @click="send(c)" class="rounded-full border border-stone-300 bg-white px-3 py-1.5 text-xs text-stone-700 hover:border-copper-500 hover:text-copper-600" x-text="c"></button>
                </template>
            </div>
        </div>

        <div class="border-t border-stone-200 bg-white p-3">
            <div class="flex items-end gap-2">
                <label for="chat-input" class="sr-only">Tulis pertanyaan</label>
                <input id="chat-input" x-ref="inp" x-model="input" @keydown.enter.prevent="send()" type="text" maxlength="500" autocomplete="off" enterkeyhint="send"
                       placeholder="Tulis pertanyaan…" class="h-11 min-w-0 flex-1 rounded-full border border-stone-300 bg-stone-50 px-4 text-base placeholder:text-stone-500 focus:border-copper-500 focus:ring-4 focus:ring-copper-500/15">
                <button type="button" @click="send()" :disabled="loading || !input.trim()" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-brand text-white disabled:opacity-40" aria-label="Kirim">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>
            </div>
            <p class="mt-2 text-center text-[11px] text-stone-500">AI bisa keliru. Untuk hal penting, hubungi admin.</p>
        </div>
    </section>
</div>

@once
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('chatWidget', (cfg) => ({
        cfg, open: false, input: '', loading: false, msgs: [],

        init() {
            try { const s = sessionStorage.getItem('chat_msgs'); if (s) this.msgs = JSON.parse(s).slice(-30); } catch (e) {}
            if (!this.msgs.length) this.msgs.push({ role: 'bot', text: cfg.greeting });
            this.$watch('open', (v) => { if (v) this.scroll(); });
        },

        save() { try { sessionStorage.setItem('chat_msgs', JSON.stringify(this.msgs.slice(-30))); } catch (e) {} },

        scroll() { this.$nextTick(() => { const el = this.$refs.list; if (el) el.scrollTop = el.scrollHeight; }); },

        // Escape dulu (anti-XSS), baru ubah URL jadi link dan **tebal**.
        html(t) {
            let s = String(t || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
            s = s.replace(/(https?:\/\/[^\s<]+[^\s<.,;:!?)])/g, '<a href="$1" target="_blank" rel="noopener noreferrer" class="text-copper-600 underline">$1</a>');
            s = s.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
            return s.replace(/\n/g, '<br>');
        },

        async send(text) {
            const q = String(text ?? this.input).trim();
            if (!q || this.loading) return;
            this.input = '';
            const history = this.msgs.filter(m => !m.error).slice(-8).map(m => ({ role: m.role, text: String(m.text).slice(0, 1000) }));
            this.msgs.push({ role: 'user', text: q });
            this.loading = true; this.scroll();
            try {
                const r = await fetch(cfg.url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': (document.querySelector('meta[name=csrf-token]') || {}).content || '' },
                    body: JSON.stringify({ message: q, history }),
                });
                if (r.status === 429) {
                    this.msgs.push({ role: 'bot', error: true, text: 'Terlalu banyak pesan. Tunggu sebentar lalu coba lagi.' });
                } else if (!r.ok) {
                    this.msgs.push({ role: 'bot', error: true, text: 'Maaf, ada gangguan. Coba lagi, atau hubungi admin.', wa: cfg.wa });
                } else {
                    const d = await r.json();
                    this.msgs.push({ role: 'bot', text: d.answer, wa: d.wa_url || null, contact: d.contact_url || null });
                }
            } catch (e) {
                this.msgs.push({ role: 'bot', error: true, text: 'Koneksi bermasalah. Coba lagi, atau hubungi admin.', wa: cfg.wa });
            } finally {
                this.loading = false; this.save(); this.scroll();
            }
        },
    }));
});
</script>
@endonce

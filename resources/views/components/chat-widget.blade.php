{{-- Widget asisten chat AI (pojok kanan bawah). WhatsApp admin tetap tersedia di dalam chat. --}}
@php
    $wa = !empty($site['contact_whatsapp']) ? preg_replace('/^0/', '62', preg_replace('/\D/', '', $site['contact_whatsapp'])) : null;
    $siteName = $site['site_name'] ?? 'Toko';
    $waUrl = $wa ? 'https://wa.me/' . $wa . '?text=' . rawurlencode('Halo ' . $siteName . ', saya ingin bertanya.') : null;
    $cfg = [
        'url'        => route('bot.ask'),
        'greeting'   => 'Halo, saya Asisten ' . $siteName . '. Ada yang bisa saya bantu soal produk, cara order, garansi, atau cabang?',
        'chips'      => ['Produk apa yang cocok untuk saya?', 'Bagaimana cara order?', 'Garansi dan servis', 'Lokasi cabang dan jam buka'],
        'wa'         => $waUrl,
        'admin'      => $waUrl ?: route('contact.index'),
        'adminBlank' => (bool) $waUrl,
    ];
    // Ikon robot supaya jelas ini asisten otomatis (bukan sekadar ikon chat biasa).
    $robot = fn (string $cls) => '<svg class="' . $cls . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3.5V6"/><circle cx="12" cy="2.8" r="1" fill="currentColor"/><rect x="5" y="6" width="14" height="11" rx="3.2"/><path d="M3 10.2v3.6M21 10.2v3.6"/><circle cx="9.3" cy="11" r="1.1" fill="currentColor" stroke="none"/><circle cx="14.7" cy="11" r="1.1" fill="currentColor" stroke="none"/><path d="M9.6 14.2c.7.6 1.5.9 2.4.9s1.7-.3 2.4-.9"/><path d="M9 17v1.6a1 1 0 0 0 1 1h4a1 1 0 0 0 1-1V17"/></svg>';
    $logo = !empty($site['site_logo']) ? media_url($site['site_logo']) : null;
    $mark = fn (string $imgCls, string $svgCls) => $logo
        ? '<img src="' . e($logo) . '" alt="" class="' . $imgCls . '">'
        : $robot($svgCls);
@endphp

<div x-data="chatWidget(@js($cfg))" x-cloak @keydown.escape.window="open = false">
    {{-- Tombol buka: pil dengan tulisan, supaya orang awam tahu ini asisten --}}
    <button type="button" x-show="!open" @click="openChat()"
            class="fixed right-4 z-40 flex w-max max-w-[calc(100vw-2rem)] items-center gap-2.5 rounded-full bg-brand p-1.5 text-white shadow-lg shadow-black/25 transition hover:shadow-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-copper-500 focus-visible:ring-offset-2 sm:right-5 sm:py-2 sm:pl-2 sm:pr-5"
            style="bottom:max(1rem, env(safe-area-inset-bottom))" aria-label="Buka chat dengan asisten">
        <span class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-white text-brand sm:h-10 sm:w-10">
            {!! $mark('h-7 w-7 object-contain sm:h-6 sm:w-6', 'h-6 w-6') !!}
            <span x-show="unread" class="absolute -right-1 -top-1 flex h-5 w-5 items-center justify-center rounded-full bg-red-600 text-[11px] font-bold leading-none text-white ring-2 ring-white">1</span>
        </span>
        <span class="hidden whitespace-nowrap text-left leading-tight sm:block">
            <span class="block text-sm font-semibold">Tanya Asisten</span>
            <span class="flex items-center gap-1.5 text-xs text-white/80"><span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>Online</span>
        </span>
    </button>

    {{-- Panel chat --}}
    <section x-show="open" x-transition.opacity.duration.150ms role="dialog" aria-label="Chat asisten AI"
             class="fixed right-4 z-50 flex flex-col overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-2xl sm:right-5"
             style="bottom:max(1rem, env(safe-area-inset-bottom)); width:calc(100vw - 2rem); max-width:23rem; height:min(36rem, calc(100dvh - 5rem))">
        <header class="flex items-center gap-3 bg-brand px-4 py-3 text-white">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white p-1 text-brand">{!! $mark('h-full w-full object-contain', 'h-7 w-7') !!}</span>
            <div class="min-w-0 flex-1">
                <p class="truncate text-[15px] font-semibold">Asisten {{ $siteName }}</p>
                <p class="flex items-center gap-1.5 text-xs text-white/75"><span class="h-2 w-2 rounded-full bg-emerald-400"></span>Menjawab otomatis · online</p>
            </div>
            <button type="button" @click="open = false" class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/10 hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-white" aria-label="Tutup chat">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
        </header>

        <div x-ref="list" class="flex-1 space-y-3 overflow-y-auto bg-stone-50 px-3 py-4" aria-live="polite">
            <template x-for="(m, i) in msgs" :key="i">
                <div class="flex flex-col gap-1" :class="m.role === 'user' ? 'items-end' : 'items-start'">
                    <p x-show="m.role === 'bot' && (i === 0 || msgs[i - 1].role !== 'bot')" class="px-1 text-[11px] font-medium text-stone-500" x-text="'Asisten' + (m.time ? ' · ' + m.time : '')"></p>
                    <div :class="m.role === 'user' ? 'max-w-[85%] rounded-2xl rounded-br-sm bg-brand px-3.5 py-2 text-sm text-white' : 'max-w-[90%] rounded-2xl rounded-bl-sm bg-white px-3.5 py-2.5 text-sm text-stone-800 ring-1 ring-stone-200'"
                         style="overflow-wrap:anywhere" x-html="html(m.text)"></div>
                    <template x-if="m.wa">
                        <a :href="m.wa" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex items-center rounded-full bg-[#25D366] px-4 py-2 text-sm font-medium text-white hover:brightness-95">Tanya admin via WhatsApp</a>
                    </template>
                    <template x-if="m.contact">
                        <a :href="m.contact" class="mt-1 inline-flex items-center rounded-full border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-800 hover:bg-stone-50">Hubungi admin</a>
                    </template>
                </div>
            </template>

            <div x-show="loading" class="flex">
                <div class="rounded-2xl rounded-bl-sm bg-white px-4 py-3 ring-1 ring-stone-200" aria-label="Asisten sedang mengetik">
                    <span class="inline-flex gap-1"><span class="h-1.5 w-1.5 animate-bounce rounded-full bg-stone-400"></span><span class="h-1.5 w-1.5 animate-bounce rounded-full bg-stone-400" style="animation-delay:.15s"></span><span class="h-1.5 w-1.5 animate-bounce rounded-full bg-stone-400" style="animation-delay:.3s"></span></span>
                </div>
            </div>
        </div>

        {{-- Pertanyaan populer (tampil sebelum percakapan dimulai) --}}
        <div x-show="msgs.length <= 1 && !loading" class="border-t border-stone-200 bg-white px-3 pb-2 pt-3">
            <p class="mb-2 px-1 text-[11px] font-semibold uppercase tracking-wide text-stone-500">Pertanyaan populer</p>
            <div class="space-y-1.5">
                <template x-for="c in cfg.chips" :key="c">
                    <button type="button" @click="send(c)" class="flex w-full items-center justify-between gap-2 rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-left text-sm font-medium text-stone-800 transition hover:border-copper-500 hover:bg-white">
                        <span x-text="c"></span>
                        <svg class="h-4 w-4 shrink-0 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>
                    </button>
                </template>
                <a :href="cfg.admin" :target="cfg.adminBlank ? '_blank' : '_self'" rel="noopener noreferrer" class="flex w-full items-center justify-between gap-2 rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-left text-sm font-medium text-stone-800 transition hover:border-copper-500 hover:bg-white">
                    Chat langsung dengan admin
                </a>
            </div>
        </div>

        <div class="border-t border-stone-200 bg-white p-3">
            <div class="flex items-center gap-2">
                <label for="chat-input" class="sr-only">Tulis pertanyaan</label>
                <input id="chat-input" x-ref="inp" x-model="input" @keydown.enter.prevent="send()" type="text" maxlength="500" autocomplete="off" enterkeyhint="send"
                       placeholder="Tulis pertanyaan Anda…" class="h-11 min-w-0 flex-1 rounded-xl border border-stone-300 bg-white px-3.5 text-base placeholder:text-stone-500 focus:border-copper-500 focus:ring-4 focus:ring-copper-500/15">
                <button type="button" @click="send()" :disabled="loading || !input.trim()" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand text-white disabled:opacity-40" aria-label="Kirim">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </button>
            </div>
            <p class="mt-2 text-center text-[11px] text-stone-500">Percakapan dilayani otomatis dan dapat diteruskan ke admin kami.</p>
        </div>
    </section>
</div>

@once
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('chatWidget', (cfg) => ({
        cfg, open: false, input: '', loading: false, msgs: [], unread: true,

        now() { return new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }).replace(':', '.'); },

        init() {
            try {
                const s = sessionStorage.getItem('chat_msgs'); if (s) this.msgs = JSON.parse(s).slice(-30);
                this.unread = !sessionStorage.getItem('chat_seen');
            } catch (e) {}
            if (!this.msgs.length) this.msgs.push({ role: 'bot', text: cfg.greeting, time: this.now() });
            this.$watch('open', (v) => { if (v) this.scroll(); });
        },

        openChat() {
            this.open = true; this.unread = false;
            try { sessionStorage.setItem('chat_seen', '1'); } catch (e) {}
            this.$nextTick(() => this.$refs.inp && this.$refs.inp.focus());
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
            this.msgs.push({ role: 'user', text: q, time: this.now() });
            this.loading = true; this.scroll();
            try {
                const r = await fetch(cfg.url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': (document.querySelector('meta[name=csrf-token]') || {}).content || '' },
                    body: JSON.stringify({ message: q, history }),
                });
                if (r.status === 429) {
                    this.msgs.push({ role: 'bot', error: true, time: this.now(), text: 'Terlalu banyak pesan. Tunggu sebentar lalu coba lagi.' });
                } else if (!r.ok) {
                    this.msgs.push({ role: 'bot', error: true, time: this.now(), text: 'Maaf, ada gangguan. Coba lagi, atau hubungi admin.', wa: cfg.wa });
                } else {
                    const d = await r.json();
                    this.msgs.push({ role: 'bot', time: this.now(), text: d.answer, wa: d.wa_url || null, contact: d.contact_url || null });
                }
            } catch (e) {
                this.msgs.push({ role: 'bot', error: true, time: this.now(), text: 'Koneksi bermasalah. Coba lagi, atau hubungi admin.', wa: cfg.wa });
            } finally {
                this.loading = false; this.save(); this.scroll();
            }
        },
    }));
});
</script>
@endonce

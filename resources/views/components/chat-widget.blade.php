<div id="tv-chat-widget" class="fixed right-5 bottom-5 z-40">
    <button
        type="button"
        id="tv-chat-toggle"
        aria-label="Demande à TraceVerte"
        class="inline-flex items-center gap-2 rounded-full bg-primary px-5 py-3.5 font-label text-sm font-semibold text-on-primary shadow-[0_12px_32px_rgba(27,67,50,0.28)] transition-colors hover:bg-forest-green"
    >
        <span class="material-symbols-outlined text-xl" aria-hidden="true">chat</span>
        <span>Demande à TraceVerte</span>
    </button>

    <section
        id="tv-chat-panel"
        class="mt-3 hidden w-[min(92vw,380px)] overflow-hidden rounded-3xl border border-outline-variant bg-surface shadow-[0_24px_64px_rgba(27,67,50,0.22)]"
        aria-label="Assistant TraceVerte"
    >
        <header class="flex items-center justify-between border-b border-surface-container bg-forest-green px-5 py-4 text-pure-white">
            <div>
                <p class="font-headline text-sm font-bold">Demande à TraceVerte</p>
                <p class="text-[11px] text-mint">Assistant traçabilité IA</p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" id="tv-chat-reset" title="Nouvelle conversation" class="rounded-full bg-primary px-3 py-1 text-[11px] font-semibold text-on-primary hover:bg-fresh-green hover:text-forest-green">
                    Nouvelle conversation
                </button>
                <button type="button" id="tv-chat-close" aria-label="Fermer" class="text-mint hover:text-pure-white">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">close</span>
                </button>
            </div>
        </header>

        <div id="tv-chat-messages" class="flex max-h-80 min-h-56 flex-col gap-3 overflow-y-auto bg-surface-container-low p-4 text-sm">
            <div class="self-start rounded-2xl border border-outline-variant bg-surface px-4 py-2.5 text-on-surface">
                Bonjour ! Posez-moi une question sur l’origine, l’Éco-Score ou les étapes d’un produit publié.
            </div>
        </div>

        <form id="tv-chat-form" class="flex items-center gap-2 border-t border-surface-container bg-surface p-3">
            <input
                type="text"
                id="tv-chat-input"
                maxlength="500"
                required
                placeholder="Votre question (500 car. max)..."
                class="flex-1 rounded-full border border-outline-variant bg-surface-container-low px-4 py-2 text-sm text-on-surface focus:border-primary focus:outline-none"
            >
            <button type="submit" id="tv-chat-send" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary text-on-primary hover:bg-forest-green">
                <span class="material-symbols-outlined text-lg" aria-hidden="true">send</span>
            </button>
        </form>
    </section>
</div>

<script>
    (() => {
        const toggle = document.getElementById('tv-chat-toggle');
        const panel = document.getElementById('tv-chat-panel');
        const closeBtn = document.getElementById('tv-chat-close');
        const resetBtn = document.getElementById('tv-chat-reset');
        const form = document.getElementById('tv-chat-form');
        const input = document.getElementById('tv-chat-input');
        const messages = document.getElementById('tv-chat-messages');
        if (!toggle || !panel || !form || !input || !messages) return;

        const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

        const escapeHtml = (str) => str
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');

        const formatBotMessage = (raw) => {
            let html = escapeHtml(raw);
            html = html.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>');
            html = html.replace(/\[([^\]]+)\]\((https?:\/\/[^\s)]+|\/[^\s)]+)\)/g, '<a href="$2" class="font-semibold text-primary underline hover:text-forest-green">$1</a>');
            html = html.replace(/(?:^|\n)\s*\*\s+/g, '<br>• ');
            html = html.replace(/\n/g, '<br>');
            return html.replace(/^<br>/, '');
        };

        const appendBubble = (text, isUser) => {
            const div = document.createElement('div');
            div.className = isUser
                ? 'self-end rounded-2xl bg-primary px-4 py-2.5 text-on-primary max-w-[85%]'
                : 'self-start rounded-2xl border border-outline-variant bg-surface px-4 py-2.5 text-on-surface max-w-[85%] leading-relaxed';
            if (isUser) {
                div.textContent = text;
            } else {
                div.innerHTML = formatBotMessage(text);
            }
            messages.appendChild(div);
            messages.scrollTop = messages.scrollHeight;
        };

        toggle.addEventListener('click', () => panel.classList.toggle('hidden'));
        closeBtn?.addEventListener('click', () => panel.classList.add('hidden'));

        resetBtn?.addEventListener('click', async () => {
            const res = await fetch('{{ route('chat.send') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({ reset: true }),
            });
            const data = await res.json();
            messages.innerHTML = '';
            appendBubble(data.reply ?? 'Nouvelle conversation démarrée.', false);
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const text = input.value.trim();
            if (text.length < 2) return;
            appendBubble(text, true);
            input.value = '';

            try {
                const res = await fetch('{{ route('chat.send') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ message: text }),
                });
                const data = await res.json();
                appendBubble(data.reply ?? data.message ?? 'Service momentanément indisponible.', false);
            } catch {
                appendBubble('Erreur réseau, veuillez réessayer.', false);
            }
        });
    })();
</script>

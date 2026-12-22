@php
$aiRole = auth()->user()?->role === 'admin' ? 'admin' : 'warga';
@endphp

<div id="sahabat-sampah"
    class="fixed bottom-4 right-4 z-[70] sm:bottom-5 sm:right-5"
    data-history-url="{{ route('ai.chat.history') }}"
    data-chat-url="{{ route('ai.chat') }}"
    data-clear-url="{{ route('ai.chat.clear') }}"
    data-role="{{ $aiRole }}">

    <button id="ai-chat-toggle" type="button"
        class="group flex h-12 items-center gap-2 rounded-full bg-[#003629] px-2.5 pr-3.5 text-white shadow-[0_10px_35px_rgba(0,54,41,.28)] transition duration-200 hover:-translate-y-0.5 hover:bg-[#1b4d3e] focus:outline-none focus:ring-4 focus:ring-[#bceed4]"
        aria-expanded="false" aria-controls="ai-chat-panel" aria-label="Buka Sahabat Sampah">
        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#bceed4] text-[#003629]">
            <span class="material-symbols-outlined text-[18px]" style="font-variation-settings:'FILL' 1">eco</span>
        </span>
        <span class="hidden text-left sm:block">
            <span class="block text-xs font-bold leading-tight">Sahabat Sampah</span>
            <span class="block text-[10px] leading-tight text-[#d7eee3]">Asisten RT Siaga</span>
        </span>
    </button>

    <div id="ai-chat-panel"
        class="absolute bottom-14 right-0 hidden h-[min(620px,calc(100vh-7rem))] w-[calc(100vw-2rem)] max-w-[400px] flex-col overflow-hidden rounded-[24px] border border-[#dbe5de] bg-white shadow-[0_24px_70px_rgba(21,29,26,.22)] sm:w-[400px]"
        role="region" aria-label="Percakapan dengan Sahabat Sampah">

        <header class="flex shrink-0 items-center justify-between bg-[#003629] px-4 py-3.5 text-white">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-[#bceed4] text-[#003629]">
                    <span class="material-symbols-outlined text-[22px]" style="font-variation-settings:'FILL' 1">eco</span>
                </span>
                <div>
                    <p class="text-sm font-bold leading-tight">Sahabat Sampah</p>
                    <p class="mt-0.5 flex items-center gap-1.5 text-[11px] text-[#d7eee3]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#70d6a8]"></span>
                        Asisten RT Siaga • Aktif
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-1">
                <button id="ai-chat-clear" type="button"
                    class="rounded-xl p-2 text-[#d7eee3] transition hover:bg-white/10 hover:text-white disabled:cursor-not-allowed disabled:opacity-40"
                    title="Mulai percakapan baru" aria-label="Mulai percakapan baru">
                    <span class="material-symbols-outlined text-[19px]">add_comment</span>
                </button>
                <button id="ai-chat-close" type="button"
                    class="rounded-xl p-2 text-[#d7eee3] transition hover:bg-white/10 hover:text-white"
                    title="Tutup percakapan" aria-label="Tutup percakapan">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>
        </header>

        <div id="ai-chat-messages"
            class="flex-1 space-y-3 overflow-y-auto overscroll-contain bg-[#f2fcf5] px-4 py-4"
            aria-live="polite" aria-relevant="additions">

            <div class="flex items-end gap-2">
                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#bceed4] text-[#003629]">
                    <span class="material-symbols-outlined text-[16px]" style="font-variation-settings:'FILL' 1">eco</span>
                </span>
                <div class="max-w-[84%] rounded-2xl rounded-bl-md bg-white px-3.5 py-3 text-sm leading-6 text-[#151d1a] shadow-sm">
                    @if($aiRole === 'admin')
                    Halo, Admin! Saya siap membantu ringkasan iuran, pembayaran, laporan, dan pengelolaan SIPAS.
                    @else
                    Halo! Saya Sahabat Sampah. Saya dapat membantu tagihan, pembayaran, profil, dan pertanyaan seputar pengelolaan sampah.
                    @endif
                </div>
            </div>

            <div id="ai-chat-suggestions" class="flex flex-wrap gap-2 pl-9">
                @if($aiRole === 'admin')
                <button type="button" class="ai-suggestion rounded-full border border-[#c0c9c3] bg-white px-3 py-2 text-xs font-semibold text-[#245b48] transition hover:border-[#3a6753] hover:bg-[#ecf6ef]" data-question="Ringkasan iuran dan pendapatan bulan ini bagaimana?">Ringkasan bulan ini</button>
                <button type="button" class="ai-suggestion rounded-full border border-[#c0c9c3] bg-white px-3 py-2 text-xs font-semibold text-[#245b48] transition hover:border-[#3a6753] hover:bg-[#ecf6ef]" data-question="Berapa jumlah warga aktif dan pembayaran terbaru?">Status operasional</button>
                @else
                <button type="button" class="ai-suggestion rounded-full border border-[#c0c9c3] bg-white px-3 py-2 text-xs font-semibold text-[#245b48] transition hover:border-[#3a6753] hover:bg-[#ecf6ef]" data-question="Berapa tagihan saya bulan ini dan apa statusnya?">Tagihan saya</button>
                <button type="button" class="ai-suggestion rounded-full border border-[#c0c9c3] bg-white px-3 py-2 text-xs font-semibold text-[#245b48] transition hover:border-[#3a6753] hover:bg-[#ecf6ef]" data-question="Bagaimana cara membayar iuran secara Tunai atau Transfer?">Cara bayar iuran</button>
                @endif
                <button type="button" class="ai-suggestion rounded-full border border-[#c0c9c3] bg-white px-3 py-2 text-xs font-semibold text-[#245b48] transition hover:border-[#3a6753] hover:bg-[#ecf6ef]" data-question="Apa manfaat memilah sampah organik dan anorganik?">Memilah sampah</button>
            </div>
        </div>

        <form id="ai-chat-form" class="shrink-0 border-t border-[#e1ebe4] bg-white p-3">
            @csrf
            <div id="ai-chat-validation" class="mb-2 hidden text-xs font-semibold text-[#ba1a1a]" role="alert"></div>
            <div class="flex items-end gap-2">
                <textarea id="ai-chat-input" name="message" rows="1" maxlength="2000" required
                    class="max-h-28 min-h-11 flex-1 resize-none rounded-2xl border border-[#c0c9c3] bg-[#f9fcfa] px-3.5 py-2.5 text-sm leading-5 text-[#151d1a] outline-none transition placeholder:text-[#707974] focus:border-[#3a6753] focus:ring-2 focus:ring-[#bceed4] disabled:cursor-not-allowed disabled:opacity-60"
                    placeholder="Tulis pertanyaan bebas..." aria-label="Pertanyaan untuk Sahabat Sampah"></textarea>
                <button id="ai-chat-send" type="submit"
                    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#003629] text-white shadow-sm transition hover:bg-[#1b4d3e] disabled:cursor-not-allowed disabled:opacity-50"
                    aria-label="Kirim pesan">
                    <span class="material-symbols-outlined text-[20px]">send</span>
                </button>
            </div>
            <p class="mt-1.5 text-center text-[10px] text-[#707974]">Enter untuk kirim • Shift+Enter untuk baris baru</p>
        </form>
    </div>
</div>

<script>
    (() => {
        const root = document.getElementById('sahabat-sampah');
        if (!root) return;

        const toggle = document.getElementById('ai-chat-toggle');
        const panel = document.getElementById('ai-chat-panel');
        const closeButton = document.getElementById('ai-chat-close');
        const clearButton = document.getElementById('ai-chat-clear');
        const form = document.getElementById('ai-chat-form');
        const input = document.getElementById('ai-chat-input');
        const messages = document.getElementById('ai-chat-messages');
        const sendButton = document.getElementById('ai-chat-send');
        const validation = document.getElementById('ai-chat-validation');
        const csrf = form.querySelector('input[name="_token"]')?.value;

        let isSending = false;
        let activeRequest = null;
        let failedMessage = null;

        const escapeHtml = (value) => {
            const element = document.createElement('div');
            element.textContent = value ?? '';
            return element.innerHTML;
        };

        const scrollBottom = () => {
            requestAnimationFrame(() => {
                messages.scrollTop = messages.scrollHeight;
            });
        };

        const removeWelcomeAndSuggestions = () => {
            document.getElementById('ai-chat-suggestions')?.remove();
        };

        const addMessage = (role, content) => {
            removeWelcomeAndSuggestions();

            const row = document.createElement('div');
            row.className = role === 'user' ?
                'flex justify-end' :
                'flex items-end gap-2';

            if (role === 'assistant') {
                const avatar = document.createElement('span');
                avatar.className = 'flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#bceed4] text-[#003629]';
                avatar.innerHTML = '<span class="material-symbols-outlined text-[16px]" style="font-variation-settings:\'FILL\' 1">eco</span>';
                row.appendChild(avatar);
            }

            const bubble = document.createElement('div');
            bubble.className = role === 'user' ?
                'max-w-[84%] rounded-2xl rounded-tr-md bg-[#003629] px-3.5 py-3 text-sm leading-6 text-white shadow-sm' :
                'max-w-[84%] rounded-2xl rounded-bl-md bg-white px-3.5 py-3 text-sm leading-6 text-[#151d1a] shadow-sm';
            bubble.innerHTML = escapeHtml(content).replace(/\n/g, '<br>');
            row.appendChild(bubble);
            messages.appendChild(row);
            scrollBottom();
        };

        const setLoading = (loading) => {
            isSending = loading;
            sendButton.disabled = loading;
            input.disabled = loading;
            clearButton.disabled = loading;

            document.getElementById('ai-chat-loading')?.remove();
            if (loading) {
                const row = document.createElement('div');
                row.id = 'ai-chat-loading';
                row.className = 'flex items-end gap-2';
                row.innerHTML = `
                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#bceed4] text-[#003629]">
                    <span class="material-symbols-outlined text-[16px]" style="font-variation-settings:'FILL' 1">eco</span>
                </span>
                <div class="flex items-center gap-1 rounded-2xl rounded-bl-md bg-white px-3.5 py-3 shadow-sm" aria-label="Sahabat Sampah sedang mengetik">
                    <span class="h-2 w-2 animate-bounce rounded-full bg-[#3a6753]"></span>
                    <span class="h-2 w-2 animate-bounce rounded-full bg-[#3a6753]" style="animation-delay:.12s"></span>
                    <span class="h-2 w-2 animate-bounce rounded-full bg-[#3a6753]" style="animation-delay:.24s"></span>
                </div>`;
                messages.appendChild(row);
                scrollBottom();
            } else {
                input.disabled = false;
                clearButton.disabled = false;
            }
        };

        const showError = (text, retryMessage = null) => {
            removeWelcomeAndSuggestions();
            const row = document.createElement('div');
            row.className = 'flex items-end gap-2';

            const bubble = document.createElement('div');
            bubble.className = 'max-w-[84%] rounded-2xl rounded-bl-md border border-[#ffdad6] bg-[#fff8f7] px-3.5 py-3 text-sm leading-6 text-[#93000a] shadow-sm';

            const message = document.createElement('p');
            message.textContent = text;
            bubble.appendChild(message);

            if (retryMessage) {
                const retry = document.createElement('button');
                retry.type = 'button';
                retry.className = 'mt-2 rounded-lg border border-[#93000a]/20 px-2.5 py-1.5 text-xs font-bold text-[#93000a] hover:bg-[#ffdad6]';
                retry.textContent = 'Coba lagi';
                retry.addEventListener('click', () => sendMessage(retryMessage, true));
                bubble.appendChild(retry);
            }

            row.appendChild(bubble);
            messages.appendChild(row);
            scrollBottom();
        };

        const showValidation = (text) => {
            validation.textContent = text;
            validation.classList.remove('hidden');
        };

        const clearValidation = () => {
            validation.textContent = '';
            validation.classList.add('hidden');
        };

        const openPanel = async () => {
            panel.classList.remove('hidden');
            panel.classList.add('flex');
            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-label', 'Tutup Sahabat Sampah');

            try {
                const response = await fetch(root.dataset.historyUrl, {
                    headers: {
                        'Accept': 'application/json'
                    },
                });

                if (!response.ok) {
                    showError('Riwayat percakapan belum dapat dimuat. Anda tetap dapat mengirim pertanyaan baru.');
                    return;
                }

                const data = await response.json();
                if (Array.isArray(data.messages) && data.messages.length) {
                    messages.innerHTML = '';
                    data.messages.forEach((message) => addMessage(message.role, message.content));
                    scrollBottom();
                }
            } catch (error) {
                showError('Riwayat percakapan tidak dapat dimuat karena gangguan koneksi.');
            } finally {
                input.focus();
                scrollBottom();
            }
        };

        const closePanel = () => {
            if (activeRequest) activeRequest.abort();
            panel.classList.add('hidden');
            panel.classList.remove('flex');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Buka Sahabat Sampah');
        };

        const sendMessage = async (message, isRetry = false) => {
            const cleanMessage = String(message ?? '').trim();
            if (!cleanMessage || isSending) return;

            if (cleanMessage.length > 2000) {
                showValidation('Pertanyaan maksimal 2.000 karakter.');
                input.focus();
                return;
            }

            clearValidation();
            failedMessage = null;

            if (!isRetry) addMessage('user', cleanMessage);
            input.value = '';
            input.style.height = 'auto';
            setLoading(true);

            activeRequest = new AbortController();
            const timeoutId = window.setTimeout(() => activeRequest.abort(), 55000);

            try {
                const response = await fetch(root.dataset.chatUrl, {
                    method: 'POST',
                    signal: activeRequest.signal,
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({
                        message: cleanMessage
                    }),
                    credentials: 'same-origin',
                });

                const data = await response.json().catch(() => ({}));

                if (!response.ok) {
                    if (response.status === 422) {
                        showError(data.message || 'Pertanyaan tidak valid. Periksa kembali teks Anda.', cleanMessage);
                    } else if (response.status === 429) {
                        showError('Permintaan terlalu cepat. Tunggu sebentar lalu coba kembali.', cleanMessage);
                    } else if (response.status === 503) {
                        showError(data.answer || 'Layanan AI sedang tidak tersedia.', cleanMessage);
                    } else {
                        showError(data.answer || 'Jawaban belum dapat diterima. Silakan coba lagi.', cleanMessage);
                    }
                    failedMessage = cleanMessage;
                    return;
                }

                if (!data.answer) {
                    showError('Respons AI tidak memiliki jawaban yang dapat ditampilkan.', cleanMessage);
                    failedMessage = cleanMessage;
                    return;
                }

                addMessage('assistant', data.answer);
            } catch (error) {
                if (error.name === 'AbortError') {
                    showError('Permintaan membutuhkan waktu terlalu lama. Silakan coba lagi.', cleanMessage);
                } else {
                    showError('Terjadi gangguan koneksi dengan layanan chat.', cleanMessage);
                }
                failedMessage = cleanMessage;
            } finally {
                window.clearTimeout(timeoutId);
                activeRequest = null;
                setLoading(false);
                if (!failedMessage) input.focus();
            }
        };

        toggle.addEventListener('click', () => {
            panel.classList.contains('hidden') ? openPanel() : closePanel();
        });

        closeButton.addEventListener('click', closePanel);

        clearButton.addEventListener('click', async () => {
            clearValidation();
            try {
                const response = await fetch(root.dataset.clearUrl, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    credentials: 'same-origin',
                });

                if (!response.ok) {
                    showError('Percakapan baru belum dapat dibuat. Silakan coba lagi.');
                    return;
                }

                messages.innerHTML = '';
                addMessage('assistant', 'Percakapan baru dimulai. Silakan ajukan pertanyaan apa pun mengenai SIPAS atau pengelolaan sampah.');
                input.focus();
            } catch (error) {
                showError('Percakapan baru tidak dapat dibuat karena gangguan koneksi.');
            }
        });

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            sendMessage(input.value);
        });

        input.addEventListener('input', () => {
            clearValidation();
            input.style.height = 'auto';
            input.style.height = Math.min(input.scrollHeight, 112) + 'px';

            if (input.value.length >= 2000) {
                showValidation('Pertanyaan maksimal 2.000 karakter.');
            }
        });

        input.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
                event.preventDefault();
                form.requestSubmit();
            }
        });

        document.querySelectorAll('.ai-suggestion').forEach((suggestion) => {
            suggestion.addEventListener('click', () => {
                input.value = suggestion.dataset.question || '';
                input.dispatchEvent(new Event('input'));
                input.focus();
            });
        });
    })();
</script>
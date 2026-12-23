<x-app-layout>
    <div class="mx-auto max-w-5xl space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <a href="{{ route('ai-articles.index') }}" class="text-sm font-semibold text-red-700 hover:underline">&larr; Kembali ke AI Article Engine</a>
                <h1 class="mt-3 text-2xl font-extrabold text-gray-900">Chat AI Artikel</h1>
                <p class="mt-1 text-sm text-gray-500">Tanya apa saja, diskusikan ide, atau minta AI membantu menulis dan merevisi artikel.</p>
            </div>
            <span class="rounded-full {{ $aiConfigured ? 'bg-green-50 text-green-700' : 'bg-amber-50 text-amber-800' }} px-3 py-2 text-xs font-bold">
                {{ $aiConfigured ? 'AI siap digunakan' : 'Konfigurasi API diperlukan' }}
            </span>
        </div>

        @unless ($aiConfigured)
            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm leading-6 text-amber-900">
                Tambahkan <code class="rounded bg-amber-100 px-1">GEMINI_API_KEY</code> ke file <code class="rounded bg-amber-100 px-1">.env</code>, lalu jalankan <code class="rounded bg-amber-100 px-1">php artisan config:clear</code> agar chat AI dapat digunakan.
            </div>
        @endunless

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">
            <div id="chat-messages" role="log" aria-live="polite" class="h-[55vh] min-h-80 space-y-5 overflow-y-auto p-5 sm:p-7">
                <div class="flex justify-start">
                    <div class="max-w-[90%] rounded-2xl rounded-tl-sm bg-gray-100 px-4 py-3 text-sm leading-7 text-gray-800 sm:max-w-[80%]">
                        Halo! Saya bisa membantu menjawab pertanyaan, mencari sudut pandang artikel, membuat kerangka, menulis draft, atau memperbaiki tulisan. Ceritakan kebutuhan Anda.
                    </div>
                </div>
            </div>

            <div id="chat-error" role="alert" class="hidden border-t border-red-100 bg-red-50 px-5 py-3 text-sm text-red-700"></div>
            <form id="chat-form" class="border-t border-gray-200 p-4 sm:p-5">
                @csrf
                <label for="chat-input" class="sr-only">Pesan untuk AI</label>
                <div class="flex items-end gap-3">
                    <textarea id="chat-input" rows="2" maxlength="8000" placeholder="Tulis pertanyaan atau instruksi artikel..."
                              class="min-h-12 flex-1 resize-y rounded-xl border-gray-300 text-sm focus:border-red-500 focus:ring-red-500"
                              @disabled(!$aiConfigured)></textarea>
                    <button id="send-button" type="submit"
                            class="shrink-0 rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-50"
                            @disabled(!$aiConfigured)>Kirim</button>
                </div>
                <p class="mt-2 text-xs text-gray-400">Enter untuk mengirim, Shift+Enter untuk baris baru. Hasil AI perlu diperiksa sebelum dipublikasikan.</p>
            </form>
        </section>
    </div>

    <script>
        (() => {
            const messages = [];
            const messageList = document.getElementById('chat-messages');
            const form = document.getElementById('chat-form');
            const input = document.getElementById('chat-input');
            const sendButton = document.getElementById('send-button');
            const errorBox = document.getElementById('chat-error');
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            const scrollToLatest = () => {
                messageList.scrollTop = messageList.scrollHeight;
            };

            const showError = (message) => {
                errorBox.textContent = message;
                errorBox.classList.remove('hidden');
            };

            const addMessage = (role, content) => {
                const row = document.createElement('div');
                row.className = `flex ${role === 'user' ? 'justify-end' : 'justify-start'}`;

                const bubble = document.createElement('div');
                bubble.className = role === 'user'
                    ? 'max-w-[90%] whitespace-pre-wrap break-words rounded-2xl rounded-tr-sm bg-red-700 px-4 py-3 text-sm leading-7 text-white sm:max-w-[80%]'
                    : 'max-w-[90%] whitespace-pre-wrap break-words rounded-2xl rounded-tl-sm bg-gray-100 px-4 py-3 text-sm leading-7 text-gray-800 sm:max-w-[80%]';
                bubble.textContent = content;
                row.appendChild(bubble);
                messageList.appendChild(row);

                if (role === 'assistant') {
                    addDraftForm(row, content);
                }

                scrollToLatest();
            };

            const addDraftForm = (row, content) => {
                const formContainer = document.createElement('div');
                formContainer.className = 'mt-3 border-t border-gray-200 pt-3';

                const title = document.createElement('input');
                title.type = 'text';
                title.maxLength = 255;
                title.required = true;
                title.placeholder = 'Judul artikel';
                title.value = content.match(/^#{1,6}\s+(.+)$/m)?.[1]?.trim() || 'Draft artikel AI';
                title.className = 'mb-2 w-full rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500';

                const keyword = document.createElement('input');
                keyword.type = 'text';
                keyword.maxLength = 255;
                keyword.placeholder = 'Keyword utama (opsional)';
                keyword.className = 'mb-2 w-full rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500';

                const saveButton = document.createElement('button');
                saveButton.type = 'button';
                saveButton.textContent = 'Simpan jawaban sebagai draft';
                saveButton.className = 'rounded-lg bg-white px-3 py-2 text-xs font-bold text-red-700 ring-1 ring-red-200 hover:bg-red-50';
                saveButton.addEventListener('click', async () => {
                    errorBox.classList.add('hidden');
                    saveButton.disabled = true;
                    saveButton.textContent = 'Menyimpan...';

                    try {
                        const response = await fetch(@json(route('ai-articles.chat.drafts.store')), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            body: JSON.stringify({
                                title: title.value,
                                keyword: keyword.value,
                                content,
                            }),
                        });
                        const result = await response.json();

                        if (!response.ok) {
                            throw new Error(result.message || 'Draft gagal disimpan.');
                        }

                        formContainer.replaceChildren();
                        const confirmation = document.createElement('p');
                        confirmation.className = 'text-xs font-semibold text-green-700';
                        confirmation.textContent = result.message + ' ';
                        const editLink = document.createElement('a');
                        editLink.href = result.edit_url;
                        editLink.textContent = 'Edit draft';
                        editLink.className = 'underline';
                        confirmation.appendChild(editLink);
                        formContainer.appendChild(confirmation);
                    } catch (error) {
                        showError(error.message);
                        saveButton.disabled = false;
                        saveButton.textContent = 'Simpan jawaban sebagai draft';
                    }
                });

                formContainer.append(title, keyword, saveButton);
                row.firstElementChild.appendChild(formContainer);
            };

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const content = input.value.trim();
                if (!content || sendButton.disabled) {
                    return;
                }

                errorBox.classList.add('hidden');
                if (messages.length >= 20) {
                    messages.splice(0, 2);
                }
                messages.push({ role: 'user', content });
                addMessage('user', content);
                input.value = '';
                sendButton.disabled = true;
                sendButton.textContent = 'Menunggu...';

                try {
                    const response = await fetch(@json(route('ai-articles.chat.message')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ messages }),
                    });
                    const result = await response.json();

                    if (!response.ok) {
                        messages.pop();
                        throw new Error(result.message || 'Pesan gagal dikirim ke AI.');
                    }

                    messages.push({ role: 'assistant', content: result.reply });
                    addMessage('assistant', result.reply);
                } catch (error) {
                    showError(error.message);
                    input.value = content;
                } finally {
                    sendButton.disabled = false;
                    sendButton.textContent = 'Kirim';
                    input.focus();
                }
            });

            input.addEventListener('keydown', (event) => {
                if (event.key === 'Enter' && !event.shiftKey) {
                    event.preventDefault();
                    form.requestSubmit();
                }
            });
        })();
    </script>
</x-app-layout>

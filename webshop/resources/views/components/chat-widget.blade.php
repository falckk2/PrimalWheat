<div
    x-data="{
        open: false,
        message: '',
        sending: false,
        messages: [],
        async send() {
            const text = this.message.trim();
            if (!text || this.sending) return;
            this.messages.push({ role: 'user', text });
            this.message = '';
            this.sending = true;
            try {
                const response = await fetch('{{ route('assistant.chat') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    },
                    body: JSON.stringify({ message: text }),
                });
                const data = await response.json();
                this.messages.push({ role: 'assistant', text: data.reply ?? '...' });
            } catch (e) {
                this.messages.push({ role: 'assistant', text: '{{ __('The assistant is unavailable right now. Please try again in a moment.') }}' });
            } finally {
                this.sending = false;
                this.$nextTick(() => this.$refs.log.scrollTop = this.$refs.log.scrollHeight);
            }
        },
    }"
    class="fixed bottom-4 right-4 z-50"
>
    <button
        x-show="!open"
        @click="open = true"
        class="rounded-full bg-amber-700 px-5 py-3 font-medium text-white shadow-lg hover:bg-amber-600"
    >
        🌾 {{ __('Grain assistant') }}
    </button>

    <div x-show="open" x-cloak class="flex h-[28rem] w-80 flex-col overflow-hidden rounded-lg border border-stone-300 bg-white shadow-xl">
        <div class="flex items-center justify-between bg-amber-700 px-4 py-2 text-white">
            <span class="font-medium">{{ __('Grain assistant') }}</span>
            <button @click="open = false" class="text-xl leading-none">&times;</button>
        </div>

        <div x-ref="log" class="flex-1 space-y-3 overflow-y-auto p-3 text-sm">
            <div class="rounded-lg bg-stone-100 p-2 text-stone-700">
                {{ __('Hi! Ask me anything about ancient grains — which suits your baking, nutrition, gluten content, or which mill to choose.') }}
            </div>
            <template x-for="(m, i) in messages" :key="i">
                <div
                    :class="m.role === 'user' ? 'bg-amber-100 ml-6' : 'bg-stone-100 mr-6'"
                    class="whitespace-pre-wrap rounded-lg p-2 text-stone-800"
                    x-text="m.text"
                ></div>
            </template>
            <div x-show="sending" class="mr-6 rounded-lg bg-stone-100 p-2 text-stone-400">…</div>
        </div>

        <form @submit.prevent="send" class="flex gap-2 border-t border-stone-200 p-2">
            <input
                x-model="message"
                type="text"
                maxlength="2000"
                placeholder="{{ __('Ask about grains…') }}"
                class="flex-1 rounded border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500"
            >
            <button type="submit" :disabled="sending" class="rounded bg-amber-700 px-3 py-1 text-sm text-white hover:bg-amber-600 disabled:opacity-50">
                {{ __('Send') }}
            </button>
        </form>

        <p class="border-t border-stone-100 px-3 py-1 text-[10px] text-stone-400">
            {{ __('AI-generated information — not medical advice.') }}
        </p>
    </div>
</div>

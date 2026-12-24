<div x-data="chatWidget" class="z-[115]" dir="rtl" x-cloak>

    {{-- Chat Window --}}
    <div x-show="open"
         role="dialog"
         aria-label="المساعد الذكي لمتجر رِواء"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 scale-95"
         class="fixed bottom-4 start-4 sm:bottom-6 sm:start-6 bg-white w-[calc(100vw-2rem)] sm:w-96 h-[min(520px,calc(100dvh-2rem))] rounded-2xl shadow-calm-md flex flex-col border border-slate-200/90 z-[115] overflow-hidden">

        {{-- Header --}}
        <div class="bg-brand-navy px-4 py-3.5 flex items-center justify-between border-b border-white/10 shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-white/10 rounded-xl flex items-center justify-center text-brand-gold-light shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-white text-sm leading-tight">المساعد الذكي</h3>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <span class="w-2 h-2 bg-emerald-400 rounded-full" aria-hidden="true"></span>
                        <span class="text-slate-300 text-xs">متاح للمساعدة</span>
                    </div>
                </div>
            </div>

            <button type="button" @click="open = false" aria-label="إغلاق المحادثة"
                class="w-9 h-9 inline-flex items-center justify-center rounded-xl text-slate-300 hover:text-white hover:bg-white/10 transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Messages --}}
        <div x-ref="scrollContainer" id="chat-scroll-container"
            class="flex-1 overflow-y-auto min-h-0 bg-brand-cream/60 p-4 space-y-3 scroll-smooth"
            style="scrollbar-width: thin; scrollbar-color: #cbd5e1 transparent;">
            <template x-for="msg in messages" :key="msg.id">
                <div :class="msg.sender === 'bot' ? 'flex justify-start' : 'flex justify-end'">
                    <div :class="msg.sender === 'bot'
                        ? 'bg-white text-brand-navy rounded-2xl rounded-ss-sm border border-slate-200/80'
                        : 'bg-brand-navy text-white rounded-2xl rounded-se-sm'"
                        class="max-w-[85%] px-4 py-2.5 text-sm leading-relaxed shadow-xs">
                        <p class="whitespace-pre-wrap break-words" x-text="msg.text"></p>
                        <span dir="ltr"
                            class="block mt-1 text-[11px] font-mono tabular-nums"
                            :class="msg.sender === 'bot' ? 'text-slate-400' : 'text-slate-300'"
                            x-text="msg.time"></span>
                    </div>
                </div>
            </template>

            {{-- Typing Indicator --}}
            <div x-show="isTyping" class="flex justify-start">
                <div class="bg-white border border-slate-200/80 rounded-2xl rounded-ss-sm px-4 py-3 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0ms"></span>
                    <span class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 150ms"></span>
                    <span class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 300ms"></span>
                </div>
            </div>
        </div>

        {{-- Input --}}
        <div class="p-3 bg-white border-t border-slate-200/80 shrink-0">
            <form @submit.prevent="sendMessage" class="flex gap-2 items-center">
                <label for="chat-input" class="sr-only">اكتب رسالتك</label>
                <input id="chat-input" x-model="message" type="text" placeholder="اكتب استفسارك هنا..."
                    @keydown.enter="if ($event.isComposing) return;"
                    class="flex-1 h-11 bg-brand-cream/60 border border-slate-300 text-brand-navy placeholder:text-slate-400 rounded-xl px-3.5 text-sm focus:bg-white focus:border-brand-gold focus:ring-2 focus:ring-brand-gold/25 transition-colors">

                <button type="submit" :disabled="!message.trim() || isTyping" aria-label="إرسال"
                    class="h-11 w-11 bg-brand-navy hover:bg-brand-navy-light text-white disabled:opacity-40 disabled:cursor-not-allowed rounded-xl transition-colors flex items-center justify-center shrink-0 cursor-pointer">
                    <svg class="w-5 h-5 -rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                </button>
            </form>
        </div>
    </div>

    {{-- Compacting Floating Trigger --}}
    <button type="button" @click="toggle()" x-show="!open"
        aria-label="فتح المساعد الذكي"
        :class="compact ? 'w-12 h-12 px-0 justify-center' : 'h-12 px-4 gap-2'"
        class="fixed bottom-4 start-4 sm:bottom-6 sm:start-6 bg-brand-navy text-white hover:bg-brand-navy-light rounded-full shadow-calm-md border border-brand-gold/40 transition-all duration-200 flex items-center z-[110] cursor-pointer">
        <svg class="w-5 h-5 text-brand-gold-light shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>
        <span x-show="!compact" class="text-sm font-medium whitespace-nowrap">المساعد الذكي</span>
    </button>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('chatWidget', () => ({
            open: false,
            compact: false,
            message: '',
            messages: [],
            isTyping: false,
            nextId: 1,
            init() {
                const onScroll = () => {
                    this.compact = window.scrollY > 120;
                };
                onScroll();
                window.addEventListener('scroll', onScroll, { passive: true });
            },
            nowTime() {
                return new Date().toLocaleTimeString('ar-SA', { hour: '2-digit', minute: '2-digit' });
            },
            toggle() {
                this.open = !this.open;
                if (this.open) {
                    if (this.messages.length === 0) {
                        this.messages.push({
                            id: this.nextId++,
                            text: 'مرحباً بك في متجر رِواء. كيف يمكنني مساعدتك اليوم؟',
                            sender: 'bot',
                            time: this.nowTime()
                        });
                    }
                    this.$nextTick(() => this.scrollToBottom());
                }
            },
            async sendMessage() {
                const userMsg = this.message.trim();
                if (!userMsg || this.isTyping) return;

                this.messages.push({
                    id: this.nextId++,
                    text: userMsg,
                    sender: 'user',
                    time: this.nowTime()
                });
                this.message = '';
                this.isTyping = true;
                this.$nextTick(() => this.scrollToBottom());

                try {
                    const res = await fetch('{{ route('chat.send') }}', {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ message: userMsg })
                    });

                    let data = null;
                    try {
                        data = await res.json();
                    } catch (_) {}

                    const reply = (res.ok && data?.reply)
                        ? data.reply
                        : (res.status === 429
                            ? 'عذراً، أرسلت رسائل كثيرة في وقت قصير. يرجى الانتظار دقيقة ثم المحاولة.'
                            : (data?.reply || 'عذراً، حدث خطأ في الاتصال. يرجى المحاولة مرة أخرى.'));

                    this.messages.push({
                        id: this.nextId++,
                        text: reply,
                        sender: 'bot',
                        time: this.nowTime()
                    });
                } catch (_) {
                    this.messages.push({
                        id: this.nextId++,
                        text: 'عذراً، تعذر الاتصال حالياً. يرجى المحاولة مرة أخرى.',
                        sender: 'bot',
                        time: this.nowTime()
                    });
                } finally {
                    this.isTyping = false;
                    this.$nextTick(() => this.scrollToBottom());
                }
            },
            scrollToBottom() {
                const el = this.$refs.scrollContainer;
                if (el) el.scrollTop = el.scrollHeight;
            }
        }));
    });
</script>

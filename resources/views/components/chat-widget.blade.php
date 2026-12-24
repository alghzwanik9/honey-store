<div x-data="chatWidget" class="font-sans" dir="rtl" @keydown.escape.window="open = false" x-cloak>

    <!-- Chat Window -->
    <div x-show="open && !minimized"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-4 scale-95"
         role="dialog" aria-label="المساعد الذكي"
         class="fixed bottom-4 start-4 sm:bottom-6 sm:start-6 bg-white w-[calc(100vw-2rem)] sm:w-96 rounded-2xl shadow-xl flex flex-col border border-slate-200 z-[999] overflow-hidden"
         style="height: min(520px, calc(100dvh - 6rem));">

        <!-- Header -->
        <div class="bg-brand-navy border-b border-white/10 p-4 flex justify-between items-center shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-white/10 rounded-xl flex items-center justify-center text-brand-gold-light border border-white/10 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-white text-sm leading-tight">مساعد متجر رِواء</h3>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <span class="w-2 h-2 bg-emerald-400 rounded-full" aria-hidden="true"></span>
                        <span class="text-slate-300 text-xs">متاح للمساعدة</span>
                    </div>
                </div>
            </div>
            <button type="button" @click="open = false" aria-label="إغلاق المحادثة" title="إغلاق المحادثة"
                class="text-slate-300 hover:text-white hover:bg-white/10 transition-colors p-2 rounded-xl min-h-[36px] min-w-[36px] flex items-center justify-center">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Messages Area -->
        <div x-ref="scrollContainer" id="chat-scroll-container"
            class="flex-1 overflow-y-auto min-h-0 bg-brand-cream/60 p-4 space-y-3 scroll-smooth">
            <template x-for="msg in messages" :key="msg.id">
                <div :class="msg.sender === 'bot' ? 'flex justify-start' : 'flex justify-end'">
                    <div :class="msg.sender === 'bot'
                        ? 'bg-white text-slate-800 border border-slate-200/80 rounded-2xl rounded-ss-sm'
                        : 'bg-brand-navy text-white rounded-2xl rounded-se-sm'"
                        class="max-w-[85%] px-4 py-3 text-sm leading-relaxed">
                        <p class="whitespace-pre-wrap break-words" x-text="msg.text"></p>
                        <span class="block mt-1 text-[11px] font-mono tabular-nums" dir="ltr"
                            :class="msg.sender === 'bot' ? 'text-slate-600 text-start' : 'text-slate-300 text-end'"
                            x-text="msg.time"></span>
                    </div>
                </div>
            </template>

            <!-- Typing Indicator -->
            <div x-show="isTyping" class="flex justify-start" role="status" aria-label="جاري كتابة الرد">
                <div class="bg-white border border-slate-200/80 rounded-2xl rounded-ss-sm px-4 py-3 flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 0ms"></span>
                    <span class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 150ms"></span>
                    <span class="w-1.5 h-1.5 bg-slate-400 rounded-full animate-bounce" style="animation-delay: 300ms"></span>
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="p-3 bg-white border-t border-slate-200/80 shrink-0">
            <form @submit.prevent="sendMessage" class="flex gap-2 items-center">
                <label for="chat-message-input" class="sr-only">اكتب رسالتك</label>
                <input id="chat-message-input" x-model="message" type="text" placeholder="اكتب سؤالك عن العسل..."
                    @keydown.enter="if ($event.isComposing) $event.preventDefault()"
                    class="flex-1 h-11 bg-slate-50 border border-slate-300 text-slate-900 rounded-xl px-4 focus:bg-white focus:ring-2 focus:ring-brand-gold/25 focus:border-brand-gold-dark transition-colors placeholder:text-slate-500 text-sm">

                <button type="submit" :disabled="!message.trim() || isTyping" aria-label="إرسال الرسالة"
                    class="h-11 w-11 shrink-0 bg-brand-navy hover:bg-brand-navy-light text-white disabled:opacity-40 disabled:cursor-not-allowed rounded-xl transition-colors flex items-center justify-center">
                    <svg class="w-5 h-5 transform rtl:-rotate-90 ltr:rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <!-- Floating Toggle Button (compacts smoothly on scroll) -->
    <button type="button" @click="toggle()"
        :aria-label="open ? 'إغلاق المساعد الذكي' : 'فتح المساعد الذكي'"
        :aria-expanded="open.toString()"
        class="fixed bottom-4 start-4 sm:bottom-6 sm:start-6 bg-brand-navy text-white border border-white/15 shadow-calm-md hover:bg-brand-navy-light transition-all duration-200 flex items-center justify-center gap-2 z-[90] rounded-full"
        :class="[
            open && !minimized ? 'scale-0 opacity-0 pointer-events-none' : 'scale-100 opacity-100',
            compact ? 'h-12 w-12 px-0' : 'h-12 px-4'
        ]">
        <svg class="w-5 h-5 text-brand-gold-light shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>
        <span x-show="!compact" class="text-sm font-medium whitespace-nowrap hidden sm:inline">المساعد الذكي</span>
    </button>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('chatWidget', () => ({
            open: false,
            minimized: false,
            compact: false,
            message: '',
            messages: [],
            nextId: 1,
            isTyping: false,
            init() {
                const updateCompact = () => {
                    this.compact = window.scrollY > 120;
                };
                updateCompact();
                window.addEventListener('scroll', updateCompact, { passive: true });
            },
            now() {
                return new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', hour12: true });
            },
            pushMessage(sender, text) {
                this.messages.push({ id: this.nextId++, text, sender, time: this.now() });
                this.$nextTick(() => this.scrollToBottom());
            },
            toggle() {
                this.open = !this.open;
                if (this.open) {
                    this.minimized = false;
                    this.$nextTick(() => this.scrollToBottom());
                    if (this.messages.length === 0) {
                        this.pushMessage('bot', 'مرحباً بك! أنا مساعد متجر رِواء. كيف يمكنني مساعدتك اليوم؟');
                    }
                }
            },
            async sendMessage() {
                const userMsg = this.message.trim();
                if (!userMsg || this.isTyping) return;
                this.pushMessage('user', userMsg);
                this.message = '';
                this.isTyping = true;

                try {
                    const res = await fetch('{{ route('chat.send') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ message: userMsg })
                    });
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok || !data.reply) {
                        throw new Error(data.reply || 'تعذر الحصول على رد حالياً. يرجى المحاولة لاحقاً.');
                    }
                    this.pushMessage('bot', data.reply);
                } catch (error) {
                    this.pushMessage('bot', error.message || 'عذراً، حدث خطأ في الاتصال. يرجى المحاولة مرة أخرى.');
                } finally {
                    this.isTyping = false;
                }
            },
            scrollToBottom() {
                const el = this.$refs.scrollContainer;
                if (el) el.scrollTop = el.scrollHeight;
            }
        }));
    });
</script>

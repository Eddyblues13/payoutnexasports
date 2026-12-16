<details id="chat-widget" class="group fixed right-4 bottom-4 z-50 sm:right-6 sm:bottom-6">
    <summary class="relative flex cursor-pointer list-none items-center gap-2.5 rounded-full border border-white/15 bg-[#0e141b]/95 p-1.5 text-sm font-semibold text-white shadow-2xl shadow-black/70 backdrop-blur-md transition hover:border-[#2ee5b5]/45 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5] sm:pl-4 [&::-webkit-details-marker]:hidden">
        <span class="hidden sm:inline sm:group-open:hidden">Payout Support</span>
        <span class="hidden sm:group-open:inline">Close</span>
        <span class="flex size-9 items-center justify-center rounded-full bg-[#2ee5b5] text-[#041510]">
            <svg class="size-4.5 group-open:hidden" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
            <x-icon name="x" class="hidden size-4.5 group-open:block" stroke-width="2.5" />
        </span>
        @if ($unreadSupportRepliesCount > 0)
            <span data-chat-unread class="absolute -top-1 -right-1 flex min-w-5 items-center justify-center rounded-full bg-rose-500 px-1 text-[11px] leading-5 font-semibold text-white tabular-nums ring-2 ring-[#050709] group-open:hidden">{{ $unreadSupportRepliesCount }}<span class="sr-only"> unread {{ Str::plural('reply', $unreadSupportRepliesCount) }}</span></span>
        @else
            <span class="absolute -bottom-0.5 -left-0.5 size-3.5 rounded-full bg-emerald-400 ring-2 ring-[#050709]" aria-hidden="true"></span>
        @endif
        <span class="sr-only">Toggle live support chat</span>
    </summary>

    <div class="absolute right-0 bottom-full mb-3 w-[min(22rem,calc(100vw-2rem))] overflow-hidden rounded-2xl border border-white/12 bg-[#0c1015] shadow-2xl shadow-black/70">
        <div class="flex items-center gap-3 border-b border-white/8 p-4">
            <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-[#2ee5b5]/15 text-[#2ee5b5]">
                <x-icon name="chat" />
            </span>
            <div>
                <p class="font-semibold text-white">Live Payout Support</p>
                <p class="text-xs text-slate-400">Our settlement team is online to help.</p>
            </div>
        </div>

        @auth
            <div data-chat data-chat-url="{{ route('support.messages.index') }}">
                <div data-chat-messages class="h-72 overflow-y-auto px-4 py-3" aria-live="polite">
                    <p class="py-10 text-center text-sm text-slate-400">Loading your conversation…</p>
                </div>

                <form method="POST" action="{{ route('support.messages.store') }}" data-chat-form class="border-t border-white/8 p-3">
                    @csrf
                    <label for="chat-message" class="sr-only">Message</label>
                    <div class="flex items-end gap-2">
                        <textarea id="chat-message" name="body" rows="2" maxlength="2000" required placeholder="Type your message…" class="block w-full resize-none rounded-xl border border-white/12 bg-[#06090d] px-3 py-2 text-sm text-white transition placeholder:text-slate-500 focus:border-[#2ee5b5] focus:ring-4 focus:ring-[#2ee5b5]/15 focus:outline-none"></textarea>
                        <button type="submit" class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#2ee5b5] text-[#041510] transition hover:bg-[#55f2c8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5] disabled:opacity-60">
                            <span class="sr-only">Send message</span>
                            <x-icon name="send" class="size-4" />
                        </button>
                    </div>
                    <p data-chat-error role="alert" class="mt-2 hidden text-xs text-rose-400"></p>
                </form>
            </div>
        @else
            <div class="p-5">
                <p class="text-sm leading-relaxed text-slate-400">Sign in to start a conversation with our payout support team.</p>
                <a href="{{ route('login') }}" class="mt-4 flex w-full items-center justify-center rounded-xl bg-[#2ee5b5] px-4 py-2.5 text-sm font-bold text-[#041510] transition hover:bg-[#55f2c8]">Sign in to chat</a>
            </div>
        @endauth
    </div>
</details>

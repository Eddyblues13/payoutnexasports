@use('Illuminate\Support\Number')

<x-layouts.app title="Plans">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">Plans</h1>
        <p class="mt-1 text-slate-400">Compare payout speed tiers and settlement limits available to your account.</p>
    </div>

    @if ($plans->isEmpty())
        <div class="obsidian-card mt-8 flex flex-col items-center rounded-2xl border-dashed border-white/15 px-6 py-20 text-center">
            <span class="flex size-14 items-center justify-center rounded-2xl bg-[#2ee5b5]/12 text-[#2ee5b5] ring-1 ring-[#2ee5b5]/25 ring-inset">
                <x-icon name="trophy" class="size-7" />
            </span>
            <p class="mt-5 text-lg font-semibold text-white">No plans available yet</p>
            <p class="mt-2 max-w-sm text-sm text-slate-400">New payout plans will appear here as soon as they're ready.</p>
        </div>
    @else
        <div class="mt-8 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($plans as $plan)
                <article class="obsidian-card flex flex-col rounded-2xl p-6 transition hover:border-[#2ee5b5]/30" aria-labelledby="plan-{{ $plan->id }}-name">
                    <div class="flex-1">
                        <h2 id="plan-{{ $plan->id }}-name" class="text-lg font-semibold text-white">{{ $plan->name }}</h2>
                        <p class="mt-3 font-mono text-3xl font-extrabold tracking-tight text-[#2ee5b5] tabular-nums">{{ Number::currency($plan->price_in_cents / 100) }}</p>

                        @if ($plan->description)
                            <p class="mt-3 text-sm leading-relaxed text-slate-400">{{ $plan->description }}</p>
                        @endif

                        @if (filled($plan->features))
                            <ul class="mt-5 space-y-2.5 text-sm text-slate-200">
                                @foreach ($plan->features as $feature)
                                    <li class="flex items-start gap-2.5">
                                        <span class="mt-0.5 flex size-5 shrink-0 items-center justify-center rounded-full bg-[#2ee5b5]/15 text-[#2ee5b5]">
                                            <x-icon name="check" class="size-3" stroke-width="3" />
                                        </span>
                                        {{ $feature }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <button type="button" data-open-chat data-chat-message="Hi! I'd like to know more about the {{ $plan->name }} plan." class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl bg-[#2ee5b5] px-4 py-2.5 text-sm font-bold text-[#041510] shadow-sm transition hover:bg-[#55f2c8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]">
                        <x-icon name="chat" class="size-4" />
                        Ask about this plan
                    </button>
                </article>
            @endforeach
        </div>
    @endif
</x-layouts.app>

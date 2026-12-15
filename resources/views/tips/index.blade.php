<x-layouts.app title="Tips">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">Tips</h1>
        <p class="mt-1 text-slate-400">Helpful guides for faster payouts, network verification, and market withdrawals.</p>
    </div>

    @if ($tips->isEmpty())
        <div class="obsidian-card mt-8 flex flex-col items-center rounded-2xl border-dashed border-white/15 px-6 py-20 text-center">
            <span class="flex size-14 items-center justify-center rounded-2xl bg-[#2ee5b5]/12 text-[#2ee5b5] ring-1 ring-[#2ee5b5]/25 ring-inset">
                <x-icon name="lightbulb" class="size-7" />
            </span>
            <p class="mt-5 text-lg font-semibold text-white">No tips yet</p>
            <p class="mt-2 max-w-sm text-sm text-slate-400">Our team is writing payout guides for you. Check back soon.</p>
        </div>
    @else
        <div class="mt-8 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($tips as $tip)
                <article class="obsidian-card group relative flex flex-col rounded-2xl p-6 transition hover:border-[#2ee5b5]/40">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-amber-400/12 text-amber-400 ring-1 ring-amber-400/25 ring-inset">
                        <x-icon name="lightbulb" />
                    </span>
                    <h2 class="mt-4 font-semibold text-white">
                        <a href="{{ route('tips.show', $tip) }}" class="focus-visible:outline-none">
                            <span class="absolute inset-0 rounded-2xl group-has-focus-visible:outline-2 group-has-focus-visible:outline-offset-2 group-has-focus-visible:outline-[#2ee5b5]" aria-hidden="true"></span>
                            {{ $tip->title }}
                        </a>
                    </h2>
                    <p class="mt-2 flex-1 text-sm leading-relaxed text-slate-400">{{ $tip->excerpt() }}</p>
                    <p class="mt-4 flex items-center justify-between gap-3 text-xs text-slate-400">
                        <time datetime="{{ $tip->published_at->toDateString() }}">{{ $tip->published_at->format('M j, Y') }}</time>
                        <span class="inline-flex items-center gap-1 font-semibold text-[#2ee5b5]">
                            Read tip
                            <x-icon name="arrow-right" class="size-3.5" />
                        </span>
                    </p>
                </article>
            @endforeach
        </div>

        @if ($tips->hasPages())
            <div class="mt-6">
                {{ $tips->links() }}
            </div>
        @endif
    @endif
</x-layouts.app>

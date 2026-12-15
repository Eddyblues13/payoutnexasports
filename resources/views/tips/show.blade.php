<x-layouts.app :title="$tip->title">
    <a href="{{ route('tips') }}" class="inline-flex items-center gap-1.5 rounded-lg text-sm font-medium text-slate-400 transition hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]">
        <x-icon name="arrow-left" class="size-4" />
        All tips
    </a>

    <article class="obsidian-card mt-4 max-w-3xl rounded-2xl p-6 sm:p-10">
        <p class="text-sm text-slate-400">
            <time datetime="{{ $tip->published_at->toDateString() }}">{{ $tip->published_at->format('F j, Y') }}</time>
        </p>
        <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-balance text-white sm:text-3xl">{{ $tip->title }}</h1>
        <div class="mt-6 text-base leading-relaxed whitespace-pre-line text-slate-300">{{ $tip->body }}</div>
    </article>
</x-layouts.app>

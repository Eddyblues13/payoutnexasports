@props(['href' => null])

<a href="{{ $href ?? route('home') }}" {{ $attributes->merge(['class' => 'flex items-center gap-2.5 rounded-lg focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#2ee5b5]']) }}>
    <span class="flex size-9 items-center justify-center rounded-xl bg-linear-to-br from-sky-500 via-cyan-400 to-[#2ee5b5] text-[#041510] shadow-md shadow-[#2ee5b5]/20 ring-1 ring-white/25 ring-inset">
        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
            <polyline points="16 7 22 7 22 13" />
        </svg>
    </span>
    <span class="text-lg font-bold tracking-tight text-white">{{ config('app.name', 'Laravel') }}</span>
</a>

@if (session('status'))
    <div role="status" class="mb-6 flex items-start gap-3 rounded-xl border border-[#2ee5b5]/30 bg-[#2ee5b5]/10 px-4 py-3 text-sm font-medium text-[#2ee5b5]">
        <x-icon name="check" class="mt-0.5 size-4 shrink-0" />
        <p>{{ session('status') }}</p>
    </div>
@endif

@if (session('error'))
    <div role="alert" class="mb-6 flex items-start gap-3 rounded-xl border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-sm font-medium text-rose-300">
        <x-icon name="x" class="mt-0.5 size-4 shrink-0" />
        <p>{{ session('error') }}</p>
    </div>
@endif

@props(['label', 'name', 'type' => 'text', 'hint' => null, 'value' => null])

@php
    $hasError = $errors->has($name);
    $isPassword = $type === 'password';
    $describedBy = collect([
        $hint ? "{$name}-hint" : null,
        $hasError ? "{$name}-error" : null,
    ])->filter()->implode(' ');
@endphp

<div>
    <label for="{{ $name }}" class="block text-sm font-medium text-slate-300">{{ $label }}</label>

    <div class="relative mt-2">
        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="{{ $type }}"
            @unless ($isPassword) value="{{ old($name, $value) }}" @endunless
            @if ($hasError) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->class([
                'block w-full rounded-xl border bg-[#0c1015] px-4 py-3 text-sm text-white shadow-xs transition placeholder:text-slate-500 focus:ring-4 focus:outline-none',
                'border-white/12 focus:border-[#2ee5b5] focus:ring-[#2ee5b5]/15' => ! $hasError,
                'border-rose-400/70 focus:border-rose-400 focus:ring-rose-500/15' => $hasError,
                'pr-12' => $isPassword,
            ]) }}
        >

        @if ($isPassword)
            <button type="button" data-password-toggle aria-label="Show password" aria-pressed="false" class="absolute inset-y-0 right-0 flex items-center rounded-r-xl px-4 text-slate-400 transition hover:text-slate-200 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-[#2ee5b5]">
                <x-icon name="eye" data-show-icon />
                <x-icon name="eye-off" class="hidden size-5" data-hide-icon />
            </button>
        @endif
    </div>

    @if ($hint)
        <p id="{{ $name }}-hint" class="mt-2 text-xs text-slate-400">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $name }}-error" class="mt-2 text-sm text-rose-400">{{ $message }}</p>
    @enderror
</div>

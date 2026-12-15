@props(['label', 'name', 'hint' => null, 'value' => null, 'rows' => 4])

@php
    $hasError = $errors->has($name);
    $describedBy = collect([
        $hint ? "{$name}-hint" : null,
        $hasError ? "{$name}-error" : null,
    ])->filter()->implode(' ');
@endphp

<div>
    <label for="{{ $name }}" class="block text-sm font-medium text-slate-300">{{ $label }}</label>

    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @if ($hasError) aria-invalid="true" @endif
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        {{ $attributes->class([
            'mt-2 block w-full rounded-xl border bg-[#0c1015] px-4 py-3 text-sm text-white shadow-xs transition placeholder:text-slate-500 focus:ring-4 focus:outline-none',
            'border-white/12 focus:border-[#2ee5b5] focus:ring-[#2ee5b5]/15' => ! $hasError,
            'border-rose-400/70 focus:border-rose-400 focus:ring-rose-500/15' => $hasError,
        ]) }}
    >{{ old($name, $value) }}</textarea>

    @if ($hint)
        <p id="{{ $name }}-hint" class="mt-2 text-xs text-slate-400">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $name }}-error" class="mt-2 text-sm text-rose-400">{{ $message }}</p>
    @enderror
</div>

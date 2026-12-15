<x-layouts.guest title="Forgot password">
    <h1 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">Forgot your password?</h1>
    <p class="mt-2 text-sm text-slate-400">Enter your email address and we'll send you a link to choose a new one.</p>

    <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-5">
        @csrf

        <x-input-field label="Email address" name="email" type="email" autocomplete="email" placeholder="you@example.com" required autofocus />

        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#2ee5b5] px-4 py-3 text-sm font-bold text-[#041510] shadow-lg shadow-[#2ee5b5]/20 transition hover:bg-[#55f2c8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]">
            Email reset link
            <x-icon name="arrow-right" class="size-4" />
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-400">
        Remembered it?
        <a href="{{ route('login') }}" class="font-semibold text-[#2ee5b5] transition hover:text-[#55f2c8]">Back to sign in</a>
    </p>
</x-layouts.guest>

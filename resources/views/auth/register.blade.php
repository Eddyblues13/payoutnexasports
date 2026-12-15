<x-layouts.guest title="Create account">
    <h1 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">Create your account</h1>
    <p class="mt-2 text-sm text-slate-400">Start requesting fast payouts and tracking live markets in minutes.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
        @csrf

        <x-input-field label="Full name" name="name" autocomplete="name" placeholder="Jane Doe" required autofocus />

        <x-input-field label="Email address" name="email" type="email" autocomplete="email" placeholder="you@example.com" required />

        <x-input-field label="Password" name="password" type="password" autocomplete="new-password" placeholder="Create a password" hint="Use at least 8 characters." required />

        <x-input-field label="Confirm password" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Repeat your password" required />

        <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#2ee5b5] px-4 py-3 text-sm font-bold text-[#041510] shadow-lg shadow-[#2ee5b5]/20 transition hover:bg-[#55f2c8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5]">
            Create account
            <x-icon name="arrow-right" class="size-4" />
        </button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-400">
        Already have an account?
        <a href="{{ route('login') }}" class="font-semibold text-[#2ee5b5] transition hover:text-[#55f2c8]">Sign in</a>
    </p>
</x-layouts.guest>

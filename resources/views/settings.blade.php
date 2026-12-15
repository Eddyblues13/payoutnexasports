<x-layouts.app title="Settings">
    <div>
        <h1 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">Settings</h1>
        <p class="mt-1 text-slate-400">Manage your payout account profile and password.</p>
    </div>

    <div class="mt-8 grid grid-cols-1 items-start gap-6 lg:grid-cols-2">
        <section class="obsidian-card rounded-2xl p-5 sm:p-6" aria-labelledby="profile-heading">
            <div class="flex items-center gap-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#2ee5b5]/12 text-[#2ee5b5] ring-1 ring-[#2ee5b5]/25 ring-inset">
                    <x-icon name="user" />
                </span>
                <div>
                    <h2 id="profile-heading" class="text-lg font-semibold text-white">Profile</h2>
                    <p class="text-xs text-slate-400">Your name and the email you sign in with.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
                @csrf
                @method('PUT')

                <x-input-field label="Full name" name="name" :value="$user->name" autocomplete="name" required />

                <x-input-field label="Email address" name="email" type="email" :value="$user->email" autocomplete="email" required />

                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#2ee5b5] px-5 py-3 text-sm font-bold text-[#041510] shadow-lg shadow-[#2ee5b5]/15 transition hover:bg-[#55f2c8] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#2ee5b5] sm:w-auto">
                    <x-icon name="check" class="size-4" />
                    Save profile
                </button>
            </form>
        </section>

        <section class="obsidian-card rounded-2xl p-5 sm:p-6" aria-labelledby="password-heading">
            <div class="flex items-center gap-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-amber-400/12 text-amber-400 ring-1 ring-amber-400/25 ring-inset">
                    <x-icon name="key" />
                </span>
                <div>
                    <h2 id="password-heading" class="text-lg font-semibold text-white">Password</h2>
                    <p class="text-xs text-slate-400">Use a long password you don't use anywhere else.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-5">
                @csrf
                @method('PUT')

                <x-input-field label="Current password" name="current_password" type="password" autocomplete="current-password" required />

                <x-input-field label="New password" name="password" type="password" autocomplete="new-password" hint="Use at least 8 characters." required />

                <x-input-field label="Confirm new password" name="password_confirmation" type="password" autocomplete="new-password" required />

                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-[#041510] shadow-sm transition hover:bg-slate-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white sm:w-auto">
                    <x-icon name="key" class="size-4" />
                    Update password
                </button>
            </form>
        </section>
    </div>
</x-layouts.app>

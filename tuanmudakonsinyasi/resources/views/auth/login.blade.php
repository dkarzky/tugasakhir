<x-guest-layout>
    <div class="flex min-h-screen items-center justify-center px-4 py-10">
        <div class="coffee-shell w-full max-w-md p-8">
            <div class="mb-8 text-center">
                <p class="text-xs font-medium uppercase tracking-[0.25em] text-[#8f6c4f]">Kedai Tuan Muda</p>
                <h1 class="mt-2 text-3xl font-bold text-[#3a291d]">Masuk ke Akun</h1>
                <p class="mt-2 text-sm text-[#7a5a40]">Gunakan email dan password terdaftar.</p>
            </div>

            <x-auth-session-status class="mb-4 text-sm font-medium text-[#7a5a40]" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-[#6b4b34]">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="nama@email.com"
                        class="coffee-input"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs" />
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-medium text-[#6b4b34]">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        placeholder="Masukkan password"
                        class="coffee-input"
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs" />
                </div>

                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-[#7a5a40]">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded border-[#c8ad91] text-[#6b4b34] shadow-sm focus:ring-[#d2b69a]">
                        <span>{{ __('Remember me') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm font-medium text-[#8f6c4f] transition hover:text-[#6b4b34]" href="{{ route('password.request') }}">
                            {{ __('Lupa password?') }}
                        </a>
                    @endif
                </div>

                <button type="submit" class="coffee-btn w-full px-4 py-2.5 text-sm">
                    Masuk
                </button>
            </form>
        </div>
    </div>
</x-guest-layout>
<x-guest-layout>
    <div class="space-y-3">
        <div class="text-center">
            <h2 class="text-[2rem] font-bold text-slate-900">Welcome back</h2>
            <p class="mt-0.5 text-slate-500">Sign in to continue your journey</p>
        </div>

        <x-auth-session-status class="mb-2" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-2.5">
            @csrf

            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="flex items-center justify-between gap-4 pt-0.5">
                <label for="remember_me" class="inline-flex items-center text-sm font-medium text-slate-500">
                    <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-[#155DFC] shadow-sm focus:ring-[#155DFC]" name="remember">
                    <span class="ms-2">{{ __('Remember me') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm font-semibold text-[#155DFC] transition hover:text-[#104CCF]" href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif
            </div>

            <x-primary-button class="w-full justify-center py-3 text-sm font-bold uppercase tracking-wide shadow-none">
                {{ __('SIGN IN') }}
            </x-primary-button>

            <p class="pt-1 text-center text-sm text-slate-500">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-semibold text-[#155DFC] hover:text-[#104CCF]">Create account</a>
            </p>
        </form>
    </div>
</x-guest-layout>

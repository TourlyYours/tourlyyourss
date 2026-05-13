<x-guest-layout>
    <div x-data="{ role: '{{ old('role', 'traveler') }}' }" class="space-y-3">
        <div class="text-center">
            <h2 class="text-[2rem] font-bold text-slate-900">Create your account</h2>
            <p class="mt-0.5 text-slate-500">Join the CALABARZON travel community</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-2.5">
            @csrf

            <div>
                <p class="mb-2 text-sm font-semibold text-slate-700">I am a</p>
                <div class="grid grid-cols-2 gap-2">
                    <label class="relative cursor-pointer rounded-2xl border px-2 py-2.5 text-center transition" :class="role === 'traveler' ? 'border-[#155DFC] bg-[#155DFC]/10 shadow-[0_8px_20px_rgba(21,93,252,0.16)]' : 'border-slate-200 bg-white hover:border-slate-300'">
                        <input type="radio" name="role" value="traveler" class="sr-only" x-model="role">
                        <span x-show="role === 'traveler'" x-cloak class="absolute right-2 top-2 inline-flex h-5 w-5 items-center justify-center rounded-full bg-[#155DFC] text-white">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-8 8a1 1 0 0 1-1.42-.003l-4-4a1 1 0 0 1 1.414-1.414l3.293 3.293 7.297-7.296a1 1 0 0 1 1.41.006Z" clip-rule="evenodd"/></svg>
                        </span>
                        <span class="mx-auto mb-1 inline-flex h-9 w-9 items-center justify-center rounded-xl" :class="role === 'traveler' ? 'bg-[#155DFC]/15 text-[#155DFC]' : 'bg-slate-100 text-slate-500'">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="3.2"></circle><path d="M5 19c1.8-3.1 4.2-4.6 7-4.6s5.2 1.5 7 4.6"></path></svg>
                        </span>
                        <p class="text-base font-bold text-slate-900">Traveler</p>
                        <p class="mt-0.5 text-xs text-slate-500">Plan trips & explore</p>
                    </label>
                    <label class="relative cursor-pointer rounded-2xl border px-2 py-2.5 text-center transition" :class="role === 'travel_agency' ? 'border-[#155DFC] bg-[#155DFC]/10 shadow-[0_8px_20px_rgba(21,93,252,0.16)]' : 'border-slate-200 bg-white hover:border-slate-300'">
                        <input type="radio" name="role" value="travel_agency" class="sr-only" x-model="role">
                        <span x-show="role === 'travel_agency'" x-cloak class="absolute right-2 top-2 inline-flex h-5 w-5 items-center justify-center rounded-full bg-[#155DFC] text-white">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-8 8a1 1 0 0 1-1.42-.003l-4-4a1 1 0 0 1 1.414-1.414l3.293 3.293 7.297-7.296a1 1 0 0 1 1.41.006Z" clip-rule="evenodd"/></svg>
                        </span>
                        <span class="mx-auto mb-1 inline-flex h-9 w-9 items-center justify-center rounded-xl" :class="role === 'travel_agency' ? 'bg-[#155DFC]/15 text-[#155DFC]' : 'bg-slate-100 text-slate-500'">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="7" width="18" height="13" rx="2"></rect><path d="M8 7V5h8v2M7 12h10"></path></svg>
                        </span>
                        <p class="text-base font-bold text-slate-900">Travel Agency</p>
                        <p class="mt-0.5 text-xs text-slate-500">Manage tours & packages</p>
                    </label>
                </div>
                <x-input-error :messages="$errors->get('role')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="name" :value="__('Full Name')" />
                <x-text-input id="name" class="mt-1 block w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div x-show="role === 'travel_agency'" x-cloak>
                <x-input-label for="agency_name" :value="__('Agency Name')" />
                <x-text-input id="agency_name" class="mt-1 block w-full" type="text" name="agency_name" :value="old('agency_name')" autocomplete="organization" />
                <x-input-error :messages="$errors->get('agency_name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input id="password_confirmation" class="mt-1 block w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <x-primary-button class="w-full justify-center py-3 text-sm font-bold uppercase tracking-wide shadow-none">CREATE ACCOUNT</x-primary-button>

            <p class="text-center text-sm text-slate-500">
                Already have an account?
                <a href="{{ route('login') }}" class="font-semibold text-[#155DFC]">Sign in</a>
            </p>
        </form>
    </div>
</x-guest-layout>

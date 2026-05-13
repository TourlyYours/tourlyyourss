<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans {{ auth()->check() && auth()->user()->isAdmin() ? 'ty-admin' : '' }} {{ auth()->check() && auth()->user()->isTravelAgency() ? 'ty-agency' : '' }} {{ auth()->check() && auth()->user()->isTraveler() ? 'ty-traveler' : '' }}">
        @php
            $showTravelerTopProfileControls = auth()->check()
                && auth()->user()->isTraveler();
        @endphp
        <div class="ty-shell">
            @include('layouts.navigation')

            <div class="ty-main">
                @isset($header)
                    <header class="ty-topbar">
                        <div class="ty-topbar-inner">
                            <div class="w-full">{{ $header }}</div>
                            @if (! auth()->user()->isAdmin())
                                <div class="flex items-center gap-3">
                                    <div class="hidden text-sm text-slate-500 sm:block">
                                        {{ auth()->user()->name }} · {{ auth()->user()->roleLabel }}
                                    </div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="ty-btn-secondary !rounded-lg !px-3 !py-2 !text-sm">
                                            Log Out
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </header>
                @endisset

                <main>
                    {{ $slot }}
                </main>

                @if ($showTravelerTopProfileControls)
                    @include('traveler.partials.top-profile-controls')
                @endif
            </div>
        </div>
    </body>
</html>

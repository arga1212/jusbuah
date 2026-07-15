<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased" x-data @keydown.escape.window="$store.sidebar.closeMobile()">
        <div class="min-h-dvh bg-surface flex">
            {{-- Sidebar --}}
            @include('layouts.sidebar')

            {{-- Mobile overlay --}}
            <div x-show="$store.sidebar.mobileOpen"
                 @click="$store.sidebar.closeMobile()"
                 class="fixed inset-0 bg-black/20 backdrop-blur-sm z-30 lg:hidden"
                 x-transition:enter="transition duration-200 ease-out"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition duration-200 ease-out"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 x-cloak></div>

            {{-- Main content area --}}
            <div class="flex-1 flex flex-col min-h-dvh transition-all duration-200 ease-out"
                 :class="$store.sidebar.open ? 'lg:ml-64' : 'lg:ml-20'">
                {{-- Top bar --}}
                @include('layouts.topbar')

                {{-- Page header --}}
                @isset($header)
                    <div class="px-5 sm:px-6 lg:px-10 pt-8 lg:pt-10 pb-2">
                        {{ $header }}
                    </div>
                @endisset

                {{-- Flash messages --}}
                @if(session('success'))
                    <div class="px-5 sm:px-6 lg:px-10 pt-4">
                        <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition>
                            <svg class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ session('success') }}</span>
                            <button @click="show = false" class="ml-auto text-emerald-500 hover:text-emerald-700">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="px-5 sm:px-6 lg:px-10 pt-4">
                        <div class="flex items-center gap-3 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm" x-data="{ show: true }" x-show="show" x-transition>
                            <svg class="w-5 h-5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                            </svg>
                            <span>{{ session('error') }}</span>
                            <button @click="show = false" class="ml-auto text-red-500 hover:text-red-700">
                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                @endif

                {{-- Page content --}}
                <main class="flex-1 px-5 sm:px-6 lg:px-10 py-6 lg:py-8">
                    <div class="max-w-7xl mx-auto animate-[fade-in_200ms_ease-out]">
                        {{ $slot }}
                    </div>
                </main>
            </div>
        </div>
    </body>
</html>

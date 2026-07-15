<header class="sticky top-0 z-20 flex h-20 items-center border-b border-slate-200/80 bg-white/80 px-5 backdrop-blur-xl sm:px-6 lg:px-10">
    {{-- Mobile hamburger --}}
    <button @click="$store.sidebar.toggleMobile()"
            aria-label="Buka navigasi"
            class="lg:hidden mr-4 p-2.5 rounded-xl text-text-secondary hover:bg-slate-100 hover:text-text-primary transition-colors duration-200">
        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
    </button>

    {{-- Left side: breadcrumb area --}}
    <div class="flex-1">
        @isset($headerTitle)
            <h1 class="text-lg font-semibold text-text-primary">{{ $headerTitle }}</h1>
        @endisset
    </div>

    {{-- Right side: role badge + user dropdown --}}
    <div class="flex items-center gap-3">
        @if(auth()->user()->role === 'tenant' && auth()->user()->tenant)
            <span class="hidden sm:inline-flex text-xs text-text-secondary bg-slate-100 px-2.5 py-1 rounded-lg">
                {{ auth()->user()->tenant->nama }}
            </span>
        @endif

        <span class="hidden sm:inline-flex text-[11px] font-semibold tracking-wide text-primary-700 bg-primary-50 px-2.5 py-1 rounded-lg uppercase">
            {{ str_replace('_', ' ', auth()->user()->role) }}
        </span>

        {{-- User dropdown --}}
        <x-dropdown align="right" width="48">
            <x-slot name="trigger">
                <button class="flex items-center gap-2 rounded-xl px-2.5 py-2 text-sm font-medium text-text-secondary hover:bg-slate-100 hover:text-text-primary transition-colors duration-200">
                    <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center ring-1 ring-primary-200">
                        <span class="text-xs font-semibold text-primary-700">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                    </div>
                    <span class="hidden sm:block">{{ Auth::user()->name }}</span>
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>
            </x-slot>

            <x-slot name="content">
                <x-dropdown-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-dropdown-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-dropdown-link>
                </form>
            </x-slot>
        </x-dropdown>
    </div>
</header>

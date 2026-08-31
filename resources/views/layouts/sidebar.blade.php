@php
    $role = auth()->user()->role;
    $pendingCount = $role === 'admin_gudang' ? \App\Models\StockRequest::where('status', 'pending')->count() : 0;
@endphp

<aside class="fixed inset-y-0 left-0 z-40 flex flex-col border-r border-slate-200 bg-white text-slate-900 shadow-sm transition-all duration-200 ease-out"
       :class="[
            $store.sidebar.mobileOpen ? 'translate-x-0' : '-translate-x-full',
            $store.sidebar.open ? 'lg:w-64' : 'lg:w-20',
            'w-72 lg:translate-x-0'
       ]"
       x-cloak>

    {{-- Logo --}}
    <div class="flex h-20 items-center justify-between border-b border-slate-100 shrink-0 px-6"
         :class="$store.sidebar.open || $store.sidebar.mobileOpen ? 'lg:px-6' : 'lg:px-5'">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 overflow-hidden">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-primary-600 shadow-lg shadow-primary-600/20">
                <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                </svg>
            </div>
            <span class="text-sm font-semibold tracking-tight text-slate-900 whitespace-nowrap transition-opacity duration-200"
                  :class="$store.sidebar.open || $store.sidebar.mobileOpen ? 'opacity-100' : 'opacity-0 w-0'">
                Monitoring Buah
            </span>
        </a>
        <button @click="$store.sidebar.closeMobile()" aria-label="Tutup navigasi" class="rounded-lg p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700 lg:hidden">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" /></svg>
        </button>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-1">
        @if($role === 'admin_gudang')
            <x-sidebar-item :href="route('admin_gudang.dashboard')" :active="request()->routeIs('admin_gudang.dashboard')" icon="home" label="Dashboard" />
            <x-sidebar-item :href="route('admin_gudang.shipments.index')" :active="request()->routeIs('admin_gudang.shipments.*')" icon="truck" label="Pengiriman" />
            <x-sidebar-item :href="route('admin_gudang.fruits.index')" :active="request()->routeIs('admin_gudang.fruits.*')" icon="cube" label="Buah" />
            <x-sidebar-item :href="route('admin_gudang.tenants.index')" :active="request()->routeIs('admin_gudang.tenants.*')" icon="building-storefront" label="Tenant" />
            <x-sidebar-item :href="route('admin_gudang.menus.index')" :active="request()->routeIs('admin_gudang.menus.*')" icon="clipboard-document-list" label="Menu" />
            <x-sidebar-item :href="route('admin_gudang.warehouse-stock.index')" :active="request()->routeIs('admin_gudang.warehouse-stock.*')" icon="archive-box" label="Stok Gudang" />
            <x-sidebar-item :href="route('admin_gudang.stock-requests.index')" :active="request()->routeIs('admin_gudang.stock-requests.*')" icon="inbox-arrow-down" label="Request Stok" :badge="$pendingCount" />
        @elseif($role === 'kurir')
            <x-sidebar-item :href="route('kurir.dashboard')" :active="request()->routeIs('kurir.dashboard')" icon="truck" label="Tugas Pengiriman" />
        @elseif($role === 'tenant')
            <x-sidebar-item :href="route('tenant.dashboard')" :active="request()->routeIs('tenant.dashboard')" icon="home" label="Dashboard" />
            <x-sidebar-item :href="route('tenant.noon.create')" :active="request()->routeIs('tenant.noon.*')" icon="sun" label="Lapor Stok Siang" />
            <x-sidebar-item :href="route('tenant.closing.create')" :active="request()->routeIs('tenant.closing.*')" icon="calculator" label="Closing" />
            <x-sidebar-item :href="route('tenant.request.create')" :active="request()->routeIs('tenant.request.*')" icon="arrow-up-tray" label="Request Stok" />
        @elseif($role === 'owner')
            <x-sidebar-item :href="route('owner.dashboard')" :active="request()->routeIs('owner.dashboard')" icon="chart-bar-square" label="Dashboard" />
        @endif
    </nav>

    {{-- Collapse Toggle --}}
    <div class="hidden border-t border-slate-100 p-3 lg:block">
        <button @click="$store.sidebar.toggle()"
                aria-label="Buka atau tutup navigasi"
                class="flex h-11 w-full items-center justify-center rounded-xl text-slate-400 hover:bg-slate-100 hover:text-slate-700 transition-colors duration-200">
            <svg class="w-5 h-5 transition-transform duration-200" :class="$store.sidebar.open ? '' : 'rotate-180'"
                 xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18.75 19.5l-7.5-7.5 7.5-7.5m-6 15L5.25 12l7.5-7.5" />
            </svg>
        </button>
    </div>
</aside>

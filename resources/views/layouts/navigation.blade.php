<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-lg font-bold text-green-700">
                        Monitoring Buah
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @if(auth()->user()->role === 'admin_gudang')
                        <x-nav-link :href="route('admin_gudang.dashboard')" :active="request()->routeIs('admin_gudang.dashboard')">
                            Dashboard
                        </x-nav-link>
                        <x-nav-link :href="route('admin_gudang.shipments.index')" :active="request()->routeIs('admin_gudang.shipments.*')">
                            Pengiriman
                        </x-nav-link>
                        <x-nav-link :href="route('admin_gudang.fruits.index')" :active="request()->routeIs('admin_gudang.fruits.*')">
                            Buah
                        </x-nav-link>
                        <x-nav-link :href="route('admin_gudang.tenants.index')" :active="request()->routeIs('admin_gudang.tenants.*')">
                            Tenant
                        </x-nav-link>
                        <x-nav-link :href="route('admin_gudang.menus.index')" :active="request()->routeIs('admin_gudang.menus.*')">
                            Menu
                        </x-nav-link>
                        <x-nav-link :href="route('admin_gudang.warehouse-stock.index')" :active="request()->routeIs('admin_gudang.warehouse-stock.*')">
                            Stok Gudang
                        </x-nav-link>
                        <x-nav-link :href="route('admin_gudang.stock-requests.index')" :active="request()->routeIs('admin_gudang.stock-requests.*')">
                            Request Stok
                            @php $pendingCount = \App\Models\StockRequest::where('status', 'pending')->count(); @endphp
                            @if($pendingCount > 0)
                                <span class="ml-1 inline-flex items-center justify-center px-2 py-0.5 text-xs font-bold leading-none text-white bg-red-600 rounded-full">{{ $pendingCount }}</span>
                            @endif
                        </x-nav-link>
                    @elseif(auth()->user()->role === 'kurir')
                        <x-nav-link :href="route('kurir.dashboard')" :active="request()->routeIs('kurir.dashboard')">
                            Tugas Pengiriman
                        </x-nav-link>
                    @elseif(auth()->user()->role === 'tenant')
                        <x-nav-link :href="route('tenant.dashboard')" :active="request()->routeIs('tenant.dashboard')">
                            Dashboard
                        </x-nav-link>
                        <x-nav-link :href="route('tenant.noon.create')" :active="request()->routeIs('tenant.noon.*')">
                            Lapor Stok Siang
                        </x-nav-link>
                        <x-nav-link :href="route('tenant.closing.create')" :active="request()->routeIs('tenant.closing.*')">
                            Closing
                        </x-nav-link>
                        <x-nav-link :href="route('tenant.request.create')" :active="request()->routeIs('tenant.request.*')">
                            Request Stok
                        </x-nav-link>
                    @elseif(auth()->user()->role === 'owner')
                        <x-nav-link :href="route('owner.dashboard')" :active="request()->routeIs('owner.dashboard')">
                            Dashboard
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @if(auth()->user()->role === 'tenant' && auth()->user()->tenant)
                    <span class="text-sm text-gray-500 mr-4">{{ auth()->user()->tenant->nama }}</span>
                @endif
                <span class="text-xs text-gray-400 mr-4 uppercase bg-gray-100 px-2 py-1 rounded">{{ str_replace('_', ' ', auth()->user()->role) }}</span>
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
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

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @if(auth()->user()->role === 'admin_gudang')
                <x-responsive-nav-link :href="route('admin_gudang.dashboard')">Dashboard</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin_gudang.shipments.index')">Pengiriman</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin_gudang.fruits.index')">Buah</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin_gudang.tenants.index')">Tenant</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin_gudang.menus.index')">Menu</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin_gudang.warehouse-stock.index')">Stok Gudang</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin_gudang.stock-requests.index')">Request Stok</x-responsive-nav-link>
            @elseif(auth()->user()->role === 'kurir')
                <x-responsive-nav-link :href="route('kurir.dashboard')">Tugas Pengiriman</x-responsive-nav-link>
            @elseif(auth()->user()->role === 'tenant')
                <x-responsive-nav-link :href="route('tenant.dashboard')">Dashboard</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('tenant.noon.create')">Lapor Stok Siang</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('tenant.closing.create')">Closing</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('tenant.request.create')">Request Stok</x-responsive-nav-link>
            @elseif(auth()->user()->role === 'owner')
                <x-responsive-nav-link :href="route('owner.dashboard')">Dashboard</x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">Profile</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

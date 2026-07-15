<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Dashboard">
            <form method="GET" class="flex items-center gap-3">
                <label class="text-sm text-slate-500">Tanggal:</label>
                <input type="date" name="tanggal" value="{{ $tanggal }}"
                    class="rounded-xl border-slate-200 shadow-sm text-sm focus:border-primary-500 focus:ring-primary-500"
                    onchange="this.form.submit()">
            </form>
        </x-page-header>
    </x-slot>

    <div class="space-y-6">
        {{-- KPI Summary Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card
                title="Total Pendapatan"
                :value="'Rp ' . number_format($totalPendapatan, 0, ',', '.')"
                :subtitle="$tanggal"
                color="green"
            >
                <x-slot name="icon">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </x-slot>
            </x-stat-card>

            <x-stat-card
                title="Total Cup Terjual"
                :value="number_format($totalCups)"
                subtitle="Hari ini"
                color="blue"
            >
                <x-slot name="icon">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </x-slot>
            </x-stat-card>

            <x-stat-card
                title="Pengiriman Hari Ini"
                :value="$shipmentsToday"
                subtitle="Shipments"
                color="purple"
            >
                <x-slot name="icon">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                </x-slot>
            </x-stat-card>

            <x-stat-card
                title="Validasi Perlu Cek"
                :value="$perluCekCount"
                subtitle="Perlu ditindaklanjuti"
                color="red"
            >
                <x-slot name="icon">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </x-slot>
            </x-stat-card>
        </div>

        {{-- Warehouse Stock Grid --}}
        <x-card>
            <h3 class="text-base font-semibold text-slate-900 mb-4">Stok Gudang Saat Ini</h3>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                @foreach($warehouseStocks as $stock)
                    <div class="p-4 rounded-xl border {{ $stock->jumlah_kg < 10 ? 'bg-red-50 border-red-200' : 'bg-slate-50 border-slate-200' }} text-center transition-colors">
                        <span class="block text-xs font-medium text-slate-500 uppercase tracking-wide">{{ $stock->fruit?->nama ?? 'Buah tidak tersedia' }}</span>
                        <span class="block text-xl font-bold mt-1 {{ $stock->jumlah_kg < 10 ? 'text-red-600' : 'text-slate-900' }}">{{ number_format($stock->jumlah_kg, 1) }}</span>
                        <span class="block text-xs text-slate-400 mt-0.5">kg</span>
                    </div>
                @endforeach
            </div>
        </x-card>

        {{-- Sales per Tenant --}}
        <x-card>
            <h3 class="text-base font-semibold text-slate-900 mb-4">Penjualan & Pendapatan per Tenant <span class="text-slate-400 font-normal">({{ $tanggal }})</span></h3>
            @if($salesPerTenant->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-100">
                                <th class="text-left pb-3 font-medium text-slate-500 text-xs uppercase tracking-wider">Tenant</th>
                                <th class="text-left pb-3 font-medium text-slate-500 text-xs uppercase tracking-wider">Total Cups</th>
                                <th class="text-right pb-3 font-medium text-slate-500 text-xs uppercase tracking-wider">Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($salesPerTenant as $sale)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="py-3 font-medium text-slate-900">{{ $sale->tenant?->nama ?? 'Tenant tidak tersedia' }}</td>
                                    <td class="py-3 text-slate-600">{{ $sale->details->sum('jumlah_cup') }} cup</td>
                                    <td class="py-3 text-right font-semibold text-slate-900">Rp {{ number_format($sale->total_pendapatan, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-t border-slate-200 bg-slate-50/50">
                                <td class="py-3 font-bold text-slate-900">TOTAL</td>
                                <td></td>
                                <td class="py-3 text-right font-bold text-slate-900">Rp {{ number_format($salesPerTenant->sum('total_pendapatan'), 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @else
                <x-empty-state
                    title="Belum ada data penjualan"
                    description="Belum ada data penjualan untuk tanggal ini."
                />
            @endif
        </x-card>

        {{-- Top Menu (Bar Chart) --}}
        <x-card>
            <h3 class="text-base font-semibold text-slate-900 mb-4">Menu Jus Terlaris <span class="text-slate-400 font-normal">(30 Hari Terakhir)</span></h3>
            @if($topMenus->isNotEmpty())
                <div class="space-y-3">
                    @foreach($topMenus as $idx => $menu)
                        <div class="flex items-center gap-3">
                            <span class="w-6 text-center text-sm font-bold text-slate-300">{{ $idx + 1 }}</span>
                            <div class="flex-1 bg-slate-100 rounded-xl h-10 relative overflow-hidden">
                                <div class="absolute inset-y-0 left-0 bg-primary-100 rounded-xl transition-all duration-500" style="width: {{ $topMenus->max('total_cups') > 0 ? ($menu->total_cups / $topMenus->max('total_cups') * 100) : 0 }}%"></div>
                                <span class="absolute inset-y-0 left-4 flex items-center text-sm font-medium text-slate-700">{{ $menu->menu?->nama_jus ?? 'Menu tidak tersedia' }}</span>
                                <span class="absolute inset-y-0 right-4 flex items-center text-sm text-slate-600 font-bold">{{ $menu->total_cups }} cup</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state title="Belum ada data" description="Belum ada data penjualan menu." />
            @endif
        </x-card>

        {{-- Weighing Discrepancy Table --}}
        <x-card>
            <h3 class="text-base font-semibold text-slate-900 mb-4">Rata-rata Selisih Timbang per Tenant <span class="text-slate-400 font-normal">(Indikator Kedisiplinan)</span></h3>
            @if($avgSelisihPerTenant->isNotEmpty())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-100">
                                <th class="text-left pb-3 font-medium text-slate-500 text-xs uppercase tracking-wider">Tenant</th>
                                <th class="text-left pb-3 font-medium text-slate-500 text-xs uppercase tracking-wider">Rata-rata Selisih</th>
                                <th class="text-left pb-3 font-medium text-slate-500 text-xs uppercase tracking-wider">Jumlah Perlu Cek</th>
                                <th class="text-left pb-3 font-medium text-slate-500 text-xs uppercase tracking-wider">Indikator</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($avgSelisihPerTenant as $data)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="py-3 font-medium text-slate-900">{{ $data['tenant'] }}</td>
                                    <td class="py-3 text-slate-600">{{ number_format($data['avg_selisih'], 2) }} kg</td>
                                    <td class="py-3 text-slate-600">{{ $data['perlu_cek_count'] }}</td>
                                    <td class="py-3">
                                        @if($data['perlu_cek_count'] > 5)
                                            <x-badge color="danger">Perlu Perhatian</x-badge>
                                        @elseif($data['perlu_cek_count'] > 2)
                                            <x-badge color="warning">Cukup</x-badge>
                                        @else
                                            <x-badge color="success">Baik</x-badge>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <x-empty-state title="Belum ada data validasi" description="Belum ada data validasi timbangan." />
            @endif
        </x-card>
    </div>
</x-app-layout>

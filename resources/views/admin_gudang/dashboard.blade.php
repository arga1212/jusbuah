<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Dashboard" />
    </x-slot>

    <div class="space-y-8">
        @if(session('success'))
            <x-alert type="success">{{ session('success') }}</x-alert>
        @endif

        {{-- Quick Actions --}}
        <section>
            <div class="mb-3 flex items-center justify-between">
                <p class="section-kicker">Aksi cepat</p>
                <span class="text-xs text-text-secondary">Mulai dari kebutuhan operasional hari ini</span>
            </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <x-action-card
                title="Buat Pengiriman Baru"
                description="Kirim stok buah ke tenant"
                href="{{ route('admin_gudang.shipments.create') }}"
                color="blue"
            >
                <x-slot name="icon">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                </x-slot>
            </x-action-card>

            <x-action-card
                title="Request Stok Pending"
                :description="$pendingRequests . ' permintaan menunggu'"
                href="{{ route('admin_gudang.stock-requests.index') }}"
                color="orange"
            >
                <x-slot name="icon">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </x-slot>
            </x-action-card>

            <x-action-card
                title="Pengiriman Terakhir"
                :description="$recentShipments->count() . ' pengiriman'"
                href="{{ route('admin_gudang.shipments.index') }}"
                color="slate"
            >
                <x-slot name="icon">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </x-slot>
            </x-action-card>
        </div>
        </section>

        {{-- Warehouse Stock --}}
        <x-card class="p-5 sm:p-6">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <p class="section-kicker mb-1">Inventori</p>
                    <h3 class="text-lg font-semibold text-slate-900">Stok Gudang Saat Ini</h3>
                </div>
                <a href="{{ route('admin_gudang.warehouse-stock.index') }}" class="inline-flex items-center rounded-lg px-2.5 py-2 text-sm text-primary-700 hover:bg-primary-50 font-semibold">Kelola stok <span class="ml-1">→</span></a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                @foreach($stocks as $stock)
                    <div class="p-4 rounded-2xl border {{ $stock->jumlah_kg < 10 ? 'bg-red-50 border-red-200' : 'bg-slate-50/80 border-slate-200' }} text-center transition-all hover:-translate-y-0.5 hover:shadow-sm">
                        <span class="block text-xs font-medium text-slate-500 uppercase tracking-wide">{{ $stock->fruit?->nama ?? 'Buah tidak tersedia' }}</span>
                        <span class="numeric block text-2xl font-bold mt-1 {{ $stock->jumlah_kg < 10 ? 'text-red-600' : 'text-slate-900' }}">{{ number_format($stock->jumlah_kg, 1) }}</span>
                        <span class="block text-xs text-slate-400 mt-0.5">{{ $stock->fruit?->satuan ?? 'kg' }}</span>
                    </div>
                @endforeach
            </div>
        </x-card>

        {{-- Recent Shipments --}}
        @if($recentShipments->isNotEmpty())
            <x-card>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-semibold text-slate-900">Pengiriman Terbaru</h3>
                    <a href="{{ route('admin_gudang.shipments.index') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">Lihat semua →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-slate-100">
                                <th class="text-left pb-3 font-medium text-slate-500 text-xs uppercase tracking-wider">ID</th>
                                <th class="text-left pb-3 font-medium text-slate-500 text-xs uppercase tracking-wider">Tenant</th>
                                <th class="text-left pb-3 font-medium text-slate-500 text-xs uppercase tracking-wider">Tanggal</th>
                                <th class="text-left pb-3 font-medium text-slate-500 text-xs uppercase tracking-wider">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @foreach($recentShipments as $s)
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="py-3 text-slate-500">#{{ $s->id }}</td>
                                    <td class="py-3 font-medium text-slate-900">{{ $s->tenant?->nama ?? 'Tenant tidak tersedia' }}</td>
                                    <td class="py-3 text-slate-600">{{ $s->tanggal }}</td>
                                    <td class="py-3">
                                        @if($s->status === 'approved')
                                            <x-badge color="success">Approved</x-badge>
                                        @elseif($s->status === 'rejected')
                                            <x-badge color="danger">Rejected</x-badge>
                                        @else
                                            <x-badge color="warning">Pending</x-badge>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-card>
        @endif
    </div>
</x-app-layout>

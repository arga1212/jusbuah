<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Tugas Pengiriman" subtitle="Kelola pengiriman dan upload bukti foto">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-primary-600">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0H21M3.375 14.25V3.375c0-.621.504-1.125 1.125-1.125h9.75c.621 0 1.125.504 1.125 1.125v7.875m-12 3.75h12m0 0v-3.75m0 3.75h3.375a1.125 1.125 0 0 0 1.125-1.125V11.25a3.001 3.001 0 0 0-2.25-2.906" />
            </svg>
        </x-page-header>
    </x-slot>

    <div class="max-w-7xl mx-auto space-y-6">
        @if(session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif

        {{-- Summary Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <x-stat-card
                label="Total Pengiriman"
                :value="$shipments->count()"
                color="primary"
            >
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0H21" />
                </svg>
            </x-stat-card>
            <x-stat-card
                label="Butuh Upload"
                :value="$shipments->where('foto_bukti', null)->count()"
                color="warning"
            >
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                </svg>
            </x-stat-card>
            <x-stat-card
                label="Selesai"
                :value="$shipments->where('foto_bukti', '!=', null)->count()"
                color="success"
            >
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </x-stat-card>
        </div>

        {{-- Shipment Cards --}}
        <x-card>
            <h3 class="text-base font-semibold text-text-primary mb-4">Daftar Pengiriman</h3>

            @forelse($shipments as $shipment)
                <div class="p-4 rounded-xl border transition-all duration-200 mb-3 last:mb-0
                    {{ !$shipment->foto_bukti ? 'border-amber-200 bg-amber-50/50 hover:border-amber-300' : 'border-border bg-white hover:border-gray-300' }}">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-sm font-semibold text-text-primary">Pengiriman #{{ $shipment->id }}</span>
                                <span class="text-text-secondary">—</span>
                                <span class="text-sm text-text-secondary">{{ $shipment->tenant?->nama ?? 'Tenant tidak tersedia' }}</span>
                            </div>
                            <div class="flex items-center gap-3 text-xs text-text-secondary mb-2">
                                <span class="inline-flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3.5 h-3.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                    </svg>
                                    {{ $shipment->tanggal }}
                                </span>
                                <span class="capitalize">{{ $shipment->jenis }}</span>
                            </div>
                            @if($shipment->details->isNotEmpty())
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($shipment->details as $d)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md bg-gray-100 text-xs text-text-secondary font-medium">
                                            {{ $d->fruit?->nama ?? 'Buah tidak tersedia' }}: {{ $d->jumlah_kg }} kg
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="flex items-center gap-3 sm:flex-col sm:items-end">
                            <x-badge :color="$shipment->status === 'approved' ? 'success' : ($shipment->status === 'rejected' ? 'danger' : 'warning')">
                                {{ ucfirst($shipment->status) }}
                            </x-badge>

                            @if(!$shipment->foto_bukti)
                                <a href="{{ route('kurir.shipments.upload', $shipment->id) }}"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary-600 text-white text-xs font-medium rounded-lg hover:bg-primary-700 transition-colors duration-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-3.5 h-3.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                                    </svg>
                                    Upload Bukti
                                </a>
                            @else
                                <span class="inline-flex items-center gap-1 text-xs text-emerald-600 font-medium">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                    </svg>
                                    Bukti diunggah
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <x-empty-state
                    title="Tidak ada tugas pengiriman"
                    description="Belum ada pengiriman yang ditugaskan untuk Anda saat ini."
                    icon="truck"
                />
            @endforelse
        </x-card>
    </div>
</x-app-layout>

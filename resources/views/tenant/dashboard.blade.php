<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Dashboard Tenant">
            <span class="text-sm text-text-secondary">{{ auth()->user()->tenant?->nama }}</span>
        </x-page-header>
    </x-slot>

    <div class="space-y-8">
        {{-- Flash Message --}}
        @if(session('success'))
            <x-alert type="success" :message="session('success')" />
        @endif
        @if(session('error'))
            <x-alert type="error" :message="session('error')" />
        @endif

        {{-- Quick Actions --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <x-action-card
                href="{{ route('tenant.noon.create') }}"
                title="Lapor Stok Siang"
                description="Laporkan kondisi stok siang hari"
                color="blue"
            >
                <x-slot name="icon">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
                </x-slot>
            </x-action-card>

            <x-action-card
                href="{{ route('tenant.closing.create') }}"
                title="Input Closing"
                description="Input penjualan & validasi timbang"
                color="green"
            >
                <x-slot name="icon">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </x-slot>
            </x-action-card>

            <x-action-card
                href="{{ route('tenant.request.create') }}"
                title="Request Stok Besok"
                description="Ajukan permintaan stok buah"
                color="orange"
            >
                <x-slot name="icon">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </x-slot>
            </x-action-card>
        </div>

        {{-- Pending Shipments --}}
        @if($pendingShipments->isNotEmpty())
        <x-card>
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-base font-semibold text-text-primary">Pengiriman Pending</h3>
                <x-badge color="warning">{{ $pendingShipments->count() }} menunggu</x-badge>
            </div>

            <div class="space-y-4">
                @foreach($pendingShipments as $shipment)
                <div class="border border-border rounded-xl p-4 hover:border-primary-200 transition-colors duration-200">
                    <div class="flex items-start justify-between">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-semibold text-text-primary">Pengiriman #{{ $shipment->id }}</span>
                                <x-badge color="{{ $shipment->jenis === 'awal' ? 'info' : 'warning' }}">{{ ucfirst($shipment->jenis) }}</x-badge>
                            </div>
                            <p class="text-xs text-text-secondary">{{ $shipment->tanggal }} &middot; Kurir: {{ $shipment->kurir?->name ?? '-' }}</p>
                            <div class="flex flex-wrap gap-1.5 mt-2">
                                @foreach($shipment->details as $d)
                                    <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium bg-slate-100 text-slate-700 rounded-md">
                                        {{ $d->fruit?->nama ?? 'Buah tidak tersedia' }}: {{ $d->jumlah_kg }}kg
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex items-center gap-2 ml-4 shrink-0" x-data="{ showReject: false }">
                            @if(!$shipment->foto_bukti)
                                <span class="text-xs text-amber-700 font-medium">Menunggu bukti timbang kurir</span>
                            @else
                            <form method="POST" action="{{ route('tenant.shipments.approve', $shipment) }}">
                                @csrf
                                <x-button type="submit" variant="primary" size="sm">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    Terima
                                </x-button>
                            </form>

                            <x-button @click="showReject = !showReject" variant="danger" size="sm">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                Tolak
                            </x-button>

                            <form method="POST" action="{{ route('tenant.shipments.reject', $shipment) }}"
                                  x-show="showReject" x-cloak x-transition
                                  class="absolute right-0 top-full mt-2 w-72 bg-white border border-border rounded-xl shadow-lg p-4 z-10">
                                @csrf
                                <label class="block text-sm font-medium text-text-primary mb-1">Alasan Penolakan</label>
                                <textarea name="alasan_reject" rows="2" required
                                    class="w-full rounded-lg border-border text-sm focus:ring-primary-500 focus:border-primary-500"></textarea>
                                <div class="flex justify-end mt-2">
                                    <x-button type="submit" variant="danger" size="sm">Konfirmasi Tolak</x-button>
                                </div>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </x-card>
        @endif

        {{-- Current Stock --}}
        <x-card>
            <h3 class="text-base font-semibold text-text-primary mb-6">Stok Buah Anda</h3>
            @if($stocks->isNotEmpty())
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($stocks as $stock)
                <div class="flex flex-col items-center p-4 bg-surface rounded-xl border border-border">
                    <div class="w-10 h-10 rounded-full bg-green-50 flex items-center justify-center mb-2">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z"/></svg>
                    </div>
                    <span class="text-xs text-text-secondary uppercase tracking-wide">{{ $stock->fruit?->nama ?? 'Buah tidak tersedia' }}</span>
                    <span class="text-xl font-bold text-text-primary mt-1">{{ number_format($stock->jumlah_kg, 1) }}</span>
                    <span class="text-xs text-text-secondary">{{ $stock->fruit?->satuan ?? 'kg' }}</span>
                </div>
                @endforeach
            </div>
            @else
            <x-empty-state
                title="Belum ada stok"
                description="Stok akan muncul setelah pengiriman pertama diterima."
            />
            @endif
        </x-card>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Upload Bukti Pengiriman #{{ $shipment->id }}">
            <a href="{{ route('kurir.dashboard') }}" class="inline-flex items-center gap-1.5 text-sm text-text-secondary hover:text-text-primary transition">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" /></svg>
                Kembali
            </a>
        </x-page-header>
    </x-slot>

    <div class="max-w-xl space-y-6">
        @if(session('success'))
            <x-alert type="success">{{ session('success') }}</x-alert>
        @endif

        <x-card>
            <div class="mb-6">
                <h3 class="text-sm font-semibold text-text-primary mb-2">Detail Pengiriman</h3>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div>
                        <span class="text-xs text-text-secondary">Tenant</span>
                        <p class="font-medium text-text-primary">{{ $shipment->tenant?->nama ?? 'Tenant tidak tersedia' }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-text-secondary">Tanggal</span>
                        <p class="font-medium text-text-primary">{{ $shipment->tanggal }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-text-secondary">Jenis</span>
                        <p class="font-medium text-text-primary capitalize">{{ $shipment->jenis }}</p>
                    </div>
                    <div>
                        <span class="text-xs text-text-secondary">Status</span>
                        <p><x-badge :color="$shipment->status === 'approved' ? 'success' : ($shipment->status === 'rejected' ? 'danger' : 'warning')">{{ ucfirst($shipment->status) }}</x-badge></p>
                    </div>
                </div>
            </div>

            <form action="{{ route('kurir.shipments.storePhoto', $shipment->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-text-secondary mb-2">Foto Bukti Timbangan</label>
                    <div class="relative border-2 border-dashed border-border rounded-xl p-8 text-center hover:border-primary-600 transition duration-200 cursor-pointer" x-data="{ fileName: '' }">
                        <input type="file" name="foto_bukti" accept="image/*" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" x-on:change="fileName = $event.target.files[0]?.name || ''">
                        <div x-show="!fileName">
                            <svg class="w-10 h-10 mx-auto text-text-secondary mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" /></svg>
                            <p class="text-sm text-text-secondary">Klik atau seret foto ke sini</p>
                            <p class="text-xs text-text-secondary mt-1">PNG, JPG, JPEG max 5MB</p>
                        </div>
                        <div x-show="fileName" x-cloak>
                            <svg class="w-10 h-10 mx-auto text-green-500 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            <p class="text-sm text-text-primary font-medium" x-text="fileName"></p>
                        </div>
                    </div>
                </div>
                <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-700 transition duration-200 w-full justify-center">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" /></svg>
                    Upload Foto
                </button>
            </form>
        </x-card>
    </div>
</x-app-layout>

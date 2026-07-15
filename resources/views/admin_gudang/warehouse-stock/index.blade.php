<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Stok Gudang" />
    </x-slot>

    <div class="space-y-8">
        @if(session('success'))
            <x-alert type="success">{{ session('success') }}</x-alert>
        @endif

        {{-- Correction Form --}}
        <x-card class="overflow-hidden">
            <div class="border-b border-slate-100 bg-gradient-to-r from-primary-50 to-white px-5 py-5 sm:px-6">
                <p class="section-kicker mb-1">Pembaruan persediaan</p>
                <h3 class="text-lg font-semibold text-text-primary">Restock atau koreksi stok</h3>
                <p class="mt-1 text-sm text-text-secondary">Tambah stok untuk pembelian baru; gunakan koreksi hanya setelah penghitungan fisik.</p>
            </div>
            <form action="{{ route('admin_gudang.warehouse-stock.update') }}" method="POST" class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_11rem_11rem_auto] lg:items-end sm:p-6">
                @csrf
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Pilih Buah</label>
                    <select name="fruit_id" required class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600">
                        <option value="">— Pilih Buah —</option>
                        @foreach($fruits as $fruit)
                            <option value="{{ $fruit->id }}">{{ $fruit->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Jenis Transaksi</label>
                    <select name="mode" class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600">
                        <option value="tambah">Tambah stok</option>
                        <option value="set">Set stok (koreksi)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Jumlah (kg)</label>
                    <input type="number" name="jumlah_kg" min="0" step="0.1" required class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600" placeholder="0.0">
                </div>
                <button type="submit" class="inline-flex min-h-11 items-center justify-center gap-2 px-4 py-2.5 bg-primary-600 text-white text-sm font-semibold rounded-xl hover:bg-primary-700 transition duration-200 shadow-lg shadow-primary-600/20 active:scale-[0.98]">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" /></svg>
                    Update Stok
                </button>
            </form>
        </x-card>

        {{-- Stock Grid --}}
        <x-card class="p-5 sm:p-6">
            <div class="mb-5 flex items-end justify-between">
                <div>
                    <p class="section-kicker mb-1">Ringkasan</p>
                    <h3 class="text-lg font-semibold text-text-primary">Stok saat ini</h3>
                </div>
                <span class="text-xs text-text-secondary">{{ $stocks->count() }} jenis buah</span>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                @foreach($stocks as $stock)
                    <div class="p-4 rounded-2xl border {{ $stock->jumlah_kg < 10 ? 'border-red-200 bg-red-50/50' : 'border-border bg-slate-50/70' }} transition duration-200 hover:-translate-y-0.5 hover:shadow-card-hover text-center">
                        <span class="block text-xs text-text-secondary uppercase tracking-wide mb-1">{{ $stock->fruit?->nama ?? 'Buah tidak tersedia' }}</span>
                        <span class="numeric block text-2xl font-bold {{ $stock->jumlah_kg < 10 ? 'text-red-600' : 'text-text-primary' }}">{{ number_format($stock->jumlah_kg, 1) }}</span>
                        <span class="block text-xs text-text-secondary mt-0.5">{{ $stock->fruit?->satuan ?? 'kg' }}</span>
                        @if($stock->jumlah_kg < 10)
                            <span class="inline-flex items-center mt-2 px-2 py-0.5 text-[10px] font-semibold text-red-600 bg-red-100 rounded-full">Stok Rendah</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </x-card>
    </div>
</x-app-layout>

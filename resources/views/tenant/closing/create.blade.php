<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Closing Penjualan" />
    </x-slot>

    <div class="max-w-5xl space-y-6">
        @if(session('success'))
            <x-alert type="success">{{ session('success') }}</x-alert>
        @endif
        @if($errors->any())
            <x-alert type="error">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                </ul>
            </x-alert>
        @endif

        <form action="{{ route('tenant.closing.store') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Sales per menu --}}
            <x-card>
                <p class="section-kicker mb-1">Langkah 1 · Penjualan</p>
                <h3 class="text-lg font-semibold text-text-primary mb-1">Input penjualan per menu</h3>
                <p class="text-sm text-text-secondary mb-5">Masukkan jumlah cup yang terjual hari ini. Estimasi pemakaian buah akan dihitung otomatis dari resep.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($menus as $menu)
                        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-slate-50/70 p-3 transition-colors focus-within:border-primary-300 focus-within:bg-primary-50/50">
                            <div class="flex-1 min-w-0 mr-3">
                                <p class="text-sm font-medium text-text-primary truncate">{{ $menu->nama_jus }}</p>
                                <p class="text-xs text-text-secondary">Rp {{ number_format($menu->harga, 0, ',', '.') }}/cup</p>
                                <p class="text-xs text-text-secondary truncate">
                                    @foreach($menu->recipes as $r){{ $r->fruit?->nama ?? 'Buah tidak tersedia' }} {{ $r->gram_per_cup }}g @if(!$loop->last)+ @endif @endforeach
                                </p>
                            </div>
                            <input type="number" name="menus[{{ $menu->id }}]" min="0" value="0" class="w-20 rounded-lg border-border text-sm text-center focus:ring-primary-600 focus:border-primary-600">
                        </div>
                    @endforeach
                </div>
            </x-card>

            {{-- Weighing section --}}
            <x-card>
                <p class="section-kicker mb-1">Langkah 2 · Verifikasi</p>
                <h3 class="text-lg font-semibold text-text-primary mb-1">Timbangan sisa buah aktual</h3>
                <p class="text-sm text-text-secondary mb-5">Masukkan berat sisa saat ini dalam kilogram. Sistem akan membandingkannya dengan pemakaian berdasarkan penjualan.</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($fruits as $fruit)
                        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/70 p-3 transition-colors focus-within:border-primary-300 focus-within:bg-primary-50/50">
                            <div class="flex-1">
                                <label class="text-sm font-medium text-text-primary">{{ $fruit->nama }}</label>
                                @if(isset($stocks[$fruit->id]))
                                    <p class="text-xs text-text-secondary">Stok awal: {{ $stocks[$fruit->id]->jumlah_kg }} kg</p>
                                @endif
                            </div>
                            <input type="number" name="aktual_stocks[{{ $fruit->id }}]" min="0" step="0.1" value="{{ old('aktual_stocks.' . $fruit->id, $stocks[$fruit->id]->jumlah_kg ?? 0) }}" class="w-24 rounded-lg border-border text-sm text-center focus:ring-primary-600 focus:border-primary-600" placeholder="0.0">
                            <span class="text-xs text-text-secondary">kg</span>
                        </div>
                    @endforeach
                </div>
            </x-card>

            {{-- Submit --}}
            <div class="sticky bottom-0 z-10 border-t border-slate-200/80 bg-surface/95 px-4 pb-3 pt-4 backdrop-blur sm:px-0">
                <button type="submit" class="inline-flex min-h-11 items-center gap-2 px-6 py-3 bg-primary-600 text-white text-sm font-semibold rounded-xl hover:bg-primary-700 transition duration-200 shadow-lg shadow-primary-600/20">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    Simpan Closing
                </button>
            </div>
        </form>
    </div>
</x-app-layout>

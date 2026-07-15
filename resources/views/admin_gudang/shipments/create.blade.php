<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Buat Pengiriman Baru">
            <a href="{{ route('admin_gudang.shipments.index') }}" class="inline-flex items-center gap-1.5 text-sm text-text-secondary hover:text-text-primary transition">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" /></svg>
                Kembali
            </a>
        </x-page-header>
    </x-slot>

    <div class="max-w-4xl">
        @if($errors->any())
            <x-alert type="error" class="mb-6">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-alert>
        @endif

        <form action="{{ route('admin_gudang.shipments.store') }}" method="POST" class="space-y-6">
            @csrf

            <x-card>
                <div class="mb-5 flex items-start gap-3"><div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-primary-700"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9.75 12 3l9 6.75v9A2.25 2.25 0 0 1 18.75 21h-13.5A2.25 2.25 0 0 1 3 18.75v-9Z" /></svg></div><div><p class="section-kicker mb-1">Langkah 1</p><h3 class="text-lg font-semibold text-text-primary">Informasi pengiriman</h3><p class="mt-1 text-sm text-text-secondary">Pilih tujuan, kurir, dan waktu kebutuhan stok.</p></div></div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Pilih Tenant</label>
                        <select name="tenant_id" required class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600">
                            <option value="">— Pilih Tenant —</option>
                            @foreach($tenants as $tenant)
                                <option value="{{ $tenant->id }}">{{ $tenant->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Pilih Kurir</label>
                        <select name="kurir_id" required class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600">
                            <option value="">— Pilih Kurir —</option>
                            @foreach($kurirs as $kurir)
                                <option value="{{ $kurir->id }}">{{ $kurir->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Jenis Pengiriman</label>
                        <select name="jenis" required class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600">
                            <option value="awal">Awal (Pagi)</option>
                            <option value="tambahan">Tambahan (Siang)</option>
                        </select>
                    </div>
                </div>
            </x-card>

            <x-card>
                <div class="mb-5"><p class="section-kicker mb-1">Langkah 2</p><h3 class="text-lg font-semibold text-text-primary">Rincian buah</h3><p class="mt-1 text-sm text-text-secondary">Isi hanya buah yang akan dikirim. Angka di bawah dalam kilogram.</p></div>
                <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                    @foreach($fruits as $fruit)
                        <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/70 p-3 transition-colors focus-within:border-primary-300 focus-within:bg-primary-50/50">
                            <label class="flex-1 text-sm font-medium text-text-primary">{{ $fruit->nama }}</label>
                            <input type="number" name="fruits[{{ $fruit->id }}]" min="0" step="0.1" value="0" class="w-24 rounded-lg border-border text-sm text-center focus:ring-primary-600 focus:border-primary-600">
                            <span class="text-xs text-text-secondary">kg</span>
                        </div>
                    @endforeach
                </div>
            </x-card>

            <div class="sticky bottom-0 z-10 border-t border-slate-200/80 bg-surface/95 px-4 pb-3 pt-4 backdrop-blur sm:px-0">
                <button type="submit" class="inline-flex min-h-11 items-center gap-2 px-6 py-3 bg-primary-600 text-white text-sm font-semibold rounded-xl hover:bg-primary-700 transition duration-200 shadow-lg shadow-primary-600/20 active:scale-[0.98]">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" /></svg>
                    Simpan Pengiriman
                </button>
            </div>
        </form>
    </div>
</x-app-layout>

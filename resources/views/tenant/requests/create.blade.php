<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Request Stok Besok" />
    </x-slot>

    <div class="max-w-4xl space-y-6">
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

        <x-card>
            <form action="{{ route('tenant.request.store') }}" method="POST" class="space-y-6">
                @csrf
                <div><p class="section-kicker mb-1">Persiapan esok hari</p><h3 class="text-lg font-semibold text-text-primary">Ajukan kebutuhan stok</h3><p class="mt-1 text-sm text-text-secondary">Masukkan jumlah buah yang dibutuhkan agar gudang dapat menyiapkan pengiriman berikutnya.</p></div>
                <div>
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Untuk Tanggal</label>
                    <input type="date" name="untuk_tanggal" value="{{ old('untuk_tanggal', now()->addDay()->toDateString()) }}" class="w-full md:w-56 rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600" required>
                </div>

                <div>
                    <label class="block text-xs font-medium text-text-secondary mb-3">Jumlah per Buah (kg)</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($fruits as $fruit)
                            <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50/70 p-3 transition-colors focus-within:border-primary-300 focus-within:bg-primary-50/50">
                                <label class="flex-1 text-sm font-medium text-text-primary">{{ $fruit->nama }}</label>
                                <input type="number" step="0.1" name="fruits[{{ $fruit->id }}]" min="0" value="0" class="w-24 rounded-lg border-border text-sm text-center focus:ring-primary-600 focus:border-primary-600">
                                <span class="text-xs text-text-secondary">kg</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <button type="submit" class="inline-flex min-h-11 items-center gap-2 px-5 py-2.5 bg-primary-600 text-white text-sm font-semibold rounded-xl hover:bg-primary-700 transition duration-200 shadow-lg shadow-primary-600/20">
                        <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" /></svg>
                        Kirim Request
                    </button>
                </div>
            </form>
        </x-card>
    </div>
</x-app-layout>

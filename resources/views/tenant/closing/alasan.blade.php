<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Validasi Timbang — Isi Alasan Selisih" />
    </x-slot>

    <div class="max-w-3xl space-y-6">
        @if(session('success'))
            <x-alert type="success">{{ session('success') }}</x-alert>
        @endif

        {{-- Warning banner --}}
        <x-card class="border-l-4 border-l-amber-400 bg-amber-50/50">
            <div class="flex items-start gap-3">
                <div class="p-2 rounded-lg bg-amber-100">
                    <svg class="w-5 h-5 text-amber-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-amber-800">Terdapat selisih timbang melebihi batas toleransi (5 kg)</p>
                    <p class="text-xs text-amber-700 mt-0.5">Silakan isi alasan untuk setiap buah yang ditandai di bawah ini.</p>
                </div>
            </div>
        </x-card>

        {{-- Alasan form --}}
        <form action="{{ route('tenant.closing.alasan.store', $closing->id) }}" method="POST" class="space-y-4">
            @csrf
            @foreach($validations as $v)
                <x-card class="border-l-4 border-l-red-400">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h4 class="text-sm font-semibold text-text-primary">{{ $v->fruit?->nama ?? 'Buah tidak tersedia' }}</h4>
                            <p class="text-xs text-text-secondary mt-0.5">Estimasi pemakaian: {{ number_format($v->estimasi_kg, 2) }} kg &middot; Sisa aktual: {{ number_format($v->aktual_kg, 2) }} kg</p>
                        </div>
                        <x-badge color="danger">Selisih: {{ number_format($v->selisih_kg, 2) }} kg</x-badge>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Kategori Alasan</label>
                            <select name="alasan[{{ $v->id }}][alasan_selisih]" required class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600">
                                <option value="">— Pilih Alasan —</option>
                                <option value="buah_busuk">Buah Busuk</option>
                                <option value="salah_input_closing">Salah Input Closing</option>
                                <option value="extra_topping">Extra Topping</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-text-secondary mb-1.5">Catatan (opsional)</label>
                            <input type="text" name="alasan[{{ $v->id }}][catatan_alasan]" class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600" placeholder="Catatan tambahan...">
                        </div>
                    </div>
                </x-card>
            @endforeach

            <div class="pt-4">
                <button type="submit" class="inline-flex items-center gap-2 px-6 py-3 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-700 transition duration-200 shadow-sm">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    Simpan Alasan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>

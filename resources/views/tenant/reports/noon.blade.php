<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Laporan Stok Siang" />
    </x-slot>

    <div class="max-w-2xl space-y-6">
        @if(session('success'))
            <x-alert type="success">{{ session('success') }}</x-alert>
        @endif

        {{-- Already submitted notice --}}
        @if($todayReport)
            <x-card class="overflow-hidden border-l-4 {{ $todayReport->status === 'kurang' ? 'border-l-amber-400' : 'border-l-primary-500' }}">
                <div class="flex items-start gap-3">
                    <div class="rounded-xl p-2.5 {{ $todayReport->status === 'kurang' ? 'bg-amber-100' : 'bg-primary-50' }}">
                        <svg class="w-5 h-5 {{ $todayReport->status === 'kurang' ? 'text-amber-600' : 'text-primary-700' }}" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    </div>
                    <div class="flex-1">
                        <p class="section-kicker mb-1">Laporan hari ini</p>
                        <p class="text-lg font-semibold text-text-primary">Laporan stok siang sudah terkirim</p>
                        <p class="mt-1 text-sm text-text-secondary">Status stok: <span class="font-semibold {{ $todayReport->status === 'kurang' ? 'text-amber-700' : 'text-primary-700' }}">{{ ucfirst($todayReport->status) }}</span> · dikirim pukul {{ $todayReport->created_at->format('H:i') }}</p>
                        @if($todayReport->catatan)
                            <div class="mt-3 rounded-xl bg-slate-50 px-3 py-2 text-sm text-text-secondary"><span class="font-medium text-slate-700">Catatan:</span> {{ $todayReport->catatan }}</div>
                        @endif
                    </div>
                </div>
            </x-card>
        @else

        {{-- Form --}}
        <x-card>
            <p class="section-kicker mb-1">Laporan harian</p>
            <h3 class="text-lg font-semibold text-text-primary mb-1">Kondisi stok siang ini</h3>
            <p class="mb-5 text-sm text-text-secondary">Pilih kondisi saat ini agar kebutuhan stok tambahan bisa segera ditindaklanjuti.</p>
            <form action="{{ route('tenant.noon.store') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Status Stok</label>
                    <select name="status" class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600" required>
                        <option value="aman">Aman</option>
                        <option value="kurang">Kurang</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Catatan</label>
                    <textarea name="catatan" rows="3" class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600" placeholder="Catatan tambahan (opsional)..."></textarea>
                </div>
                <button type="submit" class="inline-flex min-h-11 items-center gap-2 px-5 py-2.5 bg-primary-600 text-white text-sm font-semibold rounded-xl hover:bg-primary-700 transition duration-200 shadow-lg shadow-primary-600/20">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" /></svg>
                    Kirim Laporan
                </button>
            </form>
        </x-card>
        @endif
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Master Data — Buah" />
    </x-slot>

    <div class="space-y-8">
        @if(session('success'))
            <x-alert type="success">{{ session('success') }}</x-alert>
        @endif

        {{-- Add Form --}}
        <x-card>
            <div class="mb-5 flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-primary-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                </div>
                <div><h3 class="text-lg font-semibold text-text-primary">Tambah buah dan stok awal</h3><p class="mt-1 text-sm text-text-secondary">Buat jenis buah baru sekaligus catat jumlah yang tersedia di gudang.</p></div>
            </div>
            <form action="{{ route('admin_gudang.fruits.store') }}" method="POST" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-[minmax(0,1fr)_9rem_10rem_auto] xl:items-end">
                @csrf
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Nama Buah</label>
                    <input type="text" name="nama" required class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600" placeholder="Contoh: Mangga">
                </div>
                <div>
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Satuan</label>
                    <input type="text" name="satuan" value="kg" class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600">
                </div>
                <div>
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Stok Awal (kg)</label>
                    <input type="number" name="stok_awal_kg" min="0" step="0.1" value="0" required class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600" placeholder="Contoh: 50">
                </div>
                <button type="submit" class="inline-flex min-h-11 items-center justify-center gap-2 px-4 py-2.5 bg-primary-600 text-white text-sm font-semibold rounded-xl hover:bg-primary-700 transition duration-200 shadow-lg shadow-primary-600/20">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Tambah
                </button>
            </form>
        </x-card>

        {{-- Table --}}
        <x-card class="overflow-hidden">
            <div class="mb-5 flex items-end justify-between">
                <div><p class="section-kicker mb-1">Master data</p><h3 class="text-lg font-semibold text-text-primary">Daftar buah</h3></div>
                <span class="text-xs text-text-secondary">{{ $fruits->count() }} terdaftar</span>
            </div>
            <div class="overflow-x-auto -mx-5 sm:-mx-6">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs font-medium text-text-secondary uppercase tracking-wider border-b border-border">
                            <th class="px-6 py-3">Buah</th>
                            <th class="px-6 py-3">Satuan</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach($fruits as $fruit)
                        <tr class="{{ $fruit->trashed() ? 'opacity-50 bg-gray-50/50' : 'hover:bg-primary-50/40' }} transition duration-200">
                            <form action="{{ route('admin_gudang.fruits.update', $fruit) }}" method="POST" class="contents">
                                @csrf @method('PUT')
                                <td class="px-6 py-3">
                                    <input type="text" name="nama" value="{{ $fruit->nama }}" class="w-full rounded-lg border-border text-sm focus:ring-primary-600 focus:border-primary-600 {{ $fruit->trashed() ? 'bg-gray-100' : '' }}" {{ $fruit->trashed() ? 'disabled' : '' }}>
                                </td>
                                <td class="px-6 py-3">
                                    <input type="text" name="satuan" value="{{ $fruit->satuan }}" class="w-24 rounded-lg border-border text-sm focus:ring-primary-600 focus:border-primary-600 {{ $fruit->trashed() ? 'bg-gray-100' : '' }}" {{ $fruit->trashed() ? 'disabled' : '' }}>
                                </td>
                                <td class="px-6 py-3">
                                    @if($fruit->trashed())
                                        <x-badge color="danger">Dihapus</x-badge>
                                    @else
                                        <x-badge color="success">Aktif</x-badge>
                                    @endif
                                </td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center gap-3">
                                        @unless($fruit->trashed())
                                            <button type="submit" class="text-primary-600 hover:text-primary-700 text-xs font-medium">Simpan</button>
                                        @endunless
                                    </div>
                                </td>
                            </form>
                            @unless($fruit->trashed())
                            <td class="px-6 py-3">
                                <form action="{{ route('admin_gudang.fruits.destroy', $fruit) }}" method="POST" onsubmit="return confirm('Hapus buah ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-medium">Hapus</button>
                                </form>
                            </td>
                            @endunless
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>
</x-app-layout>

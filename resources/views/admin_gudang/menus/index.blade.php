<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Master Data — Menu & Resep" />
    </x-slot>

    <div class="space-y-6">
        @if(session('success'))
            <x-alert type="success">{{ session('success') }}</x-alert>
        @endif

        {{-- Add Menu Form --}}
        <x-card x-data="{ recipeCount: 1 }">
            <h3 class="text-base font-semibold text-text-primary mb-4">Tambah Menu Baru</h3>
            <form action="{{ route('admin_gudang.menus.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Nama Jus</label>
                        <input type="text" name="nama_jus" required class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600" placeholder="Contoh: Jus Mangga Mix">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-text-secondary mb-1.5">Harga (Rp)</label>
                        <input type="number" name="harga" min="0" step="500" required class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600" placeholder="15000">
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-medium text-text-secondary mb-3">Resep (Buah per Cup)</label>
                    <div class="space-y-2">
                        <template x-for="i in recipeCount" :key="i">
                            <div class="flex gap-3">
                                <select :name="'recipes[' + (i-1) + '][fruit_id]'" required class="flex-1 rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600">
                                    <option value="">— Pilih Buah —</option>
                                    @foreach($fruits as $fruit)
                                        <option value="{{ $fruit->id }}">{{ $fruit->nama }}</option>
                                    @endforeach
                                </select>
                                <input type="number" :name="'recipes[' + (i-1) + '][gram_per_cup]'" min="0" step="1" placeholder="Gram / cup" required class="w-36 rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600">
                            </div>
                        </template>
                    </div>
                    <button type="button" @click="recipeCount++" class="mt-2 text-sm text-primary-600 hover:text-primary-700 font-medium inline-flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        Tambah Bahan
                    </button>
                </div>

                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-700 transition duration-200">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    Simpan Menu
                </button>
            </form>
        </x-card>

        {{-- Menu List --}}
        <x-card>
            <h3 class="text-base font-semibold text-text-primary mb-4">Daftar Menu</h3>
            <div class="space-y-4">
                @foreach($menus as $menu)
                <div class="border border-border rounded-2xl p-5 {{ $menu->trashed() ? 'opacity-50 bg-gray-50' : 'hover:shadow-card-hover' }} transition duration-200">
                    <form action="{{ route('admin_gudang.menus.update', $menu) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="flex flex-wrap items-center gap-4 mb-4">
                            <input type="text" name="nama_jus" value="{{ $menu->nama_jus }}" class="flex-1 min-w-[200px] rounded-xl border-border text-sm font-medium focus:ring-primary-600 focus:border-primary-600 {{ $menu->trashed() ? 'bg-gray-100' : '' }}" {{ $menu->trashed() ? 'disabled' : '' }}>
                            <div class="flex items-center gap-1.5">
                                <span class="text-xs text-text-secondary">Rp</span>
                                <input type="number" name="harga" value="{{ $menu->harga }}" min="0" step="500" class="w-28 rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600 {{ $menu->trashed() ? 'bg-gray-100' : '' }}" {{ $menu->trashed() ? 'disabled' : '' }}>
                            </div>
                            @if($menu->trashed())
                                <x-badge color="danger">Dihapus</x-badge>
                            @endif
                        </div>
                        @unless($menu->trashed())
                        <div class="mb-4 pl-4 border-l-2 border-primary-100">
                            <p class="text-xs text-text-secondary mb-2 font-medium">Resep:</p>
                            <div class="space-y-2">
                                @foreach($menu->recipes as $idx => $recipe)
                                <div class="flex gap-3 items-center">
                                    <select name="recipes[{{ $idx }}][fruit_id]" class="flex-1 rounded-lg border-border text-xs focus:ring-primary-600 focus:border-primary-600">
                                        @foreach($fruits as $fruit)
                                            <option value="{{ $fruit->id }}" {{ $recipe->fruit_id == $fruit->id ? 'selected' : '' }}>{{ $fruit->nama }}</option>
                                        @endforeach
                                    </select>
                                    <input type="number" name="recipes[{{ $idx }}][gram_per_cup]" value="{{ $recipe->gram_per_cup }}" min="0" class="w-20 rounded-lg border-border text-xs focus:ring-primary-600 focus:border-primary-600">
                                    <span class="text-xs text-text-secondary">g/cup</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="flex gap-3">
                            <button type="submit" class="text-primary-600 hover:text-primary-700 text-xs font-medium">Simpan</button>
                        </div>
                        @endunless
                    </form>
                    @unless($menu->trashed())
                    <form action="{{ route('admin_gudang.menus.destroy', $menu) }}" method="POST" class="inline" onsubmit="return confirm('Hapus menu ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-500 hover:text-red-700 text-xs font-medium">Hapus</button>
                    </form>
                    @endunless
                </div>
                @endforeach
            </div>
        </x-card>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Master Data — Tenant" />
    </x-slot>

    <div class="space-y-8">
        @if(session('success'))
            <x-alert type="success">{{ session('success') }}</x-alert>
        @endif

        {{-- Add Form --}}
        <x-card>
            <div class="mb-5"><p class="section-kicker mb-1">Master data & akses</p><h3 class="text-lg font-semibold text-text-primary">Tambah tenant dan akun staff</h3><p class="mt-1 text-sm text-text-secondary">Tenant baru langsung mendapatkan satu akun staff untuk login dan menerima pengiriman.</p></div>
            <form action="{{ route('admin_gudang.tenants.store') }}" method="POST" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4 xl:items-end">
                @csrf
                <div class="flex-1 min-w-[180px]">
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Nama Tenant</label>
                    <input type="text" name="nama" required class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600" placeholder="Nama tenant">
                </div>
                <div class="flex-1 min-w-[180px]">
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Nama Staff Tenant</label>
                    <input type="text" name="staff_name" value="{{ old('staff_name') }}" required class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600" placeholder="Nama petugas outlet">
                </div>
                <div class="flex-1 min-w-[180px]">
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Email Login</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600" placeholder="staff@tenant.com">
                </div>
                <div class="flex-1 min-w-[180px]">
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Password Awal</label>
                    <input type="password" name="password" required minlength="8" class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600" placeholder="Minimal 8 karakter">
                </div>
                <div class="flex-1 min-w-[180px]">
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Lokasi</label>
                    <input type="text" name="lokasi" required class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600" placeholder="Alamat / lokasi">
                </div>
                <button type="submit" class="inline-flex min-h-11 items-center justify-center gap-2 px-4 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-700 transition duration-200 shadow-lg shadow-primary-600/20 xl:col-span-4 xl:justify-self-start">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Tambah
                </button>
            </form>
        </x-card>

        {{-- Table --}}
        <x-card class="overflow-hidden">
            <h3 class="text-base font-semibold text-text-primary mb-4 px-1">Daftar Tenant</h3>
            <div class="overflow-x-auto -mx-6">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs font-medium text-text-secondary uppercase tracking-wider border-b border-border">
                            <th class="px-6 py-3">Nama</th>
                            <th class="px-6 py-3">Lokasi</th>
                            <th class="px-6 py-3">Akun Staff</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3" colspan="2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach($tenants as $tenant)
                        <tr class="{{ $tenant->trashed() ? 'opacity-50 bg-gray-50/50' : 'hover:bg-gray-50/50' }} transition duration-200">
                            <form action="{{ route('admin_gudang.tenants.update', $tenant) }}" method="POST" class="contents">
                                @csrf @method('PUT')
                                <td class="px-6 py-3">
                                    <input type="text" name="nama" value="{{ $tenant->nama }}" class="w-full rounded-lg border-border text-sm focus:ring-primary-600 focus:border-primary-600 {{ $tenant->trashed() ? 'bg-gray-100' : '' }}" {{ $tenant->trashed() ? 'disabled' : '' }}>
                                </td>
                                <td class="px-6 py-3">
                                    <input type="text" name="lokasi" value="{{ $tenant->lokasi }}" class="w-full rounded-lg border-border text-sm focus:ring-primary-600 focus:border-primary-600 {{ $tenant->trashed() ? 'bg-gray-100' : '' }}" {{ $tenant->trashed() ? 'disabled' : '' }}>
                                </td>
                                <td class="px-6 py-3 text-sm text-text-secondary">
                                    @if($tenant->users->isNotEmpty())
                                        <span class="font-medium text-text-primary">{{ $tenant->users->first()->name }}</span>
                                        <span class="block text-xs">{{ $tenant->users->first()->email }}</span>
                                    @else
                                        <span class="text-amber-700">Belum ada akun</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3">
                                    @if($tenant->trashed())
                                        <x-badge color="danger">Dihapus</x-badge>
                                    @else
                                        <x-badge color="success">Aktif</x-badge>
                                    @endif
                                </td>
                                <td class="px-6 py-3">
                                    @unless($tenant->trashed())
                                        <button type="submit" class="text-primary-600 hover:text-primary-700 text-xs font-medium">Simpan</button>
                                    @endunless
                                </td>
                            </form>
                            @unless($tenant->trashed())
                            <td class="px-6 py-3">
                                <form action="{{ route('admin_gudang.tenants.destroy', $tenant) }}" method="POST" onsubmit="return confirm('Hapus tenant ini?')">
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

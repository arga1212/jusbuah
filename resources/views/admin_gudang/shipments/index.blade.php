<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Riwayat Pengiriman">
            <a href="{{ route('admin_gudang.shipments.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-700 transition duration-200">
                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Buat Pengiriman
            </a>
        </x-page-header>
    </x-slot>

    <div class="space-y-8">
        @if(session('success'))
            <x-alert type="success">{{ session('success') }}</x-alert>
        @endif

        {{-- Filters --}}
        <x-card>
            <div class="mb-5"><p class="section-kicker mb-1">Pencarian</p><h3 class="text-lg font-semibold text-text-primary">Filter riwayat pengiriman</h3></div>
            <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto] lg:items-end">
                <div class="flex-1 min-w-[160px]">
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Filter Tenant</label>
                    <select name="tenant_id" class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600">
                        <option value="">Semua Tenant</option>
                        @foreach($tenants as $t)
                            <option value="{{ $t->id }}" {{ request('tenant_id') == $t->id ? 'selected' : '' }}>{{ $t->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1 min-w-[140px]">
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Status</label>
                    <select name="status" class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-4 py-2.5 bg-slate-900 text-white text-sm font-semibold rounded-xl hover:bg-slate-800 transition duration-200">Terapkan</button>
                    <a href="{{ route('admin_gudang.shipments.index') }}" class="px-4 py-2.5 bg-slate-100 text-text-secondary text-sm font-semibold rounded-xl hover:bg-slate-200 transition duration-200">Reset</a>
                </div>
            </form>
        </x-card>

        {{-- Table --}}
        <x-card class="overflow-hidden">
            <div class="mb-5 flex items-end justify-between"><div><p class="section-kicker mb-1">Distribusi</p><h3 class="text-lg font-semibold text-text-primary">Daftar pengiriman</h3></div><span class="text-xs text-text-secondary">{{ $shipments->total() }} pengiriman</span></div>
            <div class="overflow-x-auto -mx-5 sm:-mx-6">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs font-medium text-text-secondary uppercase tracking-wider border-b border-border">
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Tanggal</th>
                            <th class="px-4 py-3">Tenant</th>
                            <th class="px-4 py-3">Kurir</th>
                            <th class="px-4 py-3">Jenis</th>
                            <th class="px-4 py-3">Rincian</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Foto</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse($shipments as $s)
                        <tr class="hover:bg-primary-50/40 transition duration-200">
                            <td class="px-4 py-3 font-medium">#{{ $s->id }}</td>
                            <td class="px-4 py-3 text-text-secondary">{{ $s->tanggal }}</td>
                            <td class="px-4 py-3 font-medium">{{ $s->tenant?->nama ?? 'Tenant tidak tersedia' }}</td>
                            <td class="px-4 py-3 text-text-secondary">{{ $s->kurir?->name ?? '—' }}</td>
                            <td class="px-4 py-3">
                                <span class="capitalize">{{ $s->jenis }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-1">
                                    @foreach($s->details as $d)
                                        <span class="inline-flex items-center px-2 py-0.5 text-xs font-medium bg-gray-100 text-text-secondary rounded-full">{{ $d->fruit?->nama ?? 'Buah tidak tersedia' }}: {{ $d->jumlah_kg }}kg</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <x-badge :color="in_array($s->status, ['approved', 'selesai']) ? 'success' : ($s->status === 'rejected' ? 'danger' : 'warning')">
                                    {{ ucfirst($s->status) }}
                                </x-badge>
                            </td>
                            <td class="px-4 py-3">
                                @if($s->foto_bukti)
                                    <a href="{{ asset('storage/' . $s->foto_bukti) }}" target="_blank" class="text-primary-600 hover:text-primary-700 text-xs font-medium">Lihat</a>
                                @else
                                    <span class="text-text-secondary text-xs">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                @if($s->status === 'approved')
                                    <form action="{{ route('admin_gudang.shipments.complete', $s) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="rounded-lg bg-primary-50 px-2.5 py-1.5 text-xs font-semibold text-primary-700 hover:bg-primary-100">Selesai</button>
                                    </form>
                                @elseif($s->status === 'selesai')
                                    <span class="text-xs font-medium text-primary-700">Tuntas</span>
                                @else
                                    <span class="text-xs text-text-secondary">—</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="px-4 py-12 text-center">
                                <x-empty-state
                                    title="Belum ada pengiriman"
                                    description="Buat pengiriman pertama untuk memulai distribusi buah ke tenant."
                                    icon="truck"
                                />
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($shipments->hasPages())
                <div class="px-4 py-3 border-t border-border">
                    {{ $shipments->withQueryString()->links() }}
                </div>
            @endif
        </x-card>
    </div>
</x-app-layout>

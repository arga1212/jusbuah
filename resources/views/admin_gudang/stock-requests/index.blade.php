<x-app-layout>
    <x-slot name="header">
        <x-page-header title="Request Stok dari Tenant" />
    </x-slot>

    <div class="space-y-8">
        @if(session('success'))
            <x-alert type="success">{{ session('success') }}</x-alert>
        @endif

        {{-- Summary --}}
        @if($summary->isNotEmpty())
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            @foreach($summary as $item)
                <div class="p-4 rounded-2xl border border-amber-200 bg-amber-50/60 text-center transition-transform hover:-translate-y-0.5">
                    <span class="block text-xs text-amber-700 font-medium uppercase tracking-wide mb-1">{{ $item->fruit?->nama ?? 'Buah tidak tersedia' }}</span>
                    <span class="block text-xl font-bold text-amber-800">{{ number_format($item->total_kg, 1) }}</span>
                    <span class="block text-xs text-amber-600 mt-0.5">kg pending</span>
                </div>
            @endforeach
        </div>
        @endif

        {{-- Filters --}}
        <x-card>
            <div class="mb-5"><p class="section-kicker mb-1">Penyaringan</p><h3 class="text-lg font-semibold text-text-primary">Cari request stok</h3></div>
            <form method="GET" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_auto] lg:items-end">
                <div class="flex-1 min-w-[140px]">
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600">
                </div>
                <div class="flex-1 min-w-[140px]">
                    <label class="block text-xs font-medium text-text-secondary mb-1.5">Status</label>
                    <select name="status" class="w-full rounded-xl border-border text-sm focus:ring-primary-600 focus:border-primary-600">
                        <option value="">Semua</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-4 py-2.5 bg-slate-900 text-white text-sm font-semibold rounded-xl hover:bg-slate-800 transition duration-200">Terapkan</button>
                    <a href="{{ route('admin_gudang.stock-requests.index') }}" class="px-4 py-2.5 bg-gray-100 text-text-secondary text-sm font-medium rounded-xl hover:bg-gray-200 transition duration-200">Reset</a>
                </div>
            </form>
        </x-card>

        {{-- Table --}}
        <x-card class="overflow-hidden">
            <div class="mb-5 flex items-end justify-between"><div><p class="section-kicker mb-1">Kebutuhan tenant</p><h3 class="text-lg font-semibold text-text-primary">Daftar request stok</h3></div><span class="text-xs text-text-secondary">{{ $requests->total() }} request</span></div>
            <div class="overflow-x-auto -mx-5 sm:-mx-6">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs font-medium text-text-secondary uppercase tracking-wider border-b border-border">
                            <th class="px-4 py-3">Tenant</th>
                            <th class="px-4 py-3">Buah</th>
                            <th class="px-4 py-3">Jumlah</th>
                            <th class="px-4 py-3">Untuk Tanggal</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse($requests as $req)
                        <tr class="hover:bg-primary-50/40 transition duration-200">
                            <td class="px-4 py-3 font-medium">{{ $req->tenant?->nama ?? 'Tenant tidak tersedia' }}</td>
                            <td class="px-4 py-3">{{ $req->fruit?->nama ?? 'Buah tidak tersedia' }}</td>
                            <td class="px-4 py-3 font-semibold">{{ number_format($req->jumlah_kg, 1) }} kg</td>
                            <td class="px-4 py-3 text-text-secondary">{{ $req->untuk_tanggal }}</td>
                            <td class="px-4 py-3">
                                <x-badge :color="$req->status === 'selesai' ? 'success' : ($req->status === 'pending' ? 'warning' : 'info')">
                                    {{ ucfirst($req->status) }}
                                </x-badge>
                            </td>
                            <td class="px-4 py-3">
                                @if($req->status === 'pending')
                                    <form action="{{ route('admin_gudang.stock-requests.update', $req) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="diproses">
                                        <button type="submit" class="text-primary-600 hover:text-primary-700 text-xs font-medium mr-2">Proses</button>
                                    </form>
                                @endif
                                @if($req->status === 'diproses')
                                    <form action="{{ route('admin_gudang.stock-requests.update', $req) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="selesai">
                                        <button type="submit" class="text-green-600 hover:text-green-700 text-xs font-medium">Selesai</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center">
                                <x-empty-state
                                    title="Belum ada request stok"
                                    description="Semua request stok dari tenant akan muncul di sini."
                                    icon="inbox"
                                />
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($requests->hasPages())
                <div class="px-4 py-3 border-t border-border">
                    {{ $requests->withQueryString()->links() }}
                </div>
            @endif
        </x-card>
    </div>
</x-app-layout>

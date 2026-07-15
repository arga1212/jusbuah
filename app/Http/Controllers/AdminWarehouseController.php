<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WarehouseStock;
use App\Models\Tenant;
use App\Models\Fruit;
use App\Models\Menu;
use App\Models\Recipe;
use App\Models\User;
use App\Models\Shipment;
use App\Models\StockRequest;
use App\Services\ShipmentService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminWarehouseController extends Controller
{
    public function index()
    {
        $stocks = WarehouseStock::with('fruit')->get();
        $pendingRequests = StockRequest::where('status', 'pending')->count();
        $recentShipments = Shipment::with('tenant')
            ->latest()
            ->take(5)
            ->get();

        return view('admin_gudang.dashboard', compact('stocks', 'pendingRequests', 'recentShipments'));
    }

    // === SHIPMENTS ===

    public function createShipment()
    {
        $tenants = Tenant::all();
        $fruits = Fruit::all();
        $kurirs = User::where('role', 'kurir')->get();
        return view('admin_gudang.shipments.create', compact('tenants', 'fruits', 'kurirs'));
    }

    public function storeShipment(Request $request, ShipmentService $service)
    {
        $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'kurir_id' => 'required|exists:users,id,role,kurir',
            'jenis' => 'required|in:awal,tambahan',
            'fruits' => 'required|array',
            'fruits.*' => 'numeric|min:0',
        ]);

        $details = [];
        foreach ($request->fruits as $fruit_id => $jumlah_kg) {
            if ($jumlah_kg > 0) {
                if (!Fruit::whereKey($fruit_id)->exists()) {
                    return back()->withErrors(['fruits' => 'Buah yang dipilih tidak tersedia.'])->withInput();
                }
                $details[] = ['fruit_id' => $fruit_id, 'jumlah_kg' => $jumlah_kg];
            }
        }

        if (empty($details)) {
            return back()->withErrors(['fruits' => 'Pilih minimal satu buah.']);
        }

        $data = [
            'tenant_id' => $request->tenant_id,
            'kurir_id' => $request->kurir_id,
            'admin_id' => auth()->id(),
            'tanggal' => now()->toDateString(),
            'jenis' => $request->jenis
        ];

        $service->createShipment($data, $details);

        return redirect()->route('admin_gudang.dashboard')->with('success', 'Pengiriman berhasil dibuat.');
    }

    public function shipments(Request $request)
    {
        $query = Shipment::with(['tenant', 'kurir', 'details.fruit'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('tenant_id')) {
            $query->where('tenant_id', $request->tenant_id);
        }

        $shipments = $query->paginate(15);
        $tenants = Tenant::all();

        return view('admin_gudang.shipments.index', compact('shipments', 'tenants'));
    }

    public function completeShipment(Shipment $shipment)
    {
        if ($shipment->status !== 'approved') {
            return redirect()->back()->with('error', 'Hanya pengiriman yang sudah disetujui tenant yang dapat diselesaikan.');
        }

        $shipment->update(['status' => 'selesai']);

        return redirect()->back()->with('success', 'Pengiriman ditandai selesai.');
    }

    // === FRUITS CRUD ===

    public function fruits()
    {
        $fruits = Fruit::withTrashed()->get();
        return view('admin_gudang.fruits.index', compact('fruits'));
    }

    public function storeFruit(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'satuan' => 'nullable|string|max:50',
            'stok_awal_kg' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $fruit = Fruit::create([
                'nama' => $request->nama,
                'satuan' => $request->satuan ?? 'kg',
            ]);

            WarehouseStock::create([
                'fruit_id' => $fruit->id,
                'jumlah_kg' => $request->stok_awal_kg,
            ]);
        });

        return redirect()->route('admin_gudang.fruits.index')->with('success', 'Buah dan stok awal gudang berhasil ditambahkan.');
    }

    public function updateFruit(Request $request, Fruit $fruit)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'satuan' => 'nullable|string|max:50',
        ]);

        $fruit->update($request->only('nama', 'satuan'));

        return redirect()->route('admin_gudang.fruits.index')->with('success', 'Buah berhasil diperbarui.');
    }

    public function destroyFruit(Fruit $fruit)
    {
        $fruit->delete();
        return redirect()->route('admin_gudang.fruits.index')->with('success', 'Buah berhasil dihapus.');
    }

    // === TENANTS CRUD ===

    public function tenants()
    {
        $tenants = Tenant::withTrashed()->with('users')->get();
        return view('admin_gudang.tenants.index', compact('tenants'));
    }

    public function storeTenant(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'staff_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        DB::transaction(function () use ($request) {
            $tenant = Tenant::create($request->only('nama', 'lokasi'));

            User::create([
                'name' => $request->staff_name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'tenant',
                'tenant_id' => $tenant->id,
            ]);
        });

        return redirect()->route('admin_gudang.tenants.index')->with('success', 'Tenant dan akun staff tenant berhasil dibuat.');
    }

    public function updateTenant(Request $request, Tenant $tenant)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
        ]);

        $tenant->update($request->only('nama', 'lokasi'));

        return redirect()->route('admin_gudang.tenants.index')->with('success', 'Tenant berhasil diperbarui.');
    }

    public function destroyTenant(Tenant $tenant)
    {
        $tenant->delete();
        return redirect()->route('admin_gudang.tenants.index')->with('success', 'Tenant berhasil dihapus.');
    }

    // === MENUS & RECIPES CRUD ===

    public function menus()
    {
        $menus = Menu::withTrashed()->with('recipes.fruit')->get();
        $fruits = Fruit::all();
        return view('admin_gudang.menus.index', compact('menus', 'fruits'));
    }

    public function storeMenu(Request $request)
    {
        $request->validate([
            'nama_jus' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'recipes' => 'nullable|array',
            'recipes.*.fruit_id' => 'required|exists:fruits,id',
            'recipes.*.gram_per_cup' => 'required|numeric|min:0',
        ]);

        $menu = Menu::create($request->only('nama_jus', 'harga'));

        if ($request->filled('recipes')) {
            foreach ($request->recipes as $recipe) {
                if ($recipe['gram_per_cup'] > 0) {
                    $menu->recipes()->create($recipe);
                }
            }
        }

        return redirect()->route('admin_gudang.menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function updateMenu(Request $request, Menu $menu)
    {
        $request->validate([
            'nama_jus' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'recipes' => 'nullable|array',
            'recipes.*.fruit_id' => 'required|exists:fruits,id',
            'recipes.*.gram_per_cup' => 'required|numeric|min:0',
        ]);

        $menu->update($request->only('nama_jus', 'harga'));
        $menu->recipes()->delete();

        if ($request->filled('recipes')) {
            foreach ($request->recipes as $recipe) {
                if ($recipe['gram_per_cup'] > 0) {
                    $menu->recipes()->create($recipe);
                }
            }
        }

        return redirect()->route('admin_gudang.menus.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroyMenu(Menu $menu)
    {
        $menu->delete();
        return redirect()->route('admin_gudang.menus.index')->with('success', 'Menu berhasil dihapus.');
    }

    // === WAREHOUSE STOCK ===

    public function warehouseStock()
    {
        $stocks = WarehouseStock::with('fruit')->get();
        $fruits = Fruit::all();
        return view('admin_gudang.warehouse-stock.index', compact('stocks', 'fruits'));
    }

    public function updateWarehouseStock(Request $request)
    {
        $request->validate([
            'fruit_id' => 'required|exists:fruits,id',
            'jumlah_kg' => 'required|numeric|min:0',
            'mode' => 'required|in:tambah,set',
        ]);

        DB::transaction(function () use ($request) {
            $stock = WarehouseStock::where('fruit_id', $request->fruit_id)
                ->lockForUpdate()
                ->first();

            if (!$stock) {
                $stock = WarehouseStock::create([
                    'fruit_id' => $request->fruit_id,
                    'jumlah_kg' => 0,
                ]);
            }

            if ($request->mode === 'tambah') {
                $stock->increment('jumlah_kg', $request->jumlah_kg);
                return;
            }

            $stock->update(['jumlah_kg' => $request->jumlah_kg]);
        });

        $message = $request->mode === 'tambah'
            ? 'Restock berhasil ditambahkan ke stok gudang.'
            : 'Stok gudang berhasil dikoreksi.';

        return redirect()->route('admin_gudang.warehouse-stock.index')->with('success', $message);
    }

    // === STOCK REQUESTS ===

    public function stockRequests(Request $request)
    {
        $query = StockRequest::with(['tenant', 'fruit'])->latest();

        if ($request->filled('tanggal')) {
            $query->where('untuk_tanggal', $request->tanggal);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query->paginate(20);

        $summary = StockRequest::where('status', 'pending')
            ->selectRaw('fruit_id, SUM(jumlah_kg) as total_kg')
            ->groupBy('fruit_id')
            ->with('fruit')
            ->get();

        return view('admin_gudang.stock-requests.index', compact('requests', 'summary'));
    }

    public function updateStockRequest(Request $request, StockRequest $stockRequest)
    {
        $request->validate([
            'status' => 'required|in:pending,diproses,selesai',
        ]);

        $stockRequest->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status request berhasil diperbarui.');
    }
}

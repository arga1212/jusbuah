<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TenantStock;
use App\Models\Shipment;
use App\Models\Menu;
use App\Models\Fruit;
use App\Models\Recipe;
use App\Models\NoonStockReport;
use App\Models\SalesClosing;
use App\Models\StockRequest;
use App\Models\WeighingValidation;
use App\Services\ShipmentService;
use App\Services\ValidationService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TenantController extends Controller
{
    public function index()
    {
        $tenantId = auth()->user()->tenant_id;
        $stocks = TenantStock::with('fruit')->where('tenant_id', $tenantId)->get();
        $pendingShipments = Shipment::with(['details.fruit', 'kurir'])
            ->where('tenant_id', $tenantId)
            ->where('status', 'pending')
            ->get();

        return view('tenant.dashboard', compact('stocks', 'pendingShipments'));
    }

    public function approveShipment(Shipment $shipment, ShipmentService $service)
    {
        if ($shipment->tenant_id !== auth()->user()->tenant_id) abort(403);
        if ($shipment->status !== 'pending') {
            return redirect()->back()->with('error', 'Pengiriman ini sudah diproses.');
        }
        if (!$shipment->foto_bukti) {
            return redirect()->back()->with('error', 'Pengiriman belum dapat disetujui karena bukti timbang dari kurir belum diunggah.');
        }
        $service->approveShipment($shipment);
        return redirect()->back()->with('success', 'Pengiriman berhasil di-approve dan stok telah ditambahkan.');
    }

    public function rejectShipment(Request $request, Shipment $shipment, ShipmentService $service)
    {
        if ($shipment->tenant_id !== auth()->user()->tenant_id) abort(403);
        if ($shipment->status !== 'pending') {
            return redirect()->back()->with('error', 'Pengiriman ini sudah diproses.');
        }
        $request->validate(['alasan_reject' => 'required|string|min:5']);
        $service->rejectShipment($shipment, $request->alasan_reject);
        return redirect()->back()->with('success', 'Pengiriman ditolak.');
    }

    public function createNoonReport()
    {
        $tenantId = auth()->user()->tenant_id;
        $todayReport = NoonStockReport::where('tenant_id', $tenantId)
            ->where('tanggal', today())
            ->first();

        return view('tenant.reports.noon', compact('todayReport'));
    }

    public function storeNoonReport(Request $request)
    {
        $request->validate([
            'status' => 'required|in:aman,kurang',
            'catatan' => 'nullable|string'
        ]);

        $tenantId = auth()->user()->tenant_id;
        $existingReport = NoonStockReport::where('tenant_id', $tenantId)
            ->where('tanggal', today())
            ->first();

        if ($existingReport) {
            return redirect()->route('tenant.noon.create')
                ->with('success', 'Laporan stok siang hari ini sudah terkirim.');
        }

        NoonStockReport::create([
            'tenant_id' => $tenantId,
            'tanggal' => now()->toDateString(),
            'status' => $request->status,
            'catatan' => $request->catatan
        ]);

        if ($request->status === 'kurang') {
            return redirect()->route('tenant.request.create')
                ->with('success', 'Laporan stok siang disimpan. Silakan request stok tambahan.');
        }

        return redirect()->route('tenant.dashboard')->with('success', 'Laporan stok siang berhasil dikirim.');
    }

    public function createClosing()
    {
        $menus = Menu::with('recipes.fruit')->get();
        $stocks = TenantStock::with('fruit')
            ->where('tenant_id', auth()->user()->tenant_id)
            ->get()
            ->keyBy('fruit_id');

        if ($stocks->isEmpty()) {
            return redirect()->route('tenant.dashboard')
                ->with('error', 'Closing belum dapat dibuat karena stok buah belum diterima. Tunggu dan setujui pengiriman dari gudang terlebih dahulu.');
        }

        $fruits = $stocks->pluck('fruit')->filter();

        return view('tenant.closing.create', compact('menus', 'fruits', 'stocks'));
    }

    public function storeClosing(Request $request, ValidationService $service)
    {
        $request->validate([
            'menus' => 'required|array',
            'menus.*' => 'numeric|min:0',
            'aktual_stocks' => 'required|array',
            'aktual_stocks.*' => 'numeric|min:0'
        ]);

        $menus = Menu::all()->keyBy('id');
        $submittedMenuIds = array_keys($request->menus);
        $submittedFruitIds = array_keys($request->aktual_stocks);
        $tenantStocks = TenantStock::where('tenant_id', auth()->user()->tenant_id)
            ->get()
            ->keyBy('fruit_id');

        if ($tenantStocks->isEmpty()) {
            return redirect()->route('tenant.dashboard')
                ->with('error', 'Closing belum dapat dibuat karena stok buah belum diterima.');
        }

        if ($menus->intersectByKeys(array_flip($submittedMenuIds))->count() !== count($submittedMenuIds)
            || array_diff($submittedFruitIds, $tenantStocks->keys()->all())
            || array_diff($tenantStocks->keys()->all(), $submittedFruitIds)) {
            throw ValidationException::withMessages([
                'menus' => 'Menu atau data stok yang dikirim tidak sesuai dengan stok tenant.',
            ]);
        }

        $soldMenuIds = collect($request->menus)
            ->filter(fn ($qty) => $qty > 0)
            ->keys();
        $requiredFruitIds = Recipe::whereIn('menu_id', $soldMenuIds)
            ->pluck('fruit_id')
            ->unique()
            ->all();

        if (array_diff($requiredFruitIds, $tenantStocks->keys()->all())) {
            throw ValidationException::withMessages([
                'menus' => 'Penjualan tidak dapat dicatat karena stok buah untuk salah satu resep belum diterima dari gudang.',
            ]);
        }

        $totalPendapatan = 0;

        foreach ($request->menus as $menu_id => $qty) {
            if ($qty > 0) {
                $totalPendapatan += $menus[$menu_id]->harga * $qty;
            }
        }

        $closing = DB::transaction(function () use ($request, $service, $totalPendapatan) {
            $closing = SalesClosing::create([
                'tenant_id' => auth()->user()->tenant_id,
                'tanggal' => now()->toDateString(),
                'total_pendapatan' => $totalPendapatan,
            ]);

            foreach ($request->menus as $menu_id => $qty) {
                if ($qty > 0) {
                    $closing->details()->create([
                        'menu_id' => $menu_id,
                        'jumlah_cup' => $qty,
                    ]);
                }
            }

            $service->calculateAndValidate($closing, $request->aktual_stocks);

            return $closing;
        });

        $validations = WeighingValidation::where('sales_closing_id', $closing->id)
            ->with('fruit')
            ->get();

        $hasPerluCek = $validations->where('status', 'perlu_cek')->isNotEmpty();

        if ($hasPerluCek) {
            return redirect()->route('tenant.closing.alasan', $closing->id)
                ->with('success', 'Closing disimpan. Ada selisih yang perlu diberikan alasan.');
        }

        return redirect()->route('tenant.dashboard')->with('success', 'Closing penjualan berhasil disimpan dan divalidasi.');
    }

    public function closingAlasan(SalesClosing $closing)
    {
        if ($closing->tenant_id !== auth()->user()->tenant_id) abort(403);

        $validations = WeighingValidation::where('sales_closing_id', $closing->id)
            ->where('status', 'perlu_cek')
            ->with('fruit')
            ->get();

        return view('tenant.closing.alasan', compact('closing', 'validations'));
    }

    public function storeClosingAlasan(Request $request, SalesClosing $closing)
    {
        if ($closing->tenant_id !== auth()->user()->tenant_id) abort(403);

        $request->validate([
            'alasan' => 'required|array',
            'alasan.*.alasan_selisih' => 'required|in:buah_busuk,salah_input_closing,extra_topping,lainnya',
            'alasan.*.catatan_alasan' => 'nullable|string',
        ]);

        foreach ($request->alasan as $validationId => $data) {
            WeighingValidation::where('id', $validationId)
                ->where('sales_closing_id', $closing->id)
                ->update([
                    'alasan_selisih' => $data['alasan_selisih'],
                    'catatan_alasan' => $data['catatan_alasan'] ?? null,
                ]);
        }

        return redirect()->route('tenant.dashboard')->with('success', 'Closing penjualan dan alasan selisih berhasil disimpan.');
    }

    public function createStockRequest()
    {
        $fruits = Fruit::all();
        return view('tenant.requests.create', compact('fruits'));
    }

    public function storeStockRequest(Request $request)
    {
        $request->validate([
            'untuk_tanggal' => 'required|date',
            'fruits' => 'required|array',
            'fruits.*' => 'numeric|min:0'
        ]);

        $hasRequest = false;
        foreach ($request->fruits as $fruit_id => $jumlah_kg) {
            if ($jumlah_kg > 0) {
                StockRequest::create([
                    'tenant_id' => auth()->user()->tenant_id,
                    'fruit_id' => $fruit_id,
                    'jumlah_kg' => $jumlah_kg,
                    'untuk_tanggal' => $request->untuk_tanggal
                ]);
                $hasRequest = true;
            }
        }

        if (!$hasRequest) {
            return back()->withErrors(['fruits' => 'Pilih minimal satu buah dengan jumlah > 0.']);
        }

        return redirect()->route('tenant.dashboard')->with('success', 'Request stok besok berhasil dikirim.');
    }
}

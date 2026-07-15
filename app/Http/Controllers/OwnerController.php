<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SalesClosing;
use App\Models\WeighingValidation;
use App\Models\WarehouseStock;
use App\Models\Shipment;
use App\Models\ClosingDetail;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;

class OwnerController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal', today()->toDateString());

        $warehouseStocks = WarehouseStock::with('fruit')->get();

        $salesPerTenant = SalesClosing::where('tanggal', $tanggal)
            ->with(['tenant', 'details'])
            ->get();

        $totalPendapatan = $salesPerTenant->sum('total_pendapatan');

        $totalCups = ClosingDetail::whereHas('salesClosing', fn($q) => $q->where('tanggal', $tanggal))
            ->sum('jumlah_cup');

        $shipmentsToday = Shipment::where('tanggal', $tanggal)->count();

        $topMenus = ClosingDetail::join('sales_closings', 'closing_details.sales_closing_id', '=', 'sales_closings.id')
            ->where('sales_closings.tanggal', '>=', now()->subDays(30)->toDateString())
            ->selectRaw('closing_details.menu_id, SUM(closing_details.jumlah_cup) as total_cups')
            ->groupBy('closing_details.menu_id')
            ->orderByDesc('total_cups')
            ->take(5)
            ->with('menu')
            ->get();

        $avgSelisihPerTenant = WeighingValidation::join('sales_closings', 'weighing_validations.sales_closing_id', '=', 'sales_closings.id')
            ->join('tenants', 'sales_closings.tenant_id', '=', 'tenants.id')
            ->selectRaw('tenants.id as tenant_id, tenants.nama as tenant_nama, AVG(ABS(weighing_validations.selisih_kg)) as avg_selisih, SUM(CASE WHEN weighing_validations.status = "perlu_cek" THEN 1 ELSE 0 END) as perlu_cek_count')
            ->groupBy('tenants.id', 'tenants.nama')
            ->get()
            ->map(fn($row) => [
                'tenant' => $row->tenant_nama,
                'avg_selisih' => $row->avg_selisih,
                'perlu_cek_count' => $row->perlu_cek_count,
            ]);

        $perluCek = WeighingValidation::with(['salesClosing.tenant', 'fruit'])
            ->where('status', 'perlu_cek')
            ->latest()
            ->take(10)
            ->get();

        $perluCekCount = WeighingValidation::where('status', 'perlu_cek')->count();

        $recentShipments = Shipment::with(['tenant', 'kurir', 'details.fruit'])
            ->latest()
            ->take(10)
            ->get();

        return view('owner.dashboard', compact(
            'tanggal',
            'warehouseStocks',
            'salesPerTenant',
            'totalPendapatan',
            'totalCups',
            'shipmentsToday',
            'topMenus',
            'avgSelisihPerTenant',
            'perluCek',
            'perluCekCount',
            'recentShipments'
        ));
    }
}

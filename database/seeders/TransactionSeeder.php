<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Fruit;
use App\Models\Menu;
use App\Models\NoonStockReport;
use App\Models\StockRequest;
use App\Services\ShipmentService;
use App\Services\ValidationService;
use App\Models\SalesClosing;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $shipmentService = app(ShipmentService::class);
        $validationService = app(ValidationService::class);

        $admin = User::where('role', 'admin_gudang')->first();
        $kurir = User::where('role', 'kurir')->first();
        $tenants = Tenant::all();
        $fruits = Fruit::all();
        $menus = Menu::with('recipes')->get();

        foreach ($tenants as $idx => $tenant) {
            $shipmentFruits = $fruits->random(rand(3, 5));
            $details = $shipmentFruits->map(fn($f) => [
                'fruit_id' => $f->id,
                'jumlah_kg' => rand(10, 30),
            ])->toArray();

            $shipment = $shipmentService->createShipment([
                'tenant_id' => $tenant->id,
                'kurir_id' => $kurir->id,
                'admin_id' => $admin->id,
                'tanggal' => now()->toDateString(),
                'jenis' => 'awal',
            ], $details);

            $shipmentService->approveShipment($shipment);

            NoonStockReport::create([
                'tenant_id' => $tenant->id,
                'tanggal' => now()->toDateString(),
                'status' => $idx < 3 ? 'aman' : 'kurang',
                'catatan' => $idx >= 3 ? 'Stok mulai menipis' : null,
            ]);

            $closingMenus = $menus->random(rand(2, $menus->count()));
            $totalPendapatan = 0;
            $closingDetails = [];

            foreach ($closingMenus as $menu) {
                $cups = rand(10, 60);
                $totalPendapatan += $menu->harga * $cups;
                $closingDetails[] = ['menu_id' => $menu->id, 'jumlah_cup' => $cups];
            }

            $closing = SalesClosing::create([
                'tenant_id' => $tenant->id,
                'tanggal' => now()->toDateString(),
                'total_pendapatan' => $totalPendapatan,
            ]);

            foreach ($closingDetails as $cd) {
                $closing->details()->create($cd);
            }

            $aktualStocks = [];
            foreach ($shipmentFruits as $fruit) {
                $tenantStock = \App\Models\TenantStock::where('tenant_id', $tenant->id)
                    ->where('fruit_id', $fruit->id)
                    ->first();
                $current = $tenantStock ? $tenantStock->jumlah_kg : 0;
                $variance = $idx === 0 ? rand(-2, 2) : rand(-8, 8);
                $aktualStocks[$fruit->id] = max(0, $current + $variance);
            }

            $validationService->calculateAndValidate($closing, $aktualStocks);
        }

        foreach ($tenants->take(3) as $tenant) {
            foreach ($fruits->random(2) as $fruit) {
                StockRequest::create([
                    'tenant_id' => $tenant->id,
                    'fruit_id' => $fruit->id,
                    'jumlah_kg' => rand(5, 20),
                    'untuk_tanggal' => now()->addDay()->toDateString(),
                    'status' => 'pending',
                ]);
            }
        }
    }
}

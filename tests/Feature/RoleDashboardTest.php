<?php

namespace Tests\Feature;

use App\Models\Fruit;
use App\Models\Menu;
use App\Models\Recipe;
use App\Models\SalesClosing;
use App\Models\Shipment;
use App\Models\ShipmentDetail;
use App\Models\StockRequest;
use App\Models\Tenant;
use App\Models\TenantStock;
use App\Models\User;
use App\Models\WarehouseStock;
use App\Models\WeighingValidation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_role_pages_render_with_historical_soft_deleted_fruit(): void
    {
        $tenant = Tenant::create(['nama' => 'Tenant Uji', 'lokasi' => 'Jakarta']);
        $admin = User::factory()->create(['role' => 'admin_gudang']);
        $courier = User::factory()->create(['role' => 'kurir']);
        $tenantUser = User::factory()->create(['role' => 'tenant', 'tenant_id' => $tenant->id]);
        $owner = User::factory()->create(['role' => 'owner']);

        $activeFruit = Fruit::create(['nama' => 'Mangga']);
        $archivedFruit = Fruit::create(['nama' => 'Apel']);
        WarehouseStock::create(['fruit_id' => $activeFruit->id, 'jumlah_kg' => 20]);
        WarehouseStock::create(['fruit_id' => $archivedFruit->id, 'jumlah_kg' => 20]);
        TenantStock::create(['tenant_id' => $tenant->id, 'fruit_id' => $activeFruit->id, 'jumlah_kg' => 5]);

        $menu = Menu::create(['nama_jus' => 'Jus Mangga', 'harga' => 15000]);
        Recipe::create(['menu_id' => $menu->id, 'fruit_id' => $activeFruit->id, 'gram_per_cup' => 200]);

        $shipment = Shipment::create([
            'tenant_id' => $tenant->id,
            'kurir_id' => $courier->id,
            'admin_id' => $admin->id,
            'tanggal' => today(),
            'jenis' => 'awal',
        ]);
        ShipmentDetail::create([
            'shipment_id' => $shipment->id,
            'fruit_id' => $archivedFruit->id,
            'jumlah_kg' => 5,
        ]);
        StockRequest::create([
            'tenant_id' => $tenant->id,
            'fruit_id' => $archivedFruit->id,
            'jumlah_kg' => 5,
            'untuk_tanggal' => today()->addDay(),
        ]);
        $closing = SalesClosing::create([
            'tenant_id' => $tenant->id,
            'tanggal' => today(),
            'total_pendapatan' => 15000,
        ]);
        WeighingValidation::create([
            'sales_closing_id' => $closing->id,
            'fruit_id' => $archivedFruit->id,
            'estimasi_kg' => 2,
            'aktual_kg' => 8,
            'selisih_kg' => 6,
            'status' => 'perlu_cek',
        ]);
        $archivedFruit->delete();

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/shipments/create')->assertOk();
        $this->actingAs($admin)->get('/admin/shipments')->assertOk();
        $this->actingAs($admin)->get('/admin/stock-requests')->assertOk();
        $this->actingAs($admin)->get('/admin/warehouse-stock')->assertOk();
        $this->actingAs($admin)->get('/admin/fruits')->assertOk();
        $this->actingAs($admin)->get('/admin/tenants')->assertOk();
        $this->actingAs($admin)->get('/admin/menus')->assertOk();
        $this->actingAs($courier)->get('/kurir/dashboard')->assertOk();
        $this->actingAs($courier)->get('/kurir/shipments/'.$shipment->id.'/upload')->assertOk();
        $this->actingAs($tenantUser)->get('/tenant/dashboard')->assertOk();
        $this->actingAs($tenantUser)->get('/tenant/noon-report')->assertOk();
        $this->actingAs($tenantUser)->get('/tenant/closing')->assertOk();
        $this->actingAs($tenantUser)->get('/tenant/closing/'.$closing->id.'/alasan')->assertOk();
        $this->actingAs($tenantUser)->get('/tenant/request-stok')->assertOk();
        $this->actingAs($owner)->get('/owner/dashboard')->assertOk();
    }
}

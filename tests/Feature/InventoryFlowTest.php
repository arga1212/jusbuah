<?php

namespace Tests\Feature;

use App\Models\Fruit;
use App\Models\Tenant;
use App\Models\TenantStock;
use App\Models\User;
use App\Models\WarehouseStock;
use App\Services\ShipmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_creating_a_fruit_records_its_initial_warehouse_stock(): void
    {
        $admin = User::factory()->create(['role' => 'admin_gudang']);

        $this->actingAs($admin)
            ->post('/admin/fruits', [
                'nama' => 'Pisang',
                'satuan' => 'kg',
                'stok_awal_kg' => 50,
            ])
            ->assertRedirect('/admin/fruits');

        $fruit = Fruit::where('nama', 'Pisang')->firstOrFail();

        $this->assertDatabaseHas('warehouse_stocks', [
            'fruit_id' => $fruit->id,
            'jumlah_kg' => 50,
        ]);
    }

    public function test_warehouse_stock_is_deducted_only_after_a_shipment_is_approved(): void
    {
        $admin = User::factory()->create(['role' => 'admin_gudang']);
        $courier = User::factory()->create(['role' => 'kurir']);
        $tenant = Tenant::create(['nama' => 'Tenant Uji', 'lokasi' => 'Jakarta']);
        $fruit = Fruit::create(['nama' => 'Mangga']);
        WarehouseStock::create(['fruit_id' => $fruit->id, 'jumlah_kg' => 10]);

        $service = app(ShipmentService::class);
        $shipment = $service->createShipment([
            'tenant_id' => $tenant->id,
            'kurir_id' => $courier->id,
            'admin_id' => $admin->id,
            'tanggal' => today(),
            'jenis' => 'awal',
        ], [[
            'fruit_id' => $fruit->id,
            'jumlah_kg' => 4,
        ]]);

        $this->assertSame(10.0, (float) WarehouseStock::firstOrFail()->jumlah_kg);

        $service->approveShipment($shipment);

        $this->assertSame(6.0, (float) WarehouseStock::firstOrFail()->jumlah_kg);
        $this->assertSame(4.0, (float) TenantStock::firstOrFail()->jumlah_kg);
    }

    public function test_restock_adds_to_the_current_warehouse_stock(): void
    {
        $admin = User::factory()->create(['role' => 'admin_gudang']);
        $fruit = Fruit::create(['nama' => 'Jeruk']);
        WarehouseStock::create(['fruit_id' => $fruit->id, 'jumlah_kg' => 50]);

        $this->actingAs($admin)
            ->post('/admin/warehouse-stock', [
                'fruit_id' => $fruit->id,
                'mode' => 'tambah',
                'jumlah_kg' => 20,
            ])
            ->assertRedirect('/admin/warehouse-stock');

        $this->assertSame(70.0, (float) WarehouseStock::firstOrFail()->jumlah_kg);
    }

    public function test_admin_creates_a_tenant_together_with_its_staff_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin_gudang']);

        $this->actingAs($admin)
            ->post('/admin/tenants', [
                'nama' => 'Jus Nusantara',
                'lokasi' => 'Bandung',
                'staff_name' => 'Siti Tenant',
                'email' => 'siti@nusantara.test',
                'password' => 'rahasia-tenant',
            ])
            ->assertRedirect('/admin/tenants');

        $tenant = Tenant::where('nama', 'Jus Nusantara')->firstOrFail();

        $this->assertDatabaseHas('users', [
            'name' => 'Siti Tenant',
            'email' => 'siti@nusantara.test',
            'role' => 'tenant',
            'tenant_id' => $tenant->id,
        ]);
    }

    public function test_admin_can_complete_an_approved_shipment(): void
    {
        $admin = User::factory()->create(['role' => 'admin_gudang']);
        $courier = User::factory()->create(['role' => 'kurir']);
        $tenant = Tenant::create(['nama' => 'Tenant Selesai', 'lokasi' => 'Jakarta']);
        $fruit = Fruit::create(['nama' => 'Naga']);
        WarehouseStock::create(['fruit_id' => $fruit->id, 'jumlah_kg' => 10]);

        $shipment = app(ShipmentService::class)->createShipment([
            'tenant_id' => $tenant->id,
            'kurir_id' => $courier->id,
            'admin_id' => $admin->id,
            'tanggal' => today(),
            'jenis' => 'awal',
        ], [['fruit_id' => $fruit->id, 'jumlah_kg' => 2]]);
        app(ShipmentService::class)->approveShipment($shipment);

        $this->actingAs($admin)
            ->patch('/admin/shipments/'.$shipment->id.'/complete')
            ->assertRedirect();

        $this->assertSame('selesai', $shipment->fresh()->status);
    }

    public function test_tenant_without_received_stock_cannot_open_closing(): void
    {
        $tenant = Tenant::create(['nama' => 'Tenant Tanpa Stok', 'lokasi' => 'Bogor']);
        $tenantUser = User::factory()->create(['role' => 'tenant', 'tenant_id' => $tenant->id]);

        $this->actingAs($tenantUser)
            ->get('/tenant/closing')
            ->assertRedirect('/tenant/dashboard')
            ->assertSessionHas('error');
    }
}

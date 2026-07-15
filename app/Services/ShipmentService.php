<?php

namespace App\Services;

use App\Models\Shipment;
use App\Models\WarehouseStock;
use App\Models\TenantStock;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

class ShipmentService
{
    public function createShipment(array $data, array $details)
    {
        return DB::transaction(function () use ($data, $details) {
            $shipment = Shipment::create($data);

            foreach ($details as $detail) {
                $shipment->details()->create([
                    'fruit_id' => $detail['fruit_id'],
                    'jumlah_kg' => $detail['jumlah_kg'],
                ]);
            }

            return $shipment;
        });
    }

    public function approveShipment(Shipment $shipment)
    {
        return DB::transaction(function () use ($shipment) {
            foreach ($shipment->details as $detail) {
                $warehouseStock = WarehouseStock::where('fruit_id', $detail->fruit_id)
                    ->lockForUpdate()
                    ->first();

                if (!$warehouseStock || $warehouseStock->jumlah_kg < $detail->jumlah_kg) {
                    throw ValidationException::withMessages([
                        'shipment' => 'Stok gudang tidak mencukupi untuk menyetujui pengiriman ini.',
                    ]);
                }
            }

            $shipment->update([
                'status' => 'approved',
                'approved_at' => now(),
            ]);

            foreach ($shipment->details as $detail) {
                $tenantStock = TenantStock::firstOrCreate(
                    [
                        'tenant_id' => $shipment->tenant_id,
                        'fruit_id' => $detail->fruit_id
                    ],
                    ['jumlah_kg' => 0]
                );
                
                $tenantStock->increment('jumlah_kg', $detail->jumlah_kg);
                WarehouseStock::where('fruit_id', $detail->fruit_id)
                    ->decrement('jumlah_kg', $detail->jumlah_kg);
            }

            return $shipment;
        });
    }

    public function rejectShipment(Shipment $shipment, string $alasan)
    {
        return DB::transaction(function () use ($shipment, $alasan) {
            $shipment->update([
                'status' => 'rejected',
                'alasan_reject' => $alasan
            ]);

            return $shipment;
        });
    }
}

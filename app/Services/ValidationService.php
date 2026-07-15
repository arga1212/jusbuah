<?php

namespace App\Services;

use App\Models\SalesClosing;
use App\Models\Recipe;
use App\Models\WeighingValidation;
use App\Models\TenantStock;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ValidationService
{
    public function calculateAndValidate(SalesClosing $closing, array $aktualStocks)
    {
        // 1. Calculate estimated fruit usage based on closing details (cups sold) and recipes
        $estimatedUsage = [];
        
        foreach ($closing->details as $detail) {
            $recipes = Recipe::where('menu_id', $detail->menu_id)->get();
            foreach ($recipes as $recipe) {
                $fruitId = $recipe->fruit_id;
                $kgUsed = ($detail->jumlah_cup * $recipe->gram_per_cup) / 1000;
                
                if (!isset($estimatedUsage[$fruitId])) {
                    $estimatedUsage[$fruitId] = 0;
                }
                $estimatedUsage[$fruitId] += $kgUsed;
            }
        }

        // 2. Compare with actual stocks
        return DB::transaction(function () use ($closing, $estimatedUsage, $aktualStocks) {
            foreach ($aktualStocks as $fruitId => $aktualKg) {
                $estimasiKg = $estimatedUsage[$fruitId] ?? 0;
                
                // sisa teoritis = stok awal - estimasi penggunaan
                // Tapi kita hanya minta selisih pemakaian:
                // pemakaian riil = stok awal - sisa aktual
                // selisih = estimasi penggunaan - pemakaian riil
                // Atau simplenya, bisa kita record estimasinya dan biarkan tenant update alasannya jika perlu
                
                $tenantStock = TenantStock::where('tenant_id', $closing->tenant_id)
                                        ->where('fruit_id', $fruitId)
                                        ->first();
                if (!$tenantStock) {
                    throw ValidationException::withMessages([
                        'aktual_stocks' => 'Stok awal tenant tidak ditemukan untuk salah satu buah yang ditimbang.',
                    ]);
                }

                $stokAwal = $tenantStock->jumlah_kg;
                
                $pemakaianRiil = $stokAwal - $aktualKg;
                $selisihKg = $estimasiKg - $pemakaianRiil;
                
                $threshold = config('monitoring.selisih_threshold_kg', 5);
                $status = abs($selisihKg) > $threshold ? 'perlu_cek' : 'ok';
                
                WeighingValidation::create([
                    'sales_closing_id' => $closing->id,
                    'fruit_id' => $fruitId,
                    'estimasi_kg' => $estimasiKg,
                    'aktual_kg' => $aktualKg,
                    'selisih_kg' => $selisihKg,
                    'status' => $status
                ]);

                // Update the real stock in DB based on actual weighing
                $tenantStock->update(['jumlah_kg' => $aktualKg]);
            }
        });
    }
}

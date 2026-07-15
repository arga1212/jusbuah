<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeighingValidation extends Model
{
    use HasFactory;

    protected $fillable = [
        'sales_closing_id', 'fruit_id', 'estimasi_kg', 'aktual_kg', 
        'selisih_kg', 'alasan_selisih', 'catatan_alasan', 'status'
    ];

    public function salesClosing(): BelongsTo
    {
        return $this->belongsTo(SalesClosing::class);
    }

    public function fruit(): BelongsTo
    {
        return $this->belongsTo(Fruit::class)->withTrashed();
    }
}

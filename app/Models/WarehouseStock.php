<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WarehouseStock extends Model
{
    use HasFactory;

    protected $fillable = ['fruit_id', 'jumlah_kg'];

    public function fruit(): BelongsTo
    {
        return $this->belongsTo(Fruit::class)->withTrashed();
    }
}

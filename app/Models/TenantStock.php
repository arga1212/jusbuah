<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantStock extends Model
{
    use HasFactory;

    protected $fillable = ['tenant_id', 'fruit_id', 'jumlah_kg'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class)->withTrashed();
    }

    public function fruit(): BelongsTo
    {
        return $this->belongsTo(Fruit::class)->withTrashed();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalesClosing extends Model
{
    use HasFactory;

    protected $fillable = ['tenant_id', 'tanggal', 'total_pendapatan'];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class)->withTrashed();
    }

    public function details(): HasMany
    {
        return $this->hasMany(ClosingDetail::class);
    }

    public function weighingValidations(): HasMany
    {
        return $this->hasMany(WeighingValidation::class);
    }
}

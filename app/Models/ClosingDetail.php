<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClosingDetail extends Model
{
    use HasFactory;

    protected $fillable = ['sales_closing_id', 'menu_id', 'jumlah_cup'];

    public function salesClosing(): BelongsTo
    {
        return $this->belongsTo(SalesClosing::class);
    }

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class)->withTrashed();
    }
}

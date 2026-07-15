<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = ['menu_id', 'fruit_id', 'gram_per_cup'];

    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class)->withTrashed();
    }

    public function fruit(): BelongsTo
    {
        return $this->belongsTo(Fruit::class)->withTrashed();
    }
}

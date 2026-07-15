<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Fruit extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['nama', 'satuan'];

    public function warehouseStock()
    {
        return $this->hasOne(WarehouseStock::class);
    }

    public function recipes()
    {
        return $this->hasMany(Recipe::class);
    }
}

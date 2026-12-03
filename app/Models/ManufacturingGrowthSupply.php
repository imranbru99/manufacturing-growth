<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingGrowthSupply extends Model
{
    protected $table = 'b0195_supply';

    protected $fillable = ['item_name', 'pack_qty', 'last_cost', 'preferred', 'warehouse_name', 'tax_number'];

    protected $casts = ['last_cost' => 'decimal:2', 'preferred' => 'boolean'];
}

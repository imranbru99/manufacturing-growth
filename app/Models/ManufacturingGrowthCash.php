<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingGrowthCash extends Model
{
    protected $table = 'b0195_cash';

    protected $fillable = ['payer_name', 'issued_on', 'paid_amount', 'reference_code', 'chase_on', 'approved_flag'];

    protected $casts = ['issued_on' => 'date', 'paid_amount' => 'decimal:2', 'chase_on' => 'date', 'approved_flag' => 'boolean'];
}

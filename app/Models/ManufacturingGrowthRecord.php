<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingGrowthRecord extends Model
{
    protected $table = 'b0195_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'reference_code', 'money_amount', 'source_name'];

    protected $casts = ['money_amount' => 'decimal:2'];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingGrowthDiary extends Model
{
    protected $table = 'b0195_diary';

    protected $fillable = ['owner_name', 'follow_up_on', 'severity', 'attachment_ref', 'minutes_spent', 'happened_on'];

    protected $casts = ['follow_up_on' => 'date', 'happened_on' => 'date'];
}

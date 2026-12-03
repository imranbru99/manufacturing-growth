<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingGrowthCrew extends Model
{
    protected $table = 'b0195_crew';

    protected $fillable = ['role_title', 'shift_name', 'skill_name', 'review_on', 'crew_note', 'language_name'];

    protected $casts = ['review_on' => 'date'];
}

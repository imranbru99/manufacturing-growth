<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManufacturingGrowthParty extends Model
{
    protected $table = 'b0195_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'owner_name', 'location_name', 'sequence_no'];

    protected $casts = [];
}

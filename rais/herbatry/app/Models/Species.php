<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Species extends Model
{
    protected $fillable = [
        'gbif_key',
        'scientific_name',
        'common_name',
        'family',
        'genus',
    ];

    public function plantSpots()
    {
        return $this->hasMany(PlantSpot::class);
    }
}
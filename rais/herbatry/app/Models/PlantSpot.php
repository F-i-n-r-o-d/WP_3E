<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlantSpot extends Model
{
    protected $fillable = ['user_id', 'species_id', 'latitude', 'longitude', 'photo_path'];

    protected function casts(): array
    {
        return [
            'latitude'  => 'float',
            'longitude' => 'float',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function species()
    {
        return $this->belongsTo(Species::class);
    }

    public function discoveries()
    {
        return $this->hasMany(Discovery::class);
    }
}

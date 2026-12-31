<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Discovery extends Model
{
    protected $fillable = ['user_id', 'plant_spot_id', 'photo_path', 'comment'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plantSpot()
    {
        return $this->belongsTo(PlantSpot::class);
    }
}
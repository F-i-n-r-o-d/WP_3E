<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inspection extends Model
{
    protected $fillable = ['inspected_at', 'station', 'result', 'valid_until', 'mileage', 'price', 'note'];

    protected $casts = [
        'inspected_at' => 'date',
        'valid_until' => 'date',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function defects()
    {
        return $this->hasMany(Defect::class);
    }
}
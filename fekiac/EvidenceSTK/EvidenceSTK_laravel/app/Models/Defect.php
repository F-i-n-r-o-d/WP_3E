<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Defect extends Model
{
    protected $fillable = ['description', 'severity', 'fixed', 'fixed_at'];

    protected $casts = [
        'fixed' => 'boolean',
        'fixed_at' => 'date',
    ];

    public function inspection()
    {
        return $this->belongsTo(Inspection::class);
    }
}

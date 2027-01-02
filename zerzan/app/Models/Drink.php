<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Drink extends Model
{
    public const TYPES = ['Káva', 'Čaj', 'Pivo', 'Víno', 'Destilát', 'Koktejl', 'Nealko', 'Jiné'];

    protected $fillable = ['user_id', 'name', 'type', 'rating', 'tasted_at', 'note'];

    protected $casts = ['tasted_at' => 'date'];
}

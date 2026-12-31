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

    // Data pro mapu. Očekává načtené vztahy species a user; discoveries_count / logged_by_me jsou volitelné.
    public function toApiArray(): array
    {
        return [
            'id'          => $this->id,
            'latitude'    => $this->latitude,
            'longitude'   => $this->longitude,
            'photo_url'   => $this->photo_path ? '/storage/'.ltrim($this->photo_path, '/') : null,
            'author'      => $this->user?->name ?? 'Neznámý uživatel',
            'created_at'  => $this->created_at?->format('j. n. Y'),
            'is_owner'    => $this->user_id === auth()->id(),
            'logs_count'  => (int) ($this->discoveries_count ?? 0),
            'logged_by_me' => (bool) ($this->logged_by_me ?? false),
            'species'     => [
                'gbif_key'        => $this->species?->gbif_key,
                'common_name'     => $this->species?->common_name,
                'scientific_name' => $this->species?->scientific_name,
                'family'          => $this->species?->family,
                'genus'           => $this->species?->genus,
            ],
        ];
    }
}

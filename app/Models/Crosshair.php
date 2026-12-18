<?php

namespace App\Models;

use Database\Factories\CrosshairFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A crosshair saved by a user.
 *
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $game cs2, val, ow or custom
 * @property array<string, int|float|string> $settings the game's form values, as the crosshair page shows them
 * @property string|null $code the game's share code it was loaded from, if the game has one
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'game', 'settings', 'code'])]
class Crosshair extends Model
{
    /** @use HasFactory<CrosshairFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'settings' => 'array',
        ];
    }

    /**
     * The user who saved the crosshair.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

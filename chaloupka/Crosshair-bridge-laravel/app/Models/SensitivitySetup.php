<?php

namespace App\Models;

use Database\Factories\SensitivitySetupFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A mouse sensitivity saved by a user, converted to the other games on the sensitivity page.
 *
 * @property int $id
 * @property int $user_id
 * @property string $name
 * @property string $source_game cs2, val, ow, apex, cod, r6 or fn
 * @property float $sens the sensitivity in the source game
 * @property int $dpi the mouse DPI
 * @property int|null $target_dpi a new mouse DPI to convert to, or null to keep the same DPI
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'source_game', 'sens', 'dpi', 'target_dpi'])]
class SensitivitySetup extends Model
{
    /** @use HasFactory<SensitivitySetupFactory> */
    use HasFactory;

    /**
     * The games of the sensitivity page, the same ids as SENS_ORDER in lib/sensitivity/sens.ts.
     */
    public const GAMES = ['cs2', 'val', 'ow', 'apex', 'cod', 'r6', 'fn'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sens' => 'float',
            'dpi' => 'integer',
            'target_dpi' => 'integer',
        ];
    }

    /**
     * The user who saved the setup.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

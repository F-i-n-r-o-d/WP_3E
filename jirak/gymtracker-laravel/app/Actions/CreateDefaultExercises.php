<?php

namespace App\Actions;

use App\Enums\MuscleGroup;
use App\Models\User;

/**
 * FP4 – naplní uživateli výchozí seznam cviků.
 * Volá se po registraci (listener) a ze seederu.
 */
class CreateDefaultExercises
{
    /** @var array<int, array{0: string, 1: MuscleGroup, 2: string}> */
    public const CATALOG = [
        ['Bench press', MuscleGroup::Chest, 'Tlak s velkou činkou vleže na rovné lavici.'],
        ['Bench press na šikmé lavici', MuscleGroup::Chest, 'Tlak s činkou na lavici se sklonem 30–45° hlavou nahoru, důraz na horní část hrudníku.'],
        ['Tlaky s jednoručkami', MuscleGroup::Chest, 'Tlak s jednoručkami vleže na rovné lavici.'],
        ['Rozpažování na kladkách', MuscleGroup::Chest, 'Stahování kladek před tělem s mírně pokrčenými lokty.'],
        ['Kliky na bradlech', MuscleGroup::Chest, 'Spouštění a vytlačování těla na bradlech s mírným předklonem.'],

        ['Mrtvý tah', MuscleGroup::Back, 'Zvedání velké činky ze země do vzpřímeného stoje s rovnými zády.'],
        ['Shyby', MuscleGroup::Back, 'Přítahy na hrazdě nadhmatem, brada nad hrazdu.'],
        ['Přítahy velké činky v předklonu', MuscleGroup::Back, 'Přitahování činky k břichu v předklonu s rovnými zády.'],
        ['Stahování horní kladky', MuscleGroup::Back, 'Stahování tyče k hornímu okraji hrudníku vsedě.'],
        ['Veslování na spodní kladce', MuscleGroup::Back, 'Přitahování madla k břichu vsedě, lopatky k sobě.'],

        ['Tlaky nad hlavu', MuscleGroup::Shoulders, 'Tlak velké činky ve stoje z ramen nad hlavu (military press).'],
        ['Upažování s jednoručkami', MuscleGroup::Shoulders, 'Zvedání jednoruček do stran do výše ramen.'],
        ['Face pull', MuscleGroup::Shoulders, 'Přitahování lana z horní kladky k obličeji, zadní delty.'],

        ['Bicepsový zdvih s velkou činkou', MuscleGroup::Biceps, 'Ohýbání paží s činkou ve stoje, lokty u těla.'],
        ['Kladivový zdvih', MuscleGroup::Biceps, 'Bicepsový zdvih s jednoručkami v neutrálním úchopu.'],

        ['Stahování kladky na triceps', MuscleGroup::Triceps, 'Propínání loktů na horní kladce s lanem nebo tyčí.'],
        ['Francouzský tlak', MuscleGroup::Triceps, 'Spouštění EZ činky za hlavu vleže a propnutí loktů.'],

        ['Dřep', MuscleGroup::Legs, 'Dřep s velkou činkou na zádech, stehna alespoň do vodorovné polohy.'],
        ['Leg press', MuscleGroup::Legs, 'Tlak nohama na stroji vsedě.'],
        ['Rumunský mrtvý tah', MuscleGroup::Legs, 'Předklon s činkou s téměř propnutými koleny, zadní strana stehen.'],
        ['Výpady', MuscleGroup::Legs, 'Výkroky vpřed s jednoručkami, střídání nohou.'],
        ['Výpony na lýtka', MuscleGroup::Legs, 'Zvedání na špičky ve stoje se zátěží.'],

        ['Hip thrust', MuscleGroup::Glutes, 'Zvedání pánve s činkou, záda opřená o lavici.'],

        ['Plank', MuscleGroup::Core, 'Výdrž v podporu na předloktích; opakování = sekundy.'],
        ['Zvedání nohou ve visu', MuscleGroup::Core, 'Přitahování nohou k hrudníku ve visu na hrazdě.'],
    ];

    public function __invoke(User $user): void
    {
        $now = now();

        $user->exercises()->insert(array_map(fn (array $row) => [
            'user_id' => $user->id,
            'name' => $row[0],
            'muscle_group' => $row[1]->value,
            'description' => $row[2],
            'created_at' => $now,
            'updated_at' => $now,
        ], self::CATALOG));
    }
}

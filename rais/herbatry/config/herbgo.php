<?php

return [
    // true = rostlinu lze přidat / zalogovat jen tam, kde uživatel fyzicky stojí (podle GPS).
    // Pro vývoj na počítači bez GPS nastav v .env HERBGO_REQUIRE_NEARBY=false
    'require_nearby' => (bool) env('HERBGO_REQUIRE_NEARBY', true),

    // Největší povolená nepřesnost GPS (v metrech) při přidání nebo zalogování
    'max_accuracy_m' => (int) env('HERBGO_MAX_ACCURACY', 100),

    // Do jaké vzdálenosti (v metrech) od rostliny ji lze zalogovat
    'log_radius_m' => (int) env('HERBGO_LOG_RADIUS', 50),
];

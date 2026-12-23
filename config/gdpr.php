<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Conservation des données personnelles
    |--------------------------------------------------------------------------
    |
    | Les factures sont conservées (obligation légale, en principe 10 ans).
    | Les candidatures et les compteurs de lecture peuvent être purgés via
    | `php artisan gdpr:prune` (simulation par défaut, `--force` pour supprimer).
    |
    */

    'employment_retention_days' => (int) env('GDPR_EMPLOYMENT_RETENTION_DAYS', 730),

    'reading_stats_retention_days' => (int) env('GDPR_READING_STATS_RETENTION_DAYS', 365),

];

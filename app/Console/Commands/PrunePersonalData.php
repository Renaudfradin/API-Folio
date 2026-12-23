<?php

namespace App\Console\Commands;

use App\Models\ArticleReadingStat;
use App\Models\Employment;
use Illuminate\Console\Command;

class PrunePersonalData extends Command
{
    protected $signature = 'gdpr:prune {--force : Supprime réellement les enregistrements expirés}';

    protected $description = 'Purge les candidatures et statistiques de lecture au-delà de la durée de conservation';

    public function handle(): int
    {
        $employmentDays = (int) config('gdpr.employment_retention_days', 730);
        $readingDays = (int) config('gdpr.reading_stats_retention_days', 365);
        $force = (bool) $this->option('force');

        $employments = Employment::query()
            ->where('created_at', '<', now()->subDays($employmentDays));

        $readingStats = ArticleReadingStat::query()
            ->where(function ($query) use ($readingDays): void {
                $cutoff = now()->subDays($readingDays);

                $query->where(function ($inner) use ($cutoff): void {
                    $inner->whereNotNull('last_read_at')
                        ->where('last_read_at', '<', $cutoff);
                })->orWhere(function ($inner) use ($cutoff): void {
                    $inner->whereNull('last_read_at')
                        ->whereNotNull('last_viewed_at')
                        ->where('last_viewed_at', '<', $cutoff);
                })->orWhere(function ($inner) use ($cutoff): void {
                    $inner->whereNull('last_read_at')
                        ->whereNull('last_viewed_at')
                        ->where('updated_at', '<', $cutoff);
                });
            });

        $employmentCount = (clone $employments)->count();
        $readingCount = (clone $readingStats)->count();

        $this->info("Candidatures expirées (> {$employmentDays} j) : {$employmentCount}");
        $this->info("Statistiques de lecture expirées (> {$readingDays} j) : {$readingCount}");
        $this->comment('Les factures ne sont pas purgées (conservation légale).');

        if (! $force) {
            $this->comment('Simulation uniquement. Relancer avec --force pour supprimer.');

            return self::SUCCESS;
        }

        $employments->delete();
        $readingStats->delete();

        $this->info('Purge terminée.');

        return self::SUCCESS;
    }
}

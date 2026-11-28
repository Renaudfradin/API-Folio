<?php

namespace App\Filament\Resources\Articles\Schemas;

use App\Filament\Content\ContentBlocks;
use App\Models\Article;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ArticleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                TextEntry::make('title')
                    ->label('Titre'),
                TextEntry::make('slug')
                    ->label('Slug'),
                TextEntry::make('category.name')
                    ->label('Catégorie'),
                ContentBlocks::entry(),
                ImageEntry::make('image')
                    ->label('Image de l\'article')
                    ->disk('scaleway')
                    ->placeholder('-')
                    ->columnSpan(2),
                TextEntry::make('views_count')
                    ->label('Vues')
                    ->state(fn (Article $record): int => (int) $record->readingStats->sum('views_count')),
                TextEntry::make('reads_count')
                    ->label('Lectures')
                    ->state(fn (Article $record): int => (int) $record->readingStats->sum('reads_count')),
                TextEntry::make('last_viewed_at')
                    ->label('Dernière vue')
                    ->state(fn (Article $record) => $record->readingStats->max('last_viewed_at'))
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('last_read_at')
                    ->label('Dernière lecture')
                    ->state(fn (Article $record) => $record->readingStats->max('last_read_at'))
                    ->dateTime()
                    ->placeholder('-'),
                RepeatableEntry::make('reading_stats')
                    ->label('Lectures par langue')
                    ->state(fn (Article $record): array => $record->readingStats
                        ->map(fn ($stat): array => [
                            'locale' => Article::LOCALE_LABELS[$stat->locale] ?? $stat->locale,
                            'views_count' => $stat->views_count,
                            'reads_count' => $stat->reads_count,
                            'last_viewed_at' => $stat->last_viewed_at,
                            'last_read_at' => $stat->last_read_at,
                        ])
                        ->all())
                    ->schema([
                        TextEntry::make('locale')
                            ->label('Langue'),
                        TextEntry::make('views_count')
                            ->label('Vues'),
                        TextEntry::make('reads_count')
                            ->label('Lectures'),
                        TextEntry::make('last_viewed_at')
                            ->label('Dernière vue')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('last_read_at')
                            ->label('Dernière lecture')
                            ->dateTime()
                            ->placeholder('-'),
                    ])
                    ->visible(fn (Article $record): bool => $record->readingStats->isNotEmpty())
                    ->columns(2)
                    ->columnSpanFull(),
                IconEntry::make('active')
                    ->label('Actif')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->label('Créé le')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->label('Modifié le')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}

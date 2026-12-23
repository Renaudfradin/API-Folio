<?php

namespace App\Filament\Resources\Articles\Schemas;

use App\Filament\Content\ContentBlocks;
use App\Models\Article;
use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Placeholder::make('translation_progress')
                    ->hiddenLabel()
                    ->content('Le service choisi traduit l’article à partir du français. Reste sur cette page : le résultat s’affichera ici.')
                    ->visible(fn (mixed $livewire): bool => is_object($livewire) && filled($livewire->translationAgentId ?? null))
                    ->columnSpanFull(),
                TextInput::make('title')
                    ->label('Titre')
                    ->live(onBlur: true)
                    ->helperText(function (mixed $livewire): ?string {
                        $locale = is_object($livewire) ? ($livewire->activeLocale ?? null) : null;

                        if (! is_string($locale) || $locale === Article::DEFAULT_LOCALE) {
                            return null;
                        }

                        return 'Les blocs français restent affichés. Le bouton Traduire les passe dans les autres langues.';
                    })
                    ->afterStateUpdated(function (Set $set, ?string $state, mixed $livewire): void {
                        $locale = is_object($livewire) ? ($livewire->activeLocale ?? null) : null;

                        if ($locale !== Article::DEFAULT_LOCALE) {
                            return;
                        }

                        $set('slug', Str::slug((string) $state));
                    })
                    ->required(),
                TextInput::make('slug')
                    ->label('Slug')
                    ->required(),
                Select::make('category_id')
                    ->label('Catégorie')
                    ->options(Category::query()->pluck('name', 'id'))
                    ->searchable()
                    ->required(),
                ContentBlocks::builder('articles'),
                FileUpload::make('image')
                    ->label('Image de l\'article')
                    ->disk('scaleway')
                    ->directory('articles')
                    ->visibility('public')
                    ->image()
                    ->acceptedFileTypes([
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                        'image/gif',
                        'image/avif',
                    ])
                    ->maxSize(5120)
                    ->columnSpanFull(),
                Toggle::make('active')
                    ->label('Actif')
                    ->onColor('success')
                    ->offColor('danger')
                    ->inline(false)
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}

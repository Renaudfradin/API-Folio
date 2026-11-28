<?php

namespace App\Filament\Resources\Blocks\Tables;

use App\Filament\Content\ContentBlocks;
use App\Models\Block;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BlocksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Titre')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('slug')
                    ->label('Slug')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('content')
                    ->label('Contenu')
                    ->state(fn (Block $record): string => ContentBlocks::plainText($record->content))
                    ->limit(50)
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        $pattern = '%'.$search.'%';

                        if ($query->getConnection()->getDriverName() === 'pgsql') {
                            return $query->whereRaw('content::text ilike ?', [$pattern]);
                        }

                        return $query->where('content', 'like', $pattern);
                    }),
                IconColumn::make('active')
                    ->label('Actif')
                    ->boolean(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),

            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

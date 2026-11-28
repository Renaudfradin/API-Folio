<?php

namespace App\Filament\Resources\Blocks\Schemas;

use App\Filament\Content\ContentBlocks;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BlockInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title')
                    ->label('Titre'),
                TextEntry::make('slug')
                    ->label('Slug'),
                ContentBlocks::entry(),
                IconEntry::make('active')
                    ->label('Actif')
                    ->boolean(),
            ]);
    }
}

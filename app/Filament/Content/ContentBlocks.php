<?php

namespace App\Filament\Content;

use App\Support\HtmlContentSanitizer;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\View;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Throwable;

class ContentBlocks
{
    public static function builder(string $directory): Builder
    {
        return Builder::make('content')
            ->label('Contenu')
            ->blocks(self::blocks($directory))
            ->blockIcons()
            ->required()
            ->columnSpanFull();
    }

    public static function entry(): RepeatableEntry
    {
        return RepeatableEntry::make('content')
            ->label('Contenu')
            ->schema([
                TextEntry::make('type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'heading' => 'Titre',
                        'paragraph' => 'Paragraphe',
                        'image' => 'Image',
                        'file' => 'Fichier',
                        'text' => 'Texte',
                        default => $state ?? '-',
                    }),
                TextEntry::make('data.level')
                    ->label('Niveau')
                    ->visible(fn (Get $get): bool => $get('type') === 'heading')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'h2' => 'Titre 2',
                        'h3' => 'Titre 3',
                        'h4' => 'Titre 4',
                        default => $state ?? '-',
                    }),
                TextEntry::make('data.content')
                    ->label('Contenu')
                    ->weight(fn (Get $get): ?FontWeight => $get('type') === 'heading'
                        ? FontWeight::Bold
                        : null)
                    ->html(fn (Get $get): bool => $get('type') === 'paragraph')
                    ->formatStateUsing(fn (?string $state, Get $get): ?string => $get('type') === 'paragraph'
                        ? HtmlContentSanitizer::sanitize($state)
                        : $state)
                    ->prose(fn (Get $get): bool => $get('type') === 'paragraph')
                    ->visible(fn (Get $get): bool => in_array($get('type'), ['heading', 'paragraph', 'text'], true))
                    ->columnSpanFull(),
                TextEntry::make('data.url')
                    ->hiddenLabel()
                    ->html()
                    ->formatStateUsing(function (?string $state): string {
                        if (self::matchesPreview($state, 'pdf')) {
                            return '';
                        }

                        $url = self::publicUrl($state);

                        if (blank($url)) {
                            return '';
                        }

                        if (self::matchesPreview($state, 'image')) {
                            return '<img src="'.e($url).'" alt="Aperçu" class="max-h-80 rounded-xl object-contain">';
                        }

                        return '<a href="'.e($url).'" target="_blank" rel="noopener noreferrer">'.e(basename((string) $state)).'</a>';
                    })
                    ->visible(fn (Get $get): bool => $get('type') === 'image' || ($get('type') === 'file' && ! self::matchesPreview($get('data.url'), 'pdf')))
                    ->columnSpanFull(),
                self::preview('pdf', 'data.url')
                    ->visible(fn (Get $get): bool => $get('type') === 'file' && self::matchesPreview($get('data.url'), 'pdf')),
                TextEntry::make('data.alt')
                    ->label('Texte alternatif')
                    ->visible(fn (Get $get): bool => $get('type') === 'image'),
                TextEntry::make('data.label')
                    ->label('Libellé')
                    ->visible(fn (Get $get): bool => $get('type') === 'file'),
            ])
            ->columns(2)
            ->columnSpanFull();
    }

    public static function plainText(mixed $content): string
    {
        if (! is_array($content)) {
            return trim(strip_tags((string) $content));
        }

        $parts = [];

        foreach ($content as $block) {
            if (! is_array($block)) {
                continue;
            }

            $data = is_array($block['data'] ?? null) ? $block['data'] : [];
            $text = match ($block['type'] ?? null) {
                'heading', 'paragraph', 'text' => strip_tags((string) ($data['content'] ?? '')),
                'image' => (string) ($data['alt'] ?? ''),
                'file' => (string) ($data['label'] ?? ''),
                default => '',
            };

            $text = trim(html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

            if ($text !== '') {
                $parts[] = $text;
            }
        }

        return implode(' ', $parts);
    }

    private static function preview(string $kind, string $statePath = 'url'): View
    {
        return View::make('filament.content.file-preview')
            ->viewData(function (Get $get) use ($kind, $statePath): array {
                $path = $get($statePath);

                return [
                    'kind' => $kind,
                    'url' => self::matchesPreview($path, $kind) ? self::publicUrl($path) : null,
                ];
            })
            ->visible(fn (Get $get): bool => self::matchesPreview($get($statePath), $kind))
            ->columnSpanFull();
    }

    private static function matchesPreview(mixed $path, string $kind): bool
    {
        $name = strtolower(self::fileName($path));

        if ($name === '') {
            return false;
        }

        return match ($kind) {
            'pdf' => str_ends_with($name, '.pdf'),
            'image' => (bool) preg_match('/\.(avif|gif|jpe?g|png|webp)$/', $name),
            default => false,
        };
    }

    private static function publicUrl(mixed $path): ?string
    {
        try {
            if ($path instanceof TemporaryUploadedFile) {
                return $path->temporaryUrl();
            }

            $stored = self::storedPath($path);

            return filled($stored) ? Storage::disk('scaleway')->url($stored) : null;
        } catch (Throwable) {
            return null;
        }
    }

    private static function fileName(mixed $path): string
    {
        if ($path instanceof TemporaryUploadedFile) {
            return $path->getClientOriginalName();
        }

        return self::storedPath($path) ?? '';
    }

    private static function storedPath(mixed $path): ?string
    {
        if (is_array($path)) {
            $path = $path[0] ?? null;
        }

        return is_string($path) && filled($path) ? $path : null;
    }

    /**
     * @return list<Block>
     */
    private static function blocks(string $directory): array
    {
        return [
            Block::make('heading')
                ->label('Titre')
                ->icon(Heroicon::OutlinedH1)
                ->schema([
                    TextInput::make('content')
                        ->label('Titre')
                        ->required(),
                    Select::make('level')
                        ->label('Niveau')
                        ->options([
                            'h2' => 'Titre 2',
                            'h3' => 'Titre 3',
                            'h4' => 'Titre 4',
                        ])
                        ->required(),
                ])
                ->columns(2),
            Block::make('paragraph')
                ->label('Paragraphe')
                ->icon(Heroicon::OutlinedBars3BottomLeft)
                ->schema([
                    RichEditor::make('content')
                        ->label('Paragraphe')
                        ->required()
                        ->json(false)
                        ->fileAttachments(false)
                        ->toolbarButtons([
                            ['bold', 'italic', 'underline', 'link'],
                            ['h2', 'h3'],
                            ['bulletList', 'orderedList', 'blockquote'],
                        ])
                        ->columnSpanFull(),
                ]),
            Block::make('image')
                ->label('Image')
                ->icon(Heroicon::OutlinedPhoto)
                ->schema([
                    FileUpload::make('url')
                        ->label('Image')
                        ->disk('scaleway')
                        ->directory($directory)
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
                        ->imagePreviewHeight('16rem')
                        ->panelLayout('grid')
                        ->openable()
                        ->required(),
                    self::preview('image'),
                    TextInput::make('alt')
                        ->label('Texte alternatif')
                        ->required(),
                ]),
            Block::make('file')
                ->label('Fichier')
                ->icon(Heroicon::OutlinedPaperClip)
                ->schema([
                    FileUpload::make('url')
                        ->label('Fichier')
                        ->disk('scaleway')
                        ->directory($directory.'/files')
                        ->visibility('public')
                        ->acceptedFileTypes([
                            'application/pdf',
                            'application/zip',
                            'application/x-zip-compressed',
                        ])
                        ->maxSize(10240)
                        ->openable()
                        ->downloadable()
                        ->required(),
                    self::preview('pdf'),
                    TextInput::make('label')
                        ->label('Libellé')
                        ->required(),
                ]),
            Block::make('text')
                ->label('Texte')
                ->icon(Heroicon::OutlinedPencil)
                ->schema([
                    TextInput::make('content')
                        ->label('Texte')
                        ->required(),
                ]),
        ];
    }
}

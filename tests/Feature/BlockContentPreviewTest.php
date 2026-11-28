<?php

use App\Filament\Resources\Blocks\Pages\EditBlock;
use App\Filament\Resources\Blocks\Pages\ViewBlock;
use App\Models\Block;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $this->actingAs(User::factory()->admin()->create());
    Storage::fake('scaleway');
    Storage::disk('scaleway')->put('blocks/files/cv.pdf', 'pdf');
    Storage::disk('scaleway')->put('blocks/portrait.jpg', 'image');
});

it('previews pdf files and images in the block editor', function () {
    $block = Block::factory()->create([
        'title' => 'Présentation',
        'slug' => 'presentation-preview',
        'active' => true,
        'content' => [
            'photo' => [
                'type' => 'image',
                'data' => [
                    'url' => 'blocks/portrait.jpg',
                    'alt' => 'Portrait',
                ],
            ],
            'cv' => [
                'type' => 'file',
                'data' => [
                    'url' => 'blocks/files/cv.pdf',
                    'label' => 'Voir mon CV',
                ],
            ],
        ],
    ]);

    Livewire::test(EditBlock::class, ['record' => $block->getKey()])
        ->assertSeeHtml('title="Aperçu du PDF"')
        ->assertSeeHtml('blocks/files/cv.pdf')
        ->assertSeeHtml('alt="Aperçu"')
        ->assertSeeHtml('blocks/portrait.jpg');

    Livewire::test(ViewBlock::class, ['record' => $block->getKey()])
        ->assertSeeHtml('title="Aperçu du PDF"')
        ->assertSeeHtml('blocks/files/cv.pdf')
        ->assertSeeHtml('blocks/portrait.jpg')
        ->assertSee('Portrait');
});

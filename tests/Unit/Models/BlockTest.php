<?php

use App\Http\Resources\BlockResource;
use App\Models\Block;
use Tests\TestCase;

uses(TestCase::class);

it('stores block content as article blocks', function () {
    $block = Block::factory()->create([
        'title' => 'Présentation',
        'content' => [
            'title' => [
                'type' => 'heading',
                'data' => ['content' => 'Présentation', 'level' => 'h2'],
            ],
            'intro' => [
                'type' => 'paragraph',
                'data' => ['content' => '<p>Bonjour</p>'],
            ],
        ],
    ]);

    $fresh = $block->fresh();

    expect($fresh->content['title']['data']['level'])->toBe('h2')
        ->and($fresh->content['intro']['type'])->toBe('paragraph');

    expect(BlockResource::make($fresh)->resolve()['content'])->toBe([
        [
            'type' => 'heading',
            'content' => 'Présentation',
            'level' => 'h2',
        ],
        [
            'type' => 'paragraph',
            'content' => '<p>Bonjour</p>',
        ],
    ]);
});

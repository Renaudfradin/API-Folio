<?php

use App\Filament\Resources\PhotographyCollections\Pages\EditPhotographyCollection;
use App\Filament\Resources\PhotographyCollections\RelationManagers\PhotographiesRelationManager;
use App\Models\Camera;
use App\Models\Photography;
use App\Models\PhotographyCollection;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Support\Enums\Width;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('opens the attach photography modal with a wide layout', function () {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $this->actingAs(User::factory()->admin()->create());

    $collection = PhotographyCollection::factory()->create();

    $component = Livewire::test(PhotographiesRelationManager::class, [
        'ownerRecord' => $collection,
        'pageClass' => EditPhotographyCollection::class,
    ]);

    $action = $component->instance()->getTable()->getAction('attach');

    expect($action?->getModalWidth())->toBe(Width::SevenExtraLarge)
        ->and($action?->isMultiple())->toBeTrue();
});

it('attaches several photographies at once and keeps their order', function () {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $this->actingAs(User::factory()->admin()->create());

    $collection = PhotographyCollection::factory()->create();
    $camera = Camera::factory()->create();
    $existing = Photography::factory()->create(['name' => 'Déjà présente', 'camera_id' => $camera->id]);
    $collection->photographies()->attach($existing);

    $first = Photography::factory()->create(['name' => 'Première', 'camera_id' => $camera->id]);
    $second = Photography::factory()->create(['name' => 'Seconde', 'camera_id' => $camera->id]);

    Livewire::test(PhotographiesRelationManager::class, [
        'ownerRecord' => $collection,
        'pageClass' => EditPhotographyCollection::class,
    ])
        ->callTableAction('attach', data: [
            'recordId' => [$first->getKey(), $second->getKey()],
        ])
        ->assertHasNoTableActionErrors();

    $attached = $collection->photographies()
        ->orderByPivot('position')
        ->get();

    expect($attached->pluck('name')->all())->toBe([
        'Déjà présente',
        'Première',
        'Seconde',
    ])->and($attached->pluck('pivot.position')->all())->toBe([1, 2, 3]);
});

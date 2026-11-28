<?php

use App\Filament\Resources\Experiences\Pages\ListExperiences;
use App\Models\Experience;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
});

it('assigns the next position when an experience is created', function () {
    $first = Experience::factory()->create();
    $second = Experience::factory()->create(['position' => 8]);
    $third = Experience::factory()->create();

    expect($first->position)->toBe(1)
        ->and($second->position)->toBe(8)
        ->and($third->position)->toBe(9);
});

it('lets an admin reorder experiences from the list', function () {
    $this->actingAs(User::factory()->admin()->create());

    $first = Experience::factory()->create(['title' => 'Première', 'position' => 1]);
    $second = Experience::factory()->create(['title' => 'Seconde', 'position' => 2]);

    Livewire::test(ListExperiences::class)
        ->assertSee('Changer l’ordre')
        ->call('reorderTable', [(string) $second->getKey(), (string) $first->getKey()]);

    expect($second->refresh()->position)->toBe(1)
        ->and($first->refresh()->position)->toBe(2);
});

it('hides reordering from users who are not admins', function () {
    $this->actingAs(User::factory()->create());

    $experience = Experience::factory()->create(['position' => 4]);

    Livewire::test(ListExperiences::class)
        ->assertDontSee('Changer l’ordre')
        ->call('reorderTable', [(string) $experience->getKey()]);

    expect($experience->refresh()->position)->toBe(4);
});

<?php

use App\Livewire\Home;
use App\Models\Foro;
use App\Models\User;
use Livewire\Livewire;

it('guarda el aporte del usuario autenticado', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(Home::class)
        ->set('tipo', 'recomendacion')
        ->set('descripcion', 'Agregar un filtro por fecha.')
        ->call('enviar')
        ->assertHasNoErrors()
        ->assertDispatched('notify');

    expect(Foro::query()->where([
        'user_id' => $user->id,
        'tipo' => 'recomendacion',
        'descripcion' => 'Agregar un filtro por fecha.',
    ])->exists())->toBeTrue();
});

it('valida el tipo y la descripción del aporte', function () {
    Livewire::actingAs(User::factory()->create())
        ->test(Home::class)
        ->set('tipo', 'otro')
        ->set('descripcion', '')
        ->call('enviar')
        ->assertHasErrors(['tipo', 'descripcion']);

    expect(Foro::count())->toBe(0);
});

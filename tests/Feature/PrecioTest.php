<?php

use App\Livewire\Precio\Index;
use App\Models\Precio;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

function precioUserWithPermissions(array $permissions): User
{
    $user = User::factory()->create(['new_user' => false]);
    $role = Role::create(['name' => 'precio-role-'.uniqid()]);

    foreach ($permissions as $permission) {
        $role->givePermissionTo(Permission::create(['name' => $permission]));
    }

    $user->assignRole($role);

    return $user;
}

it('shows barril prices in configuration for authorized users', function () {
    $user = precioUserWithPermissions(['precios.index']);

    $this->actingAs($user)
        ->get(route('precios'))
        ->assertOk()
        ->assertSee('Valor mínimo')
        ->assertSee('Valor máximo')
        ->assertSee('Precio');
});

it('allows authorized users to create, edit, and delete prices', function () {
    $user = precioUserWithPermissions([
        'precios.index',
        'precios.create',
        'precios.edit',
        'precios.destroy',
    ]);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->call('modalCrear')
        ->set('valor_minimo', '500')
        ->set('valor_maximo', '550')
        ->set('precio', '125.50')
        ->call('crear')
        ->assertHasNoErrors()
        ->assertDispatched('notify');

    $registro = Precio::where('valor_minimo', 500)->firstOrFail();

    Livewire::actingAs($user)
        ->test(Index::class)
        ->call('modalEditar', $registro->id)
        ->set('valor_minimo', '600')
        ->set('valor_maximo', '650')
        ->set('precio', '130.75')
        ->call('editar')
        ->assertHasNoErrors();

    expect($registro->fresh()->valor_minimo)->toBe(600)
        ->and($registro->fresh()->valor_maximo)->toBe(650)
        ->and((float) $registro->fresh()->precio)->toBe(130.75);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->call('eliminar', $registro->id)
        ->assertHasNoErrors();

    expect(Precio::find($registro->id))->toBeNull();
});

it('validates ordered integer ranges and monetary values', function () {
    $user = precioUserWithPermissions(['precios.index', 'precios.create', 'precios.edit']);
    $first = Precio::create(['valor_minimo' => 500, 'valor_maximo' => 550, 'precio' => 125.50]);
    $second = Precio::create(['valor_minimo' => 600, 'valor_maximo' => 650, 'precio' => 130.75]);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->call('modalCrear')
        ->set('valor_minimo', '550')
        ->set('valor_maximo', '549')
        ->set('precio', '12.345')
        ->call('crear')
        ->assertHasErrors([
            'valor_maximo' => 'gte',
            'precio' => 'decimal',
        ]);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->call('modalEditar', $second->id)
        ->set('valor_minimo', '650')
        ->set('valor_maximo', '649')
        ->call('editar')
        ->assertHasErrors(['valor_maximo' => 'gte']);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->call('modalEditar', $first->id)
        ->set('valor_minimo', (string) $first->valor_minimo)
        ->set('valor_maximo', (string) $first->valor_maximo)
        ->call('editar')
        ->assertHasNoErrors();
});

it('does not allow users without create permission to open the form', function () {
    $user = precioUserWithPermissions(['precios.index']);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->call('modalCrear')
        ->assertForbidden();
});

<?php

use App\Livewire\Gerencia\Index;
use App\Models\Gerencia;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

function gerenciaUserWithPermissions(array $permissions): User
{
    $user = User::factory()->create(['new_user' => false]);
    $role = Role::create(['name' => 'gerencia-role-'.uniqid()]);

    foreach ($permissions as $permission) {
        $role->givePermissionTo(Permission::create(['name' => $permission]));
    }

    $user->assignRole($role);

    return $user;
}

it('shows the gerencia link in configuration for authorized users', function () {
    $user = gerenciaUserWithPermissions(['gerencias.index']);

    $this->actingAs($user)
        ->get(route('gerencias'))
        ->assertOk()
        ->assertSee('Gerencias')
        ->assertSee('Nombre');
});

it('allows authorized users to create, edit, and delete gerencias', function () {
    $user = gerenciaUserWithPermissions([
        'gerencias.index',
        'gerencias.create',
        'gerencias.edit',
        'gerencias.destroy',
    ]);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->call('modalCrear')
        ->set('nombre', 'Gerencia de prueba')
        ->call('crear')
        ->assertHasNoErrors()
        ->assertDispatched('notify');

    $gerencia = Gerencia::where('nombre', 'Gerencia de prueba')->firstOrFail();

    Livewire::actingAs($user)
        ->test(Index::class)
        ->call('modalEditar', $gerencia->id)
        ->set('nombre', 'Gerencia actualizada')
        ->call('editar')
        ->assertHasNoErrors();

    expect($gerencia->fresh()->nombre)->toBe('Gerencia actualizada');

    Livewire::actingAs($user)
        ->test(Index::class)
        ->call('eliminar', $gerencia->id)
        ->assertHasNoErrors();

    expect(Gerencia::find($gerencia->id))->toBeNull();
});

it('requires a unique gerencia name when creating and editing', function () {
    $user = gerenciaUserWithPermissions(['gerencias.index', 'gerencias.create', 'gerencias.edit']);
    $first = Gerencia::create(['nombre' => 'Gerencia existente']);
    $second = Gerencia::create(['nombre' => 'Otra gerencia']);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->call('modalCrear')
        ->set('nombre', 'Gerencia existente')
        ->call('crear')
        ->assertHasErrors(['nombre' => 'unique']);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->call('modalEditar', $second->id)
        ->set('nombre', $first->nombre)
        ->call('editar')
        ->assertHasErrors(['nombre' => 'unique']);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->call('modalEditar', $first->id)
        ->set('nombre', $first->nombre)
        ->call('editar')
        ->assertHasNoErrors();
});

it('does not allow users without create permission to open the form', function () {
    $user = gerenciaUserWithPermissions(['gerencias.index']);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->call('modalCrear')
        ->assertForbidden();
});

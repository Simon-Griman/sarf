<?php

use App\Livewire\Cliente\Index;
use App\Models\Cliente;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

function clienteUserWithPermissions(array $permissions): User
{
    $user = User::factory()->create(['new_user' => false]);
    $role = Role::create(['name' => 'cliente-role-'.uniqid()]);

    foreach ($permissions as $permission) {
        $role->givePermissionTo(Permission::create(['name' => $permission]));
    }

    $user->assignRole($role);

    return $user;
}

it('shows the client management link in configuration for authorized users', function () {
    $user = clienteUserWithPermissions(['clientes.index']);

    $this->actingAs($user)
        ->get(route('clientes'))
        ->assertOk()
        ->assertSee('Clientes')
        ->assertSee('Nombre')
        ->assertSee('RIF');
});

it('allows authorized users to create, edit, and delete clients', function () {
    $user = clienteUserWithPermissions([
        'clientes.index',
        'clientes.create',
        'clientes.edit',
        'clientes.destroy',
    ]);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->call('modalCrear')
        ->set('nombre', 'Cliente de prueba')
        ->set('rif', 'J-98765432-1')
        ->set('direccion', 'Av. Principal, Caracas')
        ->set('telefono', '02125551234')
        ->call('crear')
        ->assertHasNoErrors()
        ->assertDispatched('notify');

    $cliente = Cliente::where('rif', 'J-98765432-1')->firstOrFail();

    Livewire::actingAs($user)
        ->test(Index::class)
        ->call('modalEditar', $cliente->id)
        ->set('nombre', 'Cliente actualizado')
        ->call('editar')
        ->assertHasNoErrors();

    expect($cliente->fresh()->nombre)->toBe('Cliente actualizado');

    Livewire::actingAs($user)
        ->test(Index::class)
        ->call('eliminar', $cliente->id)
        ->assertHasNoErrors();

    expect(Cliente::find($cliente->id))->toBeNull();
});

it('validates all required client fields', function () {
    $user = clienteUserWithPermissions(['clientes.index', 'clientes.create']);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->call('modalCrear')
        ->call('crear')
        ->assertHasErrors([
            'nombre' => 'required',
            'rif' => 'required',
            'direccion' => 'required',
            'telefono' => 'required',
        ]);
});

it('accepts only 11-digit phone numbers starting with 02 or 04', function () {
    $user = clienteUserWithPermissions(['clientes.index', 'clientes.create']);

    foreach (['0212555123', '03125551234', '0212555123a', '041255512345'] as $telefono) {
        Livewire::actingAs($user)
            ->test(Index::class)
            ->call('modalCrear')
            ->set('nombre', 'Cliente de prueba')
            ->set('rif', 'J-98765432-1')
            ->set('direccion', 'Caracas')
            ->set('telefono', $telefono)
            ->call('crear')
            ->assertHasErrors(['telefono']);
    }

    expect(Cliente::count())->toBe(0);
});

it('asks for confirmation before deleting a client', function () {
    $user = clienteUserWithPermissions(['clientes.index', 'clientes.destroy']);
    $cliente = Cliente::create([
        'nombre' => 'Cliente por eliminar',
        'rif' => 'J-11111111-1',
        'direccion' => 'Caracas',
        'telefono' => '02125551234',
    ]);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->assertSeeHtml('wire:confirm="¿Estás seguro de que deseas eliminar este cliente? Esta acción no se puede deshacer."');

    expect(Cliente::find($cliente->id))->not->toBeNull();
});

it('does not allow users without create permission to open the form', function () {
    $user = clienteUserWithPermissions(['clientes.index']);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->call('modalCrear')
        ->assertForbidden();
});

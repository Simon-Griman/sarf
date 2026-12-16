<?php

it('returns a successful response', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('login'));
});

test('the saf section is accessible and has no sidebar navigation', function () {
    $user = \App\Models\User::factory()->create();
    $user->syncRoles([]);

    $response = $this
        ->actingAs($user)
        ->get('/saf');

    $response
        ->assertOk()
        ->assertSee('SAF')
        ->assertSee('href="'.route('home').'"', false)
        ->assertSee('href="'.route('saf').'"', false)
        ->assertDontSee('href="'.route('users.index').'"', false)
        ->assertDontSee('href="'.route('roles.index').'"', false)
        ->assertSee('Inicio')
        ->assertDontSee('Solicitudes')
        ->assertDontSee('Resúmenes');
});

test('the security section has its independent sidebar', function () {
    $user = \App\Models\User::factory()->create();
    $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'super-admin']);
    $user->assignRole($role);

    $response = $this
        ->actingAs($user)
        ->get('/roles');

    $response
        ->assertOk()
        ->assertSee('Seguridad')
        ->assertSee('Configuración')
        ->assertSee('Roles')
        ->assertSee('Resetear Clave')
        ->assertSee('Auditoría')
        ->assertDontSee('Solicitudes')
        ->assertDontSee('Cargamentos');
});

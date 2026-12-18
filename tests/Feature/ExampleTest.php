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
        ->assertSee('href="'.route('saf.buscar-embarque').'"', false)
        ->assertSee('Buscar Facturas')
        ->assertSee('href="'.route('saf.buscar-facturas').'"', false)
        ->assertDontSee('href="'.route('users.index').'"', false)
        ->assertDontSee('href="'.route('roles.index').'"', false)
        ->assertSee('Inicio')
        ->assertSee('Generar Factura')
        ->assertDontSee('Número de embarque')
        ->assertDontSee('Solicitudes')
        ->assertDontSee('Resúmenes');
});

test('the SAF shipment search has its own sidebar section', function () {
    $user = \App\Models\User::factory()->create();
    $user->syncRoles([]);

    $response = $this
        ->actingAs($user)
        ->get(route('saf.buscar-embarque'));

    $response
        ->assertOk()
        ->assertSee('Buscar embarque')
        ->assertSee('Número de embarque')
        ->assertSee('href="'.route('saf').'"', false)
        ->assertSee('href="'.route('saf.buscar-embarque').'"', false);
});

test('the SAF invoice search route displays its search form', function () {
    $user = \App\Models\User::factory()->create();
    $user->syncRoles([]);

    $response = $this
        ->actingAs($user)
        ->get(route('saf.buscar-facturas'));

    $response
        ->assertOk()
        ->assertSee('Buscar Facturas')
        ->assertSee('Número de factura')
        ->assertSee('Generar Factura');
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

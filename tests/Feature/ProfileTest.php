<?php

use App\Models\User;
use App\Services\TwoFactorAuthentication;

test('profile page is displayed', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response->assertOk();
});

test('profile page uses the independent configuration sidebar', function () {
    $user = User::factory()->create();
    $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'super-admin']);
    $user->assignRole($role);

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response
        ->assertOk()
        ->assertSee('Configuración')
        ->assertSee('href="'.route('users.index').'"', false)
        ->assertSee('Usuarios')
        ->assertSee('Notificaciones')
        ->assertSee('Cintillos')
        ->assertSee('Terminal Origen')
        ->assertSee('Terminal Destino')
        ->assertSee('Productos')
        ->assertSee('Validaciones')
        ->assertDontSee('Solicitudes')
        ->assertDontSee('Resúmenes');
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();

    $this->assertSame('Test User', $user->name);
    $this->assertSame('test@example.com', $user->email);
    $this->assertNull($user->email_verified_at);
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertNotNull($user->refresh()->email_verified_at);
});

test('user can delete their account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('userDeletion', 'password')
        ->assertRedirect('/profile');

    $this->assertNotNull($user->fresh());
});

test('user can enable two factor authentication', function () {
    $user = User::factory()->create();
    $twoFactor = app(TwoFactorAuthentication::class);

    $response = $this
        ->actingAs($user)
        ->post('/profile/two-factor', ['password' => 'password']);

    $response
        ->assertSessionHas('two_factor_pending_secret')
        ->assertRedirect('/profile');

    $secret = session('two_factor_pending_secret');

    $response = $this
        ->actingAs($user)
        ->post('/profile/two-factor/confirm', [
            'code' => $twoFactor->generateCode($secret),
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertTrue($user->refresh()->two_factor_enabled);
    $this->assertNotNull($user->two_factor_secret);
});

test('user can disable two factor authentication', function () {
    $user = User::factory()->create([
        'two_factor_secret' => 'TESTSECRET',
        'two_factor_enabled' => true,
    ]);

    $response = $this
        ->actingAs($user)
        ->delete('/profile/two-factor', ['password' => 'password']);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();
    $this->assertFalse($user->two_factor_enabled);
    $this->assertNull($user->two_factor_secret);
});

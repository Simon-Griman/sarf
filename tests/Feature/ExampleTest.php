<?php

it('returns a successful response', function () {
    $response = $this->get('/');

    $response->assertRedirect(route('login'));
});

test('the saf section is accessible and has no sidebar navigation', function () {
    $user = \App\Models\User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/saf');

    $response
        ->assertOk()
        ->assertSee('SAF')
        ->assertSee('href="'.route('home').'"', false)
        ->assertSee('href="'.route('saf').'"', false)
        ->assertSee('Inicio')
        ->assertDontSee('Solicitudes')
        ->assertDontSee('Resúmenes');
});

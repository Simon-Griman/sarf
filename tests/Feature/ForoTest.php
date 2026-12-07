<?php

use App\Livewire\Foros\Index;
use App\Livewire\Home;
use App\Models\Foro;
use App\Models\Role;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

function foroModerador(): User
{
    $moderador = User::factory()->create();
    $rolAdmin = Role::firstOrCreate(
        ['name' => 'admin', 'guard_name' => 'web'],
        ['peso' => 5],
    );
    $rolAdmin->givePermissionTo(Permission::findOrCreate('foro.index', 'web'));
    $moderador->assignRole($rolAdmin);

    return $moderador;
}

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

it('aprueba una solicitud pendiente y notifica a su autor', function () {
    Notification::fake();
    $autor = User::factory()->create();
    $foro = Foro::create([
        'user_id' => $autor->id,
        'tipo' => 'recomendacion',
        'descripcion' => 'Agregar filtros.',
    ]);

    Livewire::actingAs(foroModerador())
        ->test(Index::class)
        ->call('resolverSolicitud', $foro->id, 'aprobado')
        ->assertHasNoErrors()
        ->assertDispatched('notify');

    expect($foro->fresh()->estado)->toBe('aprobado');
    Notification::assertSentTo($autor, SystemNotification::class, fn (SystemNotification $notification) => $notification->title === 'Solicitud aceptada'
        && $notification->message === 'Tu solicitud de recomendación fue aceptada.'
    );
});

it('deniega una solicitud pendiente y notifica a su autor', function () {
    Notification::fake();
    $autor = User::factory()->create();
    $foro = Foro::create([
        'user_id' => $autor->id,
        'tipo' => 'bug',
        'descripcion' => 'Un error reportado.',
    ]);

    Livewire::actingAs(foroModerador())
        ->test(Index::class)
        ->call('resolverSolicitud', $foro->id, 'denegado')
        ->assertHasNoErrors();

    expect($foro->fresh()->estado)->toBe('denegado');
    Notification::assertSentTo($autor, SystemNotification::class, fn (SystemNotification $notification) => $notification->title === 'Solicitud rechazada'
        && $notification->message === 'Tu solicitud de reporte fue rechazada.'
    );
});

it('does not send a second notification when a request is already resolved', function () {
    Notification::fake();
    $autor = User::factory()->create();
    $foro = Foro::create([
        'user_id' => $autor->id,
        'tipo' => 'bug',
        'descripcion' => 'Un error reportado.',
        'estado' => 'aprobado',
    ]);

    Livewire::actingAs(foroModerador())
        ->test(Index::class)
        ->call('resolverSolicitud', $foro->id, 'denegado')
        ->assertDispatched('notify');

    expect($foro->fresh()->estado)->toBe('aprobado');
    Notification::assertNothingSent();
});

it('shows resolution actions only to administrators', function () {
    $foro = Foro::create([
        'tipo' => 'bug',
        'descripcion' => 'Un error reportado.',
    ]);

    Livewire::actingAs(User::factory()->create())
        ->test(Index::class)
        ->assertDontSee('Aprobar')
        ->assertDontSee('Denegar');

    Livewire::actingAs(foroModerador())
        ->test(Index::class)
        ->assertSee('Aprobar')
        ->assertSee('Denegar');
});

it('shows only the authenticated user submissions to non-moderators', function () {
    $user = User::factory()->create();
    $otroUsuario = User::factory()->create();
    Foro::create([
        'user_id' => $user->id,
        'tipo' => 'bug',
        'descripcion' => 'Solicitud propia.',
    ]);
    Foro::create([
        'user_id' => $otroUsuario->id,
        'tipo' => 'recomendacion',
        'descripcion' => 'Solicitud ajena.',
    ]);

    Livewire::actingAs($user)
        ->test(Index::class)
        ->assertSee('Solicitud propia.')
        ->assertDontSee('Solicitud ajena.');
});

it('shows all submissions to users with the foro index permission', function () {
    $moderador = foroModerador();
    $auditor = User::factory()->create();
    $rolAuditoria = Role::firstOrCreate(
        ['name' => 'auditoria', 'guard_name' => 'web'],
        ['peso' => 1],
    );
    $rolAuditoria->givePermissionTo(Permission::findOrCreate('foro.index', 'web'));
    $auditor->assignRole($rolAuditoria);

    Foro::create([
        'tipo' => 'bug',
        'descripcion' => 'Solicitud global.',
    ]);

    Livewire::actingAs($moderador)
        ->test(Index::class)
        ->assertSee('Solicitud global.');

    Livewire::actingAs($auditor)
        ->test(Index::class)
        ->assertSee('Solicitud global.');
});

it('blocks non-administrators from resolving requests', function () {
    $foro = Foro::create([
        'tipo' => 'bug',
        'descripcion' => 'Un error reportado.',
    ]);

    Livewire::actingAs(User::factory()->create())
        ->test(Index::class)
        ->call('resolverSolicitud', $foro->id, 'aprobado')
        ->assertForbidden();

    expect($foro->fresh()->estado)->toBe('pendiente');
});

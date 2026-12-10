<?php

use App\Livewire\Users\Edit;
use App\Models\Role;
use App\Models\TerminalOrigen;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

it('notifies the user edited through the Livewire users form', function () {
    Notification::fake();

    $terminal = TerminalOrigen::create(['nombre' => 'Terminal edición']);
    $administrator = User::factory()->create([
        'name' => 'Administrador',
        'email' => 'administrator-edit@example.test',
        'terminal_origen_id' => $terminal->id,
    ]);
    $editedUser = User::factory()->create([
        'name' => 'Nombre anterior',
        'email' => 'edited-user@example.test',
        'terminal_origen_id' => $terminal->id,
    ]);
    $administratorRole = Role::create([
        'name' => 'editor-admin',
        'guard_name' => 'web',
        'peso' => 5,
    ]);
    $userRole = Role::create([
        'name' => 'editor-user',
        'guard_name' => 'web',
        'peso' => 1,
    ]);
    $administrator->assignRole($administratorRole);
    $editedUser->assignRole($userRole);

    Livewire::actingAs($administrator)
        ->test(Edit::class, ['user_id' => $editedUser->id])
        ->set('nombre', 'Nombre actualizado')
        ->call('update')
        ->assertRedirect(route('users.index'));

    expect($editedUser->fresh()->name)->toBe('Nombre actualizado');

    Notification::assertSentTo($editedUser, SystemNotification::class, function (SystemNotification $notification) {
        return $notification->title === 'Perfil actualizado'
            && $notification->message === 'Administrador actualizó tu perfil.'
            && $notification->icon === 'info';
    });
    Notification::assertNotSentTo($administrator, SystemNotification::class);
});

it('allows an administrator to remove a user two factor authentication', function () {
    $administrator = User::factory()->create();
    $editedUser = User::factory()->create([
        'two_factor_secret' => 'TESTSECRET',
        'two_factor_enabled' => true,
    ]);

    $administratorRole = Role::create([
        'name' => 'two-factor-admin',
        'guard_name' => 'web',
        'peso' => 5,
    ]);
    $userRole = Role::create([
        'name' => 'two-factor-user',
        'guard_name' => 'web',
        'peso' => 1,
    ]);
    $administrator->assignRole($administratorRole);
    $editedUser->assignRole($userRole);

    Livewire::actingAs($administrator)
        ->test(Edit::class, ['user_id' => $editedUser->id])
        ->call('removeTwoFactor')
        ->assertRedirect(route('users.index'));

    $editedUser->refresh();

    expect($editedUser->two_factor_enabled)->toBeFalse()
        ->and($editedUser->two_factor_secret)->toBeNull();
});

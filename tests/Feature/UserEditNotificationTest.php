<?php

use App\Livewire\Users\Edit;
use App\Models\Role;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

it('notifies the user edited through the Livewire users form', function () {
    Notification::fake();

    $administrator = User::factory()->create([
        'name' => 'Administrador',
        'email' => 'administrator-edit@example.test',
    ]);
    $editedUser = User::factory()->create([
        'name' => 'Nombre anterior',
        'email' => 'edited-user@example.test',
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

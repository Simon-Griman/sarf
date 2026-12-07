<?php

use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\Notification;

it('notifies other users after a profile is updated', function () {
    $editor = User::create([
        'name' => 'Nombre anterior',
        'email' => 'editor-profile@example.test',
        'cedula' => random_int(1000000, 35000000),
        'password' => 'password',
    ]);
    $recipient = User::create([
        'name' => 'Otro usuario',
        'email' => 'recipient-profile@example.test',
        'cedula' => random_int(1000000, 35000000),
        'password' => 'password',
    ]);

    Notification::fake();

    $this->actingAs($editor)
        ->patch(route('profile.update'), [
            'name' => 'Nombre actualizado',
            'email' => $editor->email,
        ])
        ->assertRedirect(route('profile.edit'));

    Notification::assertSentTo($recipient, SystemNotification::class, function (SystemNotification $notification) {
        return $notification->title === 'Perfil actualizado'
            && $notification->message === 'Nombre actualizado actualizó su perfil.'
            && $notification->icon === 'info';
    });
    Notification::assertNotSentTo($editor, SystemNotification::class);
});

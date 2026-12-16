<?php

use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

function createNotificationUser(string $email): User
{
    return User::create([
        'name' => 'Usuario de prueba',
        'email' => $email,
        'cedula' => random_int(1000000, 35000000),
        'password' => 'password',
    ]);
}

function insertNotification(User $user, array $data, ?string $readAt = null): string
{
    $id = (string) Str::uuid();
    DB::table('notifications')->insert([
        'id' => $id,
        'type' => 'App\\Notifications\\SystemNotification',
        'notifiable_type' => User::class,
        'notifiable_id' => $user->id,
        'data' => json_encode($data),
        'read_at' => $readAt,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return $id;
}

it('returns only the authenticated user notifications', function () {
    $user = createNotificationUser('notifications@example.test');
    $otherUser = createNotificationUser('other-notifications@example.test');
    insertNotification($user, ['title' => 'Aviso propio', 'message' => 'Visible']);
    insertNotification($otherUser, ['title' => 'Aviso privado', 'message' => 'No visible']);

    $this->actingAs($user)
        ->getJson(route('notifications.index'))
        ->assertOk()
        ->assertJsonPath('unread_count', 1)
        ->assertJsonPath('notifications.0.title', 'Aviso propio')
        ->assertJsonMissing(['title' => 'Aviso privado']);
});

it('allows reading an owned notification but not another users notification', function () {
    $user = createNotificationUser('reader@example.test');
    $otherUser = createNotificationUser('owner@example.test');
    $ownId = insertNotification($user, ['title' => 'Propia']);
    $foreignId = insertNotification($otherUser, ['title' => 'Ajena']);

    $this->actingAs($user)
        ->patchJson(route('notifications.read', $ownId))
        ->assertOk()
        ->assertJsonPath('unread_count', 0);

    $this->patchJson(route('notifications.read', $foreignId))->assertNotFound();
});

it('marks all of the authenticated users notifications as read', function () {
    $user = createNotificationUser('reader-all@example.test');
    $otherUser = createNotificationUser('other-reader@example.test');
    insertNotification($user, ['title' => 'Primera']);
    insertNotification($user, ['title' => 'Segunda']);
    insertNotification($otherUser, ['title' => 'Ajena']);

    $this->actingAs($user)
        ->patchJson(route('notifications.read-all'))
        ->assertOk()
        ->assertJsonPath('unread_count', 0);

    expect($user->fresh()->unreadNotifications()->count())->toBe(0)
        ->and($otherUser->fresh()->unreadNotifications()->count())->toBe(1);
});

it('requires authentication to access the notification inbox', function () {
    $this->getJson(route('notifications.index'))->assertUnauthorized();
});

it('renders the notification form inside the configuration area', function () {
    $sender = createNotificationUser('configuration-notifications@example.test');
    $role = Role::create(['name' => 'configuration-notification-admin']);
    $role->givePermissionTo(Permission::create(['name' => 'notifications.send']));
    $sender->assignRole($role);

    $this->actingAs($sender)
        ->get(route('notifications.send'))
        ->assertOk()
        ->assertSee('Configuración')
        ->assertSee('Usuarios')
        ->assertDontSee('href="'.route('foros.index').'"', false);
});

it('allows an authorized user to send notifications to selected users', function () {
    Notification::fake();

    $sender = createNotificationUser('sender@example.test');
    $recipient = createNotificationUser('recipient@example.test');
    $otherRecipient = createNotificationUser('other-recipient@example.test');
    $role = Role::create(['name' => 'notification-admin']);
    $permission = Permission::create(['name' => 'notifications.send']);
    $role->givePermissionTo($permission);
    $sender->assignRole($role);

    Livewire::actingAs($sender)
        ->test(\App\Livewire\Notifications\Send::class)
        ->set('recipientType', 'users')
        ->set('selectedUserIds', [$recipient->id])
        ->set('title', 'Aviso administrativo')
        ->set('message', 'Este es el mensaje de prueba.')
        ->set('icon', 'success')
        ->call('send')
        ->assertHasNoErrors();

    Notification::assertSentTo(
        $recipient,
        SystemNotification::class,
        fn (SystemNotification $notification) => $notification->title === 'Aviso administrativo'
            && $notification->message === 'Este es el mensaje de prueba.'
            && $notification->icon === 'success'
    );
    Notification::assertNotSentTo($otherRecipient, SystemNotification::class);
});

it('allows an admin to send notifications to all users', function () {
    Notification::fake();

    $sender = createNotificationUser('admin-sender@example.test');
    $recipient = createNotificationUser('admin-recipient@example.test');
    $adminRole = Role::create(['name' => 'admin']);
    $permission = Permission::firstOrCreate(['name' => 'notifications.send']);
    $adminRole->givePermissionTo($permission);
    $sender->assignRole($adminRole);

    Livewire::actingAs($sender)
        ->test(\App\Livewire\Notifications\Send::class)
        ->set('recipientType', 'all')
        ->set('title', 'Aviso para administradores')
        ->set('message', 'Los usuarios administradores pueden enviar avisos.')
        ->set('icon', 'info')
        ->call('send')
        ->assertHasNoErrors();

    Notification::assertSentTo(
        $recipient,
        SystemNotification::class,
        fn (SystemNotification $notification) => $notification->title === 'Aviso para administradores'
            && $notification->message === 'Los usuarios administradores pueden enviar avisos.'
    );
});

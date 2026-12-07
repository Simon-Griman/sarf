<?php

use App\Notifications\SystemNotification;

it('persists and broadcasts notifications with the expected payload', function () {
    $notification = new SystemNotification(
        'Nuevo registro',
        'Se ha creado un cargamento.',
        '/cargamento',
        'success',
    );

    expect($notification->via(new stdClass))
        ->toBe(['database', 'broadcast'])
        ->and($notification->toArray(new stdClass))
        ->toBe([
            'title' => 'Nuevo registro',
            'message' => 'Se ha creado un cargamento.',
            'url' => '/cargamento',
            'icon' => 'success',
        ]);
});

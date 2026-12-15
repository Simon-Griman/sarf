<?php

namespace App\Livewire\Notifications;

use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class Send extends Component
{
    public string $recipientType = 'all';

    public ?int $roleId = null;

    public array $selectedUserIds = [];

    public string $search = '';

    public string $title = '';

    public string $message = '';

    public string $url = '';

    public string $icon = 'info';

    public function send(): void
    {
        Gate::authorize('notifications.send');

        $this->validate([
            'title' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:1000'],
            'url' => ['nullable', 'url', 'max:2048'],
            'icon' => ['required', 'in:info,success,warning,error'],
            'recipientType' => ['required', 'in:all,role,users'],
        ]);

        $recipients = match ($this->recipientType) {
            'role' => $this->recipientsByRole(),
            'users' => $this->recipientsBySelection(),
            default => User::query()->get(),
        };

        if ($recipients->isEmpty()) {
            $this->dispatch('notify',
                message: 'No hay destinatarios para enviar la notificación.',
                icon: 'error',
                title: 'Sin destinatarios'
            );

            return;
        }

        Notification::send($recipients, new SystemNotification(
            title: $this->title,
            message: $this->message,
            url: $this->url !== '' ? $this->url : null,
            icon: $this->icon,
        ));

        $this->dispatch('notify',
            message: 'Notificación enviada a '.$recipients->count().' usuario(s).',
            icon: 'success',
            title: '¡Hecho!'
        );

        $this->reset(['title', 'message', 'url', 'selectedUserIds']);
        $this->icon = 'info';
    }

    public function render()
    {
        Gate::authorize('notifications.send');

        $users = User::query()
            ->with('roles')
            ->when($this->search !== '', function ($query) {
                $query->where(function ($query) {
                    $query->where('name', 'like', '%'.$this->search.'%')
                        ->orWhere('email', 'like', '%'.$this->search.'%');
                });
            })
            ->orderBy('name')
            ->get();

        return view('livewire.notifications.send', [
            'users' => $users,
            'roles' => Role::query()->orderBy('name')->get(),
        ]);
    }

    private function recipientsByRole()
    {
        $this->validate(['roleId' => ['required', 'integer', 'exists:roles,id']]);

        $role = Role::query()->findOrFail($this->roleId);

        return User::query()->role($role)->get();
    }

    private function recipientsBySelection()
    {
        if ($this->selectedUserIds === []) {
            return User::query()->whereRaw('0 = 1')->get();
        }

        $this->validate([
            'selectedUserIds' => ['required', 'array', 'min:1'],
            'selectedUserIds.*' => ['integer', 'exists:users,id'],
        ]);

        return User::query()->whereKey($this->selectedUserIds)->get();
    }
}

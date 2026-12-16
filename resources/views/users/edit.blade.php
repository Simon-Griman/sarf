<x-app-layout system-name="CONFIGURACION" :show-sidebar="false">

    <x-slot name="title">Usuarios</x-slot>

    @livewire('users.edit', ['user_id' => $id])

</x-app-layout>
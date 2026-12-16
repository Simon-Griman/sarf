<x-app-layout system-name="CONFIGURACION" :show-sidebar="false">
    <x-slot name="title">Enviar notificaciones</x-slot>
    <x-swal-toast/>
    @livewire('notifications.send')
</x-app-layout>

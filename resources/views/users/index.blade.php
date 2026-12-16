<x-app-layout system-name="CONFIGURACION" :show-sidebar="false">

    <x-slot name="title">Usuarios</x-slot>

    <x-swal-toast/>

    @livewire('users.index')

</x-app-layout>
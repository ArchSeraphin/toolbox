<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Paramètres</h2>
    </x-slot>

    <livewire:organization.settings :organization="$currentOrganization" />
</x-app-layout>

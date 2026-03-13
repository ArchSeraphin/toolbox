<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Membres</h2>
    </x-slot>

    <livewire:organization.members :organization="$currentOrganization" />
</x-app-layout>

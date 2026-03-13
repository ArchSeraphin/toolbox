<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2 text-sm">
            <a href="{{ route('org.signatures.index', $currentOrganization) }}" class="text-gray-500 hover:text-gray-700">Signatures</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="font-medium text-gray-900">Modifier</span>
        </div>
    </x-slot>

    <livewire:signature.form :organization="$currentOrganization" :signature="$currentOrganization->signatures()->findOrFail(request()->route('signature'))" />
</x-app-layout>

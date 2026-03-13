<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2 text-sm">
            <a href="{{ route('org.qr.index', $currentOrganization) }}" class="text-gray-500 hover:text-gray-700">QR Codes</a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="font-medium text-gray-900">Modifier</span>
        </div>
    </x-slot>

    <script src="https://unpkg.com/qr-code-styling@1.5.0/lib/qr-code-styling.js"></script>
    <livewire:qr.form :organization="$currentOrganization" :qr-code="$currentOrganization->qrCodes()->findOrFail(request()->route('qrCode'))" />
</x-app-layout>

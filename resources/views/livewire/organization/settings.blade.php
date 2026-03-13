<div class="max-w-2xl">
    <form wire:submit="save" class="space-y-6">
        <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations de l'organisation</h3>
            <div class="space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                    <input wire:model="name" type="text" id="name"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm">
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug (URL)</label>
                    <input wire:model.blur="slug" type="text" id="slug"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm font-mono">
                    <p class="mt-1 text-xs text-gray-400">Utilisé dans les URLs publiques des VCards : {{ url('/') }}/<strong x-text="$wire.slug"></strong>/...</p>
                    @error('slug') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Logo</h3>
            @if($existingLogoUrl && !$removeLogo)
                <div class="flex items-center space-x-4 mb-4">
                    <img src="{{ $existingLogoUrl }}" alt="Logo" class="h-16 object-contain rounded-lg border border-gray-200 bg-white p-2">
                    <button type="button" wire:click="removeLogo" class="text-sm text-red-600 hover:text-red-800">Supprimer</button>
                </div>
            @endif
            <input wire:model="uploadLogo" type="file" accept="image/*"
                   class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
            @error('uploadLogo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center justify-end">
            <button type="submit" wire:loading.attr="disabled"
                    class="px-6 py-2 text-sm font-medium text-white bg-gray-900 rounded-lg hover:bg-gray-800 transition-colors disabled:opacity-50">
                <span wire:loading.remove wire:target="save">Enregistrer</span>
                <span wire:loading wire:target="save">Enregistrement...</span>
            </button>
        </div>
    </form>
</div>

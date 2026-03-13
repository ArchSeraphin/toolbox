<div>
    @if($signatures->isEmpty())
        <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
            </svg>
            <h3 class="mt-4 text-sm font-medium text-gray-900">Aucune signature</h3>
            <p class="mt-1 text-sm text-gray-500">Créez votre première signature email pour commencer.</p>
            <a href="{{ route('org.signatures.create', $organization) }}"
               class="mt-4 inline-flex items-center px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition-colors">
                Créer une signature
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach($signatures as $sig)
                <div class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden" wire:key="sig-{{ $sig->id }}">
                    <div class="p-5">
                        <div class="flex items-start justify-between">
                            <div class="min-w-0 flex-1">
                                <h3 class="font-semibold text-gray-900 truncate">{{ $sig->name }}</h3>
                                <p class="text-sm text-gray-500 mt-0.5">
                                    {{ $sig->identity['name'] ?? 'Sans nom' }}
                                    @if(!empty($sig->identity['job']))
                                        — {{ $sig->identity['job'] }}
                                    @endif
                                </p>
                            </div>
                            <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-700">
                                @switch($sig->template)
                                    @case('classic') Classique @break
                                    @case('horizontal') Horizontal @break
                                    @case('header') Vertical @break
                                @endswitch
                            </span>
                        </div>

                        {{-- Mini info --}}
                        <div class="mt-3 space-y-1">
                            @if(!empty($sig->contact['email']))
                                <p class="text-xs text-gray-500 truncate">{{ $sig->contact['email'] }}</p>
                            @endif
                            @if(!empty($sig->contact['phone']))
                                <p class="text-xs text-gray-500">{{ $sig->contact['phone'] }}</p>
                            @endif
                            @if(!empty($sig->contact['company']))
                                <p class="text-xs text-gray-500">{{ $sig->contact['company'] }}</p>
                            @endif
                        </div>

                        @if(!empty($sig->social_links))
                            <div class="mt-3 flex items-center space-x-1">
                                @foreach($sig->social_links as $link)
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded bg-gray-100 text-gray-500 text-xs font-bold uppercase" title="{{ $link['type'] }}">
                                        {{ substr($link['type'], 0, 2) }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        {{-- Actions --}}
                        <div class="mt-4 flex items-center space-x-2 border-t border-gray-100 pt-3">
                            <a href="{{ route('org.signatures.edit', [$organization, $sig]) }}"
                               class="flex-1 text-center px-3 py-1.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                                Modifier
                            </a>
                            <button
                                wire:click="delete({{ $sig->id }})"
                                wire:confirm="Supprimer cette signature ?"
                                class="px-3 py-1.5 text-sm font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                                Supprimer
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

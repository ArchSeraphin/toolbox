<div>
    @if($vcards->isEmpty())
        <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
            </svg>
            <h3 class="mt-4 text-sm font-medium text-gray-900">Aucune VCard</h3>
            <p class="mt-1 text-sm text-gray-500">Créez votre première fiche de contact pour commencer.</p>
            <a href="{{ route('org.vcards.create', $organization) }}"
               class="mt-4 inline-flex items-center px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition-colors">
                Créer une VCard
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach($vcards as $vcard)
                <div class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden" wire:key="vcard-{{ $vcard->id }}">
                    {{-- Mini preview header with vcard colors --}}
                    <div class="h-20 relative overflow-hidden" style="background-color: {{ $vcard->design['color_bg'] ?? '#f3f4f6' }}">
                        @if(!empty($vcard->media_paths['background']))
                            <img src="{{ Storage::url($vcard->media_paths['background']) }}" alt="" class="w-full h-full object-cover absolute inset-0">
                        @endif
                        <div class="absolute inset-0 flex items-center justify-center">
                            @if(!empty($vcard->media_paths['logo']))
                                <img src="{{ Storage::url($vcard->media_paths['logo']) }}" alt="" class="h-10 object-contain drop-shadow">
                            @elseif(!empty($vcard->identity['full_name']))
                                <span class="text-lg font-bold drop-shadow" style="color: {{ $vcard->design['color_text'] ?? '#1f2937' }}">
                                    {{ $vcard->identity['full_name'] }}
                                </span>
                            @endif
                        </div>
                        @if(!$vcard->is_published)
                            <span class="absolute top-2 right-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                                Brouillon
                            </span>
                        @endif
                    </div>

                    <div class="p-5">
                        <div class="flex items-start justify-between">
                            <div class="min-w-0 flex-1">
                                <h3 class="font-semibold text-gray-900 truncate">{{ $vcard->name }}</h3>
                                <p class="text-sm text-gray-500 mt-0.5 truncate">
                                    {{ $vcard->identity['full_name'] ?? 'Sans nom' }}
                                </p>
                            </div>
                        </div>

                        {{-- Contact info --}}
                        <div class="mt-3 space-y-1">
                            @if(!empty($vcard->contact['phone']))
                                <p class="text-xs text-gray-500">{{ $vcard->contact['phone'] }}</p>
                            @endif
                            @if(!empty($vcard->contact['email']))
                                <p class="text-xs text-gray-500 truncate">{{ $vcard->contact['email'] }}</p>
                            @endif
                        </div>

                        {{-- Social links indicators --}}
                        @if(!empty($vcard->social_links))
                            <div class="mt-3 flex items-center space-x-1">
                                @foreach($vcard->social_links as $link)
                                    <span class="inline-flex items-center justify-center w-6 h-6 rounded bg-gray-100 text-gray-500 text-xs font-bold uppercase" title="{{ $link['type'] }}">
                                        {{ substr($link['type'], 0, 2) }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        {{-- Public URL --}}
                        <div class="mt-3">
                            <div class="flex items-center space-x-2">
                                <code class="flex-1 text-xs bg-gray-50 text-gray-500 px-2 py-1 rounded truncate">{{ $vcard->public_url }}</code>
                                <button type="button"
                                    x-data
                                    @click="navigator.clipboard.writeText('{{ $vcard->public_url }}'); $el.textContent = '✓'; setTimeout(() => $el.textContent = 'Copier', 1500)"
                                    class="shrink-0 px-2 py-1 text-xs font-medium text-gray-600 bg-gray-100 rounded hover:bg-gray-200 transition-colors">
                                    Copier
                                </button>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="mt-4 flex items-center space-x-2 border-t border-gray-100 pt-3">
                            <a href="{{ route('org.vcards.edit', [$organization, $vcard]) }}"
                               class="flex-1 text-center px-3 py-1.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                                Modifier
                            </a>
                            <a href="{{ $vcard->public_url }}" target="_blank"
                               class="px-3 py-1.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                            <button
                                wire:click="delete({{ $vcard->id }})"
                                wire:confirm="Supprimer cette VCard ?"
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

<div>
    @if($qrCodes->isEmpty())
        <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-12 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z"/>
            </svg>
            <h3 class="mt-4 text-sm font-medium text-gray-900">Aucun QR Code</h3>
            <p class="mt-1 text-sm text-gray-500">Créez votre premier QR Code pour commencer.</p>
            <a href="{{ route('org.qr.create', $organization) }}"
               class="mt-4 inline-flex items-center px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition-colors">
                Créer un QR Code
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
            @foreach($qrCodes as $qr)
                <div class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden" wire:key="qr-{{ $qr->id }}">
                    {{-- QR Preview --}}
                    <div class="p-6 flex justify-center bg-gray-50 border-b border-gray-200">
                        <div
                            x-data="qrPreview({
                                url: @js($qr->target_url),
                                color: @js($qr->design['color'] ?? '#000000'),
                                bg: @js($qr->design['bg'] ?? '#ffffff'),
                                style: @js($qr->design['style'] ?? 'square'),
                                transparent: @js($qr->design['transparent'] ?? false),
                                logoUrl: @js($qr->logo_path ? Storage::url($qr->logo_path) : ''),
                                logoSize: @js($qr->design['logoSize'] ?? 0.3),
                                size: 160
                            })"
                            x-ref="qrContainer"
                            class="inline-block"
                        ></div>
                    </div>

                    {{-- Info --}}
                    <div class="p-4">
                        <div class="flex items-start justify-between">
                            <div class="min-w-0 flex-1">
                                <h3 class="font-semibold text-gray-900 truncate">{{ $qr->name }}</h3>
                                <p class="text-sm text-gray-500 truncate mt-0.5" title="{{ $qr->target_url }}">{{ $qr->target_url }}</p>
                            </div>
                            @if(!$qr->is_published)
                                <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">Brouillon</span>
                            @endif
                        </div>

                        {{-- Short link --}}
                        <div class="mt-3 flex items-center space-x-2">
                            <code class="flex-1 text-xs bg-gray-100 text-gray-600 px-2 py-1.5 rounded truncate">{{ $qr->redirect_url }}</code>
                            <button
                                x-data
                                @click="navigator.clipboard.writeText('{{ $qr->redirect_url }}'); $el.textContent = 'Copié !'; setTimeout(() => $el.textContent = 'Copier', 1500)"
                                class="text-xs text-gray-500 hover:text-gray-700 font-medium whitespace-nowrap">
                                Copier
                            </button>
                        </div>

                        {{-- Stats --}}
                        <div class="mt-3 flex items-center text-xs text-gray-500">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"/>
                            </svg>
                            {{ number_format($qr->click_count) }} clic{{ $qr->click_count > 1 ? 's' : '' }}
                        </div>

                        {{-- Actions --}}
                        <div class="mt-4 flex items-center space-x-2 border-t border-gray-100 pt-3">
                            <a href="{{ route('org.qr.edit', [$organization, $qr]) }}"
                               class="flex-1 text-center px-3 py-1.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                                Modifier
                            </a>
                            <button
                                wire:click="delete({{ $qr->id }})"
                                wire:confirm="Supprimer ce QR Code ?"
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

@script
<script>
    Alpine.data('qrPreview', (config) => ({
        qr: null,
        init() {
            this.render();
        },
        render() {
            const dotsType = {
                'square': 'square',
                'dots': 'dots',
                'rounded': 'rounded',
                'extra-rounded': 'extra-rounded'
            }[config.style] || 'square';

            const options = {
                width: config.size,
                height: config.size,
                data: config.url || 'https://voilavoila.tv',
                dotsOptions: { color: config.color, type: dotsType },
                backgroundOptions: {
                    color: config.transparent ? 'transparent' : config.bg
                },
                cornersDotOptions: { color: config.color, type: 'square' },
                cornersSquareOptions: { color: config.color, type: 'square' },
                qrOptions: { errorCorrectionLevel: 'H' },
            };

            if (config.logoUrl) {
                options.image = config.logoUrl;
                options.imageOptions = {
                    crossOrigin: 'anonymous',
                    imageSize: config.logoSize,
                    margin: 4,
                };
            }

            if (this.qr) {
                this.$refs.qrContainer.innerHTML = '';
            }

            this.qr = new QRCodeStyling(options);
            this.qr.append(this.$refs.qrContainer);
        }
    }));
</script>
@endscript

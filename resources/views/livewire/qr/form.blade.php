<div x-data="qrFormPreview()" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Form (2/3) --}}
    <div class="lg:col-span-2 space-y-6">
        <form wire:submit="save" class="space-y-6">
            {{-- General info --}}
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations</h3>

                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom du QR Code</label>
                        <input wire:model="name" type="text" id="name"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm"
                               placeholder="Ex : Site web, Menu restaurant...">
                        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="target_url" class="block text-sm font-medium text-gray-700 mb-1">URL de destination</label>
                        <input wire:model="target_url" type="url" id="target_url"
                               x-on:input="url = $event.target.value; renderQr()"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm"
                               placeholder="https://...">
                        @error('target_url') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    @if($qrCode)
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Lien court</label>
                            <div class="flex items-center space-x-2">
                                <code class="flex-1 text-sm bg-gray-100 text-gray-600 px-3 py-2 rounded-lg">{{ $qrCode->redirect_url }}</code>
                                <button type="button"
                                    x-data
                                    @click="navigator.clipboard.writeText('{{ $qrCode->redirect_url }}'); $el.textContent = 'Copié !'; setTimeout(() => $el.textContent = 'Copier', 1500)"
                                    class="px-3 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                                    Copier
                                </button>
                            </div>
                        </div>
                    @endif

                    <div class="flex items-center space-x-2">
                        <input wire:model="is_published" type="checkbox" id="is_published"
                               class="rounded border-gray-300 text-gray-900 shadow-sm focus:ring-gray-500">
                        <label for="is_published" class="text-sm text-gray-700">Publié (le lien court est actif)</label>
                    </div>
                </div>
            </div>

            {{-- Design --}}
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Design</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Dots color --}}
                    <div>
                        <label for="color" class="block text-sm font-medium text-gray-700 mb-1">Couleur des dots</label>
                        <div class="flex items-center space-x-2">
                            <input wire:model="color" type="color" id="color"
                                   x-on:input="color = $event.target.value; renderQr()"
                                   class="h-10 w-14 rounded border-gray-300 cursor-pointer">
                            <input wire:model="color" type="text"
                                   x-on:input="color = $event.target.value; renderQr()"
                                   class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm font-mono">
                        </div>
                    </div>

                    {{-- Background color --}}
                    <div>
                        <label for="bg" class="block text-sm font-medium text-gray-700 mb-1">Couleur de fond</label>
                        <div class="flex items-center space-x-2">
                            <input wire:model="bg" type="color" id="bg"
                                   x-on:input="bgColor = $event.target.value; renderQr()"
                                   class="h-10 w-14 rounded border-gray-300 cursor-pointer"
                                   :disabled="transparent">
                            <input wire:model="bg" type="text"
                                   x-on:input="bgColor = $event.target.value; renderQr()"
                                   class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm font-mono"
                                   :disabled="transparent">
                        </div>
                    </div>

                    {{-- Style --}}
                    <div>
                        <label for="style" class="block text-sm font-medium text-gray-700 mb-1">Style des dots</label>
                        <select wire:model="style" id="style"
                                x-on:change="dotsStyle = $event.target.value; renderQr()"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm">
                            <option value="square">Carré</option>
                            <option value="dots">Ronds</option>
                            <option value="rounded">Arrondi</option>
                            <option value="extra-rounded">Extra arrondi</option>
                        </select>
                    </div>

                    {{-- Transparent --}}
                    <div class="flex items-end pb-1">
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input wire:model="transparent" type="checkbox"
                                   x-on:change="transparent = $event.target.checked; renderQr()"
                                   class="rounded border-gray-300 text-gray-900 shadow-sm focus:ring-gray-500">
                            <span class="text-sm text-gray-700">Fond transparent</span>
                        </label>
                    </div>
                </div>

                {{-- Logo --}}
                <div class="mt-6 pt-4 border-t border-gray-100">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Logo au centre</label>

                    @if($existingLogoUrl && !$removeLogo)
                        <div class="flex items-center space-x-4 mb-3">
                            <img src="{{ $existingLogoUrl }}" alt="Logo" class="w-16 h-16 object-contain rounded-lg border border-gray-200 bg-white p-1">
                            <button type="button" wire:click="removeLogo" class="text-sm text-red-600 hover:text-red-800">Supprimer le logo</button>
                        </div>
                    @endif

                    <input wire:model="logo" type="file" accept="image/*"
                           x-on:change="handleLogoUpload($event)"
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                    @error('logo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror

                    {{-- Logo size slider --}}
                    <div class="mt-3" x-show="logoDataUrl || @js((bool)$existingLogoUrl && !$removeLogo)">
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Taille du logo : <span x-text="Math.round(logoSize * 100) + '%'"></span>
                        </label>
                        <input wire:model="logoSize" type="range" min="0.1" max="0.5" step="0.05"
                               x-on:input="logoSize = parseFloat($event.target.value); renderQr()"
                               class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                    </div>
                </div>
            </div>

            {{-- Submit --}}
            <div class="flex items-center justify-end space-x-3">
                <a href="{{ route('org.qr.index', $organization) }}"
                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    Annuler
                </a>
                <button type="submit" wire:loading.attr="disabled"
                        class="px-6 py-2 text-sm font-medium text-white bg-gray-900 rounded-lg hover:bg-gray-800 transition-colors disabled:opacity-50">
                    <span wire:loading.remove wire:target="save">{{ $qrCode ? 'Mettre à jour' : 'Créer le QR Code' }}</span>
                    <span wire:loading wire:target="save">Enregistrement...</span>
                </button>
            </div>
        </form>
    </div>

    {{-- Preview (1/3) --}}
    <div class="lg:col-span-1">
        <div class="sticky top-8">
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                <h3 class="text-sm font-semibold text-gray-900 mb-4">Prévisualisation</h3>

                {{-- QR Preview container --}}
                <div class="flex justify-center p-4 rounded-lg"
                     :style="{ background: transparent ? 'repeating-conic-gradient(#d1d5db 0% 25%, white 0% 50%) 50% / 16px 16px' : bgColor }">
                    <div x-ref="qrPreview"></div>
                </div>

                {{-- Download button --}}
                <button type="button"
                        @click="downloadQr()"
                        class="mt-4 w-full flex items-center justify-center px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Télécharger PNG HD
                </button>
            </div>
        </div>
    </div>
</div>

@script
<script>
    Alpine.data('qrFormPreview', () => ({
        qr: null,
        url: @js($target_url ?: 'https://voilavoila.tv'),
        color: @js($color),
        bgColor: @js($bg),
        dotsStyle: @js($style),
        transparent: @js($transparent),
        logoSize: @js($logoSize),
        logoDataUrl: '',
        existingLogoUrl: @js($existingLogoUrl ?? ''),

        init() {
            this.renderQr();
        },

        getLogoUrl() {
            if (this.logoDataUrl) return this.logoDataUrl;
            if (this.existingLogoUrl) return this.existingLogoUrl;
            return '';
        },

        renderQr() {
            const dotsType = this.dotsStyle || 'square';
            const options = {
                width: 250,
                height: 250,
                data: this.url || 'https://voilavoila.tv',
                dotsOptions: { color: this.color, type: dotsType },
                backgroundOptions: {
                    color: this.transparent ? 'transparent' : this.bgColor
                },
                cornersDotOptions: { color: this.color, type: 'square' },
                cornersSquareOptions: { color: this.color, type: 'square' },
                qrOptions: { errorCorrectionLevel: 'H' },
            };

            const logo = this.getLogoUrl();
            if (logo) {
                options.image = logo;
                options.imageOptions = {
                    crossOrigin: 'anonymous',
                    imageSize: this.logoSize,
                    margin: 4,
                };
            }

            if (this.$refs.qrPreview) {
                this.$refs.qrPreview.innerHTML = '';
            }

            this.qr = new QRCodeStyling(options);
            this.qr.append(this.$refs.qrPreview);
        },

        handleLogoUpload(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                this.logoDataUrl = e.target.result;
                this.renderQr();
            };
            reader.readAsDataURL(file);
        },

        downloadQr() {
            const logo = this.getLogoUrl();
            const options = {
                width: 1000,
                height: 1000,
                data: this.url || 'https://voilavoila.tv',
                dotsOptions: { color: this.color, type: this.dotsStyle || 'square' },
                backgroundOptions: {
                    color: this.transparent ? 'transparent' : this.bgColor
                },
                cornersDotOptions: { color: this.color, type: 'square' },
                cornersSquareOptions: { color: this.color, type: 'square' },
                qrOptions: { errorCorrectionLevel: 'H' },
            };

            if (logo) {
                options.image = logo;
                options.imageOptions = {
                    crossOrigin: 'anonymous',
                    imageSize: this.logoSize,
                    margin: 8,
                };
            }

            const hdQr = new QRCodeStyling(options);
            const name = @js($name) || 'qrcode';
            hdQr.download({ name: name.replace(/\s+/g, '-').toLowerCase(), extension: 'png' });
        }
    }));
</script>
@endscript

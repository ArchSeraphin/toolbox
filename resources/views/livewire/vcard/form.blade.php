<div x-data="vcardFormPreview()" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Form (2/3) --}}
    <div class="lg:col-span-2 space-y-6">
        <form wire:submit="save" class="space-y-6">

            {{-- General --}}
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informations générales</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom interne</label>
                        <input wire:model="name" type="text" id="name"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm"
                               placeholder="Ex : Fiche restaurant">
                        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="slug" class="block text-sm font-medium text-gray-700 mb-1">Slug (URL)</label>
                        <input wire:model.blur="slug" type="text" id="slug"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm font-mono"
                               placeholder="mon-restaurant">
                        @error('slug') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="mt-4 flex items-center space-x-4">
                    <label class="flex items-center space-x-2">
                        <input wire:model="is_published" type="checkbox" class="rounded border-gray-300 text-gray-900 shadow-sm focus:ring-gray-500">
                        <span class="text-sm text-gray-700">Publiée</span>
                    </label>
                    <label class="flex items-center space-x-2">
                        <input wire:model="show_vcard_button" type="checkbox" class="rounded border-gray-300 text-gray-900 shadow-sm focus:ring-gray-500"
                               x-on:change="showVcardButton = $event.target.checked">
                        <span class="text-sm text-gray-700">Bouton « Ajouter aux contacts »</span>
                    </label>
                </div>
            </div>

            {{-- Identity --}}
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Identité</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Prénom</label>
                        <input wire:model="first_name" type="text"
                               x-on:input="firstName = $event.target.value"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                        <input wire:model="last_name" type="text"
                               x-on:input="lastName = $event.target.value"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm">
                    </div>
                </div>
                <div class="mt-4 flex items-center space-x-4">
                    <label class="flex items-center space-x-2">
                        <input wire:model="show_name" type="checkbox" class="rounded border-gray-300 text-gray-900 shadow-sm focus:ring-gray-500"
                               x-on:change="showName = $event.target.checked">
                        <span class="text-sm text-gray-700">Afficher le nom</span>
                    </label>
                    <label class="flex items-center space-x-2">
                        <input wire:model="show_photo" type="checkbox" class="rounded border-gray-300 text-gray-900 shadow-sm focus:ring-gray-500"
                               x-on:change="showPhoto = $event.target.checked">
                        <span class="text-sm text-gray-700">Afficher la photo</span>
                    </label>
                </div>
            </div>

            {{-- Contact --}}
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Contact</h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                            <input wire:model="phone" type="tel"
                                   x-on:input="phone = $event.target.value"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input wire:model="email" type="email"
                                   x-on:input="email = $event.target.value"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Adresse</label>
                        <textarea wire:model="address" rows="2"
                                  x-on:input="address = $event.target.value"
                                  class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm"></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Lien Google Maps</label>
                        <input wire:model="maps_url" type="url"
                               x-on:input="mapsUrl = $event.target.value"
                               class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm"
                               placeholder="https://maps.google.com/...">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">URL de réservation</label>
                            <input wire:model="reservation_url" type="url"
                                   x-on:input="reservationUrl = $event.target.value"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm"
                                   placeholder="https://...">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Texte du bouton</label>
                            <input wire:model="reservation_text" type="text"
                                   x-on:input="reservationText = $event.target.value"
                                   class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm"
                                   placeholder="Réserver">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Design --}}
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Design</h3>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach([
                        ['color_bg', 'Fond page'],
                        ['color_card', 'Fond carte'],
                        ['color_text', 'Texte'],
                        ['color_btn', 'Bouton'],
                    ] as [$field, $label])
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">{{ $label }}</label>
                            <div class="flex items-center space-x-2">
                                <input wire:model="{{ $field }}" type="color"
                                       x-on:input="{{ Str::camel($field) }} = $event.target.value"
                                       class="h-10 w-12 rounded border-gray-300 cursor-pointer">
                                <input wire:model="{{ $field }}" type="text"
                                       x-on:input="{{ Str::camel($field) }} = $event.target.value"
                                       class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-xs font-mono w-20">
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Style de police</label>
                    <select wire:model="font_style"
                            x-on:change="fontStyle = $event.target.value; loadPreviewFont()"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm">
                        @foreach($fontPresets as $key => $preset)
                            <option value="{{ $key }}">{{ $preset['label'] }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Media --}}
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Médias</h3>
                <div class="space-y-5">
                    {{-- Logo --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Logo</label>
                        @if($existingLogoUrl && !$removeLogo)
                            <div class="flex items-center space-x-4 mb-3">
                                <img src="{{ $existingLogoUrl }}" alt="Logo" class="h-12 object-contain rounded border border-gray-200 bg-white p-1">
                                <button type="button" wire:click="removeMedia('logo')" class="text-sm text-red-600 hover:text-red-800">Supprimer</button>
                            </div>
                        @endif
                        <input wire:model="uploadLogo" type="file" accept="image/*"
                               x-on:change="handleMediaUpload($event, 'logo')"
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                        @error('uploadLogo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- Photo --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Photo de profil</label>
                        @if($existingPhotoUrl && !$removePhoto)
                            <div class="flex items-center space-x-4 mb-3">
                                <img src="{{ $existingPhotoUrl }}" alt="Photo" class="h-12 w-12 object-cover rounded-full border border-gray-200">
                                <button type="button" wire:click="removeMedia('photo')" class="text-sm text-red-600 hover:text-red-800">Supprimer</button>
                            </div>
                        @endif
                        <input wire:model="uploadPhoto" type="file" accept="image/*"
                               x-on:change="handleMediaUpload($event, 'photo')"
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                        @error('uploadPhoto') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- Background --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Image de fond</label>
                        @if($existingBgUrl && !$removeBg)
                            <div class="flex items-center space-x-4 mb-3">
                                <img src="{{ $existingBgUrl }}" alt="Fond" class="h-12 w-20 object-cover rounded border border-gray-200">
                                <button type="button" wire:click="removeMedia('background')" class="text-sm text-red-600 hover:text-red-800">Supprimer</button>
                            </div>
                        @endif
                        <input wire:model="uploadBackground" type="file" accept="image/*"
                               x-on:change="handleMediaUpload($event, 'background')"
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                        @error('uploadBackground') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            {{-- Social links --}}
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Réseaux sociaux</h3>
                    <button type="button" wire:click="addSocialLink"
                            class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Ajouter
                    </button>
                </div>
                <div class="space-y-3">
                    @foreach($social_links as $i => $link)
                        <div class="flex items-center space-x-2" wire:key="social-{{ $i }}">
                            <select wire:model="social_links.{{ $i }}.type"
                                    x-on:change="updateSocialLinks()"
                                    class="w-36 rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm">
                                <option value="instagram">Instagram</option>
                                <option value="facebook">Facebook</option>
                                <option value="tiktok">TikTok</option>
                                <option value="youtube">YouTube</option>
                                <option value="linkedin">LinkedIn</option>
                                <option value="twitter">X (Twitter)</option>
                                <option value="whatsapp">WhatsApp</option>
                                <option value="snapchat">Snapchat</option>
                                <option value="spotify">Spotify</option>
                                <option value="website">Site web</option>
                            </select>
                            <input wire:model="social_links.{{ $i }}.url" type="url"
                                   x-on:input="updateSocialLinks()"
                                   class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm"
                                   placeholder="https://...">
                            <button type="button" wire:click="removeSocialLink({{ $i }})"
                                    class="p-2 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    @endforeach
                    @if(empty($social_links))
                        <p class="text-sm text-gray-400 text-center py-2">Aucun réseau social ajouté.</p>
                    @endif
                </div>
            </div>

            {{-- Extra buttons --}}
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Boutons supplémentaires</h3>
                    @if(count($extra_buttons) < 3)
                        <button type="button" wire:click="addExtraButton"
                                class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Ajouter
                        </button>
                    @endif
                </div>
                <div class="space-y-3">
                    @foreach($extra_buttons as $i => $btn)
                        <div class="flex items-center space-x-2" wire:key="btn-{{ $i }}">
                            <input wire:model="extra_buttons.{{ $i }}.text" type="text"
                                   x-on:input="updateExtraButtons()"
                                   class="w-40 rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm"
                                   placeholder="Texte du bouton">
                            <input wire:model="extra_buttons.{{ $i }}.url" type="url"
                                   x-on:input="updateExtraButtons()"
                                   class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm"
                                   placeholder="https://...">
                            <button type="button" wire:click="removeExtraButton({{ $i }})"
                                    class="p-2 text-red-500 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    @endforeach
                    @if(empty($extra_buttons))
                        <p class="text-sm text-gray-400 text-center py-2">Aucun bouton supplémentaire (max 3).</p>
                    @endif
                </div>
            </div>

            {{-- Submit --}}
            <div class="flex items-center justify-end space-x-3">
                <a href="{{ route('org.vcards.index', $organization) }}"
                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    Annuler
                </a>
                <button type="submit" wire:loading.attr="disabled"
                        class="px-6 py-2 text-sm font-medium text-white bg-gray-900 rounded-lg hover:bg-gray-800 transition-colors disabled:opacity-50">
                    <span wire:loading.remove wire:target="save">{{ $vcard ? 'Mettre à jour' : 'Créer la VCard' }}</span>
                    <span wire:loading wire:target="save">Enregistrement...</span>
                </button>
            </div>
        </form>
    </div>

    {{-- Phone mockup preview (1/3) --}}
    <div class="lg:col-span-1">
        <div class="sticky top-8">
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-4">
                <h3 class="text-sm font-semibold text-gray-900 mb-3">Prévisualisation</h3>

                {{-- Phone frame --}}
                <div class="mx-auto" style="width: 280px;">
                    <div class="rounded-[2rem] border-[6px] border-gray-800 overflow-hidden shadow-xl bg-gray-800">
                        {{-- Notch --}}
                        <div class="bg-gray-800 flex justify-center py-1.5">
                            <div class="w-16 h-4 bg-gray-900 rounded-full"></div>
                        </div>
                        {{-- Screen --}}
                        <div class="bg-white overflow-y-auto" style="height: 480px;">
                            <div class="relative min-h-full flex items-center justify-center p-3"
                                 :style="{ backgroundColor: colorBg }">
                                {{-- Background image --}}
                                <template x-if="bgImageUrl">
                                    <div class="absolute inset-0 bg-cover bg-center" :style="{ backgroundImage: 'url(' + bgImageUrl + ')' }"></div>
                                </template>

                                {{-- Card --}}
                                <div class="relative w-full rounded-2xl p-5 text-center flex flex-col items-center gap-3"
                                     :style="{
                                         backgroundColor: colorCard,
                                         color: colorText,
                                         backdropFilter: 'blur(10px)',
                                         boxShadow: '0 15px 40px rgba(0,0,0,0.12)',
                                         border: '1px solid rgba(255,255,255,0.05)'
                                     }">

                                    {{-- Photo --}}
                                    <template x-if="showPhoto && photoUrl">
                                        <img :src="photoUrl" class="w-16 h-16 rounded-full object-cover border-2" :style="{ borderColor: colorBtn }">
                                    </template>

                                    {{-- Logo --}}
                                    <template x-if="logoUrl">
                                        <img :src="logoUrl" class="max-w-[100px] h-auto object-contain drop-shadow">
                                    </template>

                                    {{-- Name --}}
                                    <template x-if="showName && (firstName || lastName)">
                                        <h2 class="text-base font-bold leading-tight" :style="{ fontFamily: currentFonts.title }" x-text="(firstName + ' ' + lastName).trim()"></h2>
                                    </template>

                                    {{-- Divider --}}
                                    <div class="w-2/5 h-px opacity-50" :style="{ backgroundColor: colorBtn }"></div>

                                    {{-- Phone --}}
                                    <template x-if="phone">
                                        <div class="w-full">
                                            <span class="block text-[8px] uppercase tracking-widest opacity-70 font-bold mb-0.5" :style="{ fontFamily: currentFonts.body }">Téléphone</span>
                                            <a :href="'tel:' + phone" class="text-xs font-semibold no-underline" :style="{ fontFamily: currentFonts.title, color: colorText }" x-text="phone"></a>
                                        </div>
                                    </template>

                                    {{-- Email --}}
                                    <template x-if="email">
                                        <div class="w-full">
                                            <span class="block text-[8px] uppercase tracking-widest opacity-70 font-bold mb-0.5" :style="{ fontFamily: currentFonts.body }">Email</span>
                                            <a :href="'mailto:' + email" class="text-xs no-underline" :style="{ fontFamily: currentFonts.title, color: colorText }" x-text="email"></a>
                                        </div>
                                    </template>

                                    {{-- Address --}}
                                    <template x-if="address">
                                        <div class="w-full">
                                            <span class="block text-[8px] uppercase tracking-widest opacity-70 font-bold mb-0.5" :style="{ fontFamily: currentFonts.body }">Adresse</span>
                                            <template x-if="mapsUrl">
                                                <a :href="mapsUrl" target="_blank" class="text-xs no-underline" :style="{ color: colorText }" x-text="address"></a>
                                            </template>
                                            <template x-if="!mapsUrl">
                                                <span class="text-xs" x-text="address"></span>
                                            </template>
                                        </div>
                                    </template>

                                    {{-- Reservation button --}}
                                    <template x-if="reservationUrl">
                                        <a :href="reservationUrl" target="_blank"
                                           class="block w-full py-2.5 text-[10px] font-extrabold uppercase tracking-wider rounded-full no-underline text-center"
                                           :style="{ backgroundColor: colorBtn, color: colorCard }">
                                            <span x-text="reservationText || 'Réserver'"></span>
                                        </a>
                                    </template>

                                    {{-- Social icons --}}
                                    <template x-if="socialLinksData.length > 0">
                                        <div class="flex justify-center gap-3 mt-1">
                                            <template x-for="(link, idx) in socialLinksData" :key="idx">
                                                <a :href="link.url || '#'" target="_blank" class="text-base opacity-90 hover:opacity-100 no-underline" :style="{ color: colorText }">
                                                    <i :class="getSocialIcon(link.type)"></i>
                                                </a>
                                            </template>
                                        </div>
                                    </template>

                                    {{-- Extra buttons --}}
                                    <template x-for="(btn, idx) in extraButtonsData" :key="'eb-'+idx">
                                        <a :href="btn.url || '#'" target="_blank"
                                           class="block w-full py-2.5 text-[10px] font-extrabold uppercase tracking-wider rounded-full no-underline text-center"
                                           :style="{ backgroundColor: colorBtn, color: colorCard }"
                                           x-text="btn.text || 'Bouton'">
                                        </a>
                                    </template>

                                    {{-- VCard button --}}
                                    <template x-if="showVcardButton">
                                        <a href="#" class="block w-full py-2 text-[9px] font-bold uppercase tracking-wider rounded-full no-underline text-center mt-2"
                                           :style="{ border: '2px solid ' + colorBtn, color: colorText, backgroundColor: 'transparent' }">
                                            Ajouter aux contacts
                                        </a>
                                    </template>

                                    {{-- Footer --}}
                                    <div class="text-[7px] uppercase tracking-wider opacity-40 mt-2" :style="{ fontFamily: currentFonts.body }">
                                        Powered by Voilà Voilà
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- Bottom bar --}}
                        <div class="bg-gray-800 flex justify-center py-2">
                            <div class="w-20 h-1 bg-gray-600 rounded-full"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Font Awesome for social icons in preview --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@script
<script>
    Alpine.data('vcardFormPreview', () => ({
        // Identity
        firstName: @js($first_name),
        lastName: @js($last_name),
        showName: @js($show_name),
        showPhoto: @js($show_photo),

        // Contact
        phone: @js($phone),
        email: @js($email),
        address: @js($address),
        mapsUrl: @js($maps_url),
        reservationUrl: @js($reservation_url),
        reservationText: @js($reservation_text),

        // Design
        colorBg: @js($color_bg),
        colorCard: @js($color_card),
        colorText: @js($color_text),
        colorBtn: @js($color_btn),
        fontStyle: @js($font_style),

        // Options
        showVcardButton: @js($show_vcard_button),

        // Media preview URLs
        logoUrl: @js($existingLogoUrl ?? ''),
        photoUrl: @js($existingPhotoUrl ?? ''),
        bgImageUrl: @js($existingBgUrl ?? ''),

        // Social & buttons
        socialLinksData: @js($social_links),
        extraButtonsData: @js($extra_buttons),

        // Font presets
        fontPresets: @js(\App\Livewire\Vcard\Form::FONT_PRESETS),

        get currentFonts() {
            const preset = this.fontPresets[this.fontStyle];
            return preset ? { title: preset.title, body: preset.body } : { title: "'Montserrat', sans-serif", body: "'Open Sans', sans-serif" };
        },

        init() {
            this.loadPreviewFont();
        },

        loadPreviewFont() {
            const preset = this.fontPresets[this.fontStyle];
            if (!preset) return;
            const id = 'vcard-font-' + this.fontStyle;
            if (!document.getElementById(id)) {
                const link = document.createElement('link');
                link.id = id;
                link.rel = 'stylesheet';
                link.href = preset.link;
                document.head.appendChild(link);
            }
        },

        handleMediaUpload(event, type) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => {
                if (type === 'logo') this.logoUrl = e.target.result;
                else if (type === 'photo') this.photoUrl = e.target.result;
                else if (type === 'background') this.bgImageUrl = e.target.result;
            };
            reader.readAsDataURL(file);
        },

        updateSocialLinks() {
            this.$nextTick(() => {
                this.socialLinksData = @this.social_links;
            });
        },

        updateExtraButtons() {
            this.$nextTick(() => {
                this.extraButtonsData = @this.extra_buttons;
            });
        },

        getSocialIcon(type) {
            const icons = {
                instagram: 'fa-brands fa-instagram',
                facebook: 'fa-brands fa-facebook-f',
                tiktok: 'fa-brands fa-tiktok',
                youtube: 'fa-brands fa-youtube',
                linkedin: 'fa-brands fa-linkedin-in',
                twitter: 'fa-brands fa-x-twitter',
                whatsapp: 'fa-brands fa-whatsapp',
                snapchat: 'fa-brands fa-snapchat',
                spotify: 'fa-brands fa-spotify',
                website: 'fa-solid fa-globe',
            };
            return icons[type] || 'fa-solid fa-link';
        },
    }));
</script>
@endscript

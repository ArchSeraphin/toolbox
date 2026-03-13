<div x-data="signatureForm()" class="flex flex-col xl:flex-row gap-6">
    {{-- Form (left) --}}
    <div class="xl:w-[480px] flex-shrink-0 space-y-6">
        <form wire:submit="save" class="space-y-6">

            {{-- Project name --}}
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Projet</h3>
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nom du projet</label>
                    <input wire:model="name" type="text" id="name"
                           class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm"
                           placeholder="Ex : Signature Jean Dupont">
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Style --}}
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Style & Apparence</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Template</label>
                        <select wire:model.live="template" x-on:change="template = $event.target.value; renderSignature()"
                                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-gray-500 focus:ring-gray-500 text-sm">
                            <option value="classic">Classique (Barre latérale)</option>
                            <option value="horizontal">Horizontal (Épuré)</option>
                            <option value="header">Vertical (Logo au-dessus)</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Couleur principale</label>
                            <div class="flex items-center space-x-2">
                                <input wire:model="primaryColor" type="color"
                                       x-on:input="primaryColor = $event.target.value; renderSignature()"
                                       class="h-10 w-14 rounded border-gray-300 cursor-pointer">
                                <input wire:model="primaryColor" type="text"
                                       x-on:input="primaryColor = $event.target.value; renderSignature()"
                                       class="flex-1 rounded-lg border-gray-300 shadow-sm text-sm font-mono">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Taille police (px)</label>
                            <input wire:model="fontSize" type="number" min="10" max="20"
                                   x-on:input="fontSize = parseInt($event.target.value); renderSignature()"
                                   class="w-full rounded-lg border-gray-300 shadow-sm text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Taille du logo : <span x-text="logoWidth + 'px'" class="text-gray-500"></span>
                        </label>
                        <input wire:model="logoWidth" type="range" min="50" max="350"
                               x-on:input="logoWidth = parseInt($event.target.value); renderSignature()"
                               class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                    </div>

                    <div class="flex items-center space-x-2">
                        <input wire:model="showBorder" type="checkbox"
                               x-on:change="showBorder = $event.target.checked; renderSignature()"
                               class="rounded border-gray-300 text-gray-900 shadow-sm focus:ring-gray-500">
                        <label class="text-sm text-gray-700">Afficher le cadre autour de la signature</label>
                    </div>
                </div>
            </div>

            {{-- Identity --}}
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Identité</h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Prénom & Nom</label>
                            <input wire:model="identity_name" type="text"
                                   x-on:input="identityName = $event.target.value; renderSignature()"
                                   class="w-full rounded-lg border-gray-300 shadow-sm text-sm" placeholder="Jean Dupont">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Poste / Fonction</label>
                            <input wire:model="identity_job" type="text"
                                   x-on:input="identityJob = $event.target.value; renderSignature()"
                                   class="w-full rounded-lg border-gray-300 shadow-sm text-sm" placeholder="Chef de projet">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Texte libre / Slogan</label>
                        <textarea wire:model="identity_tagline" rows="2"
                                  x-on:input="identityTagline = $event.target.value; renderSignature()"
                                  class="w-full rounded-lg border-gray-300 shadow-sm text-sm"
                                  placeholder="Service Comptabilité&#10;il/lui"></textarea>
                    </div>
                </div>
            </div>

            {{-- Contact --}}
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Coordonnées</h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input wire:model="contact_email" type="email"
                                   x-on:input="contactEmail = $event.target.value; renderSignature()"
                                   class="w-full rounded-lg border-gray-300 shadow-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                            <input wire:model="contact_phone" type="text"
                                   x-on:input="contactPhone = $event.target.value; renderSignature()"
                                   class="w-full rounded-lg border-gray-300 shadow-sm text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Adresse</label>
                        <input wire:model="contact_address" type="text"
                               x-on:input="contactAddress = $event.target.value; renderSignature()"
                               class="w-full rounded-lg border-gray-300 shadow-sm text-sm" placeholder="12 Rue de la Paix, 75000 Paris">
                    </div>
                </div>
            </div>

            {{-- Company & Logo --}}
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Entreprise & Logo</h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nom de l'entreprise</label>
                            <input wire:model="contact_company" type="text"
                                   x-on:input="contactCompany = $event.target.value; renderSignature()"
                                   class="w-full rounded-lg border-gray-300 shadow-sm text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Site Web</label>
                            <input wire:model="contact_website" type="text"
                                   x-on:input="contactWebsite = $event.target.value; renderSignature()"
                                   class="w-full rounded-lg border-gray-300 shadow-sm text-sm" placeholder="www.example.com">
                        </div>
                    </div>

                    {{-- Logo upload --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Logo entreprise</label>
                        @if($existingLogoUrl && !$removeLogo)
                            <div class="flex items-center space-x-4 mb-3">
                                <img src="{{ $existingLogoUrl }}" alt="Logo" class="w-16 h-16 object-contain rounded-lg border border-gray-200 bg-white p-1">
                                <button type="button" wire:click="removeLogo" class="text-sm text-red-600 hover:text-red-800">Supprimer</button>
                            </div>
                        @endif
                        <input wire:model="logo" type="file" accept="image/*"
                               x-on:change="handleLogoUpload($event)"
                               class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-gray-100 file:text-gray-700 hover:file:bg-gray-200">
                        @error('logo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- Google Review --}}
                    <div class="pt-4 border-t border-gray-100">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Lien Avis Google</label>
                        <input wire:model="google_review_url" type="text"
                               x-on:input="googleReviewUrl = $event.target.value; renderSignature()"
                               class="w-full rounded-lg border-gray-300 shadow-sm text-sm" placeholder="https://g.page/r/...">
                        <p class="text-xs text-gray-400 mt-1">Laissez vide pour masquer le bouton.</p>
                    </div>
                </div>
            </div>

            {{-- Social links --}}
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Réseaux sociaux</h3>
                    <button type="button" wire:click="addSocialLink"
                            class="text-xs font-medium text-gray-700 bg-gray-100 px-3 py-1.5 rounded-lg hover:bg-gray-200 transition-colors">
                        + Ajouter
                    </button>
                </div>
                <div class="space-y-3">
                    @forelse($social_links as $i => $link)
                        <div class="flex items-center space-x-2 bg-gray-50 p-3 rounded-lg" wire:key="social-{{ $i }}">
                            <select wire:model.live="social_links.{{ $i }}.type"
                                    x-on:change="updateSocialLinks(); renderSignature()"
                                    class="w-32 rounded-lg border-gray-300 shadow-sm text-sm">
                                <option value="linkedin">LinkedIn</option>
                                <option value="instagram">Instagram</option>
                                <option value="facebook">Facebook</option>
                                <option value="web">Site Web</option>
                                <option value="calendar">Calendrier</option>
                            </select>
                            <input wire:model.live="social_links.{{ $i }}.url" type="text" placeholder="URL"
                                   x-on:input="updateSocialLinks(); renderSignature()"
                                   class="flex-1 rounded-lg border-gray-300 shadow-sm text-sm">
                            <button type="button" wire:click="removeSocialLink({{ $i }})"
                                    class="text-red-500 hover:text-red-700 p-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    @empty
                        <p class="text-sm text-gray-400">Aucun réseau social ajouté.</p>
                    @endforelse
                </div>
            </div>

            {{-- Submit --}}
            <div class="flex items-center justify-end space-x-3">
                <a href="{{ route('org.signatures.index', $organization) }}"
                   class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    Annuler
                </a>
                <button type="submit" wire:loading.attr="disabled"
                        class="px-6 py-2 text-sm font-medium text-white bg-gray-900 rounded-lg hover:bg-gray-800 transition-colors disabled:opacity-50">
                    <span wire:loading.remove wire:target="save">{{ $signature ? 'Mettre à jour' : 'Créer la signature' }}</span>
                    <span wire:loading wire:target="save">Enregistrement...</span>
                </button>
            </div>
        </form>
    </div>

    {{-- Preview (right) --}}
    <div class="flex-1 min-w-0">
        <div class="sticky top-8">
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 overflow-hidden">
                {{-- Email mockup header --}}
                <div class="bg-gray-100 px-4 py-3 border-b border-gray-200 flex items-center gap-2">
                    <div class="w-3 h-3 rounded-full bg-red-400"></div>
                    <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                    <div class="w-3 h-3 rounded-full bg-green-400"></div>
                </div>
                <div class="px-6 py-3 border-b border-gray-100">
                    <div class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-2">Nouveau Message</div>
                    <div class="text-sm text-gray-700 mb-1"><strong>À :</strong> client@exemple.com</div>
                    <div class="text-sm text-gray-700"><strong>Objet :</strong> Proposition commerciale</div>
                </div>

                {{-- Email body --}}
                <div class="p-8">
                    <p class="text-sm text-gray-600 mb-4">Bonjour,</p>
                    <p class="text-sm text-gray-600 mb-6">Voici la proposition comme convenu. N'hésitez pas à revenir vers moi.</p>
                    <p class="text-sm text-gray-600 mb-8">Bien cordialement,</p>

                    <div x-ref="signaturePreview"></div>
                </div>
            </div>

            {{-- Copy button --}}
            <button type="button" @click="copySignature()"
                    class="mt-4 w-full flex items-center justify-center px-4 py-3 text-sm font-medium text-white bg-gray-900 rounded-lg hover:bg-gray-800 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                </svg>
                <span x-ref="copyBtnText">Copier la signature</span>
            </button>
            <p class="text-xs text-center text-gray-400 mt-2">Compatible Outlook, Gmail, Apple Mail.</p>
        </div>
    </div>
</div>

@script
<script>
    Alpine.data('signatureForm', () => ({
        // Mirror all form values for live preview
        template: @js($template),
        primaryColor: @js($primaryColor),
        fontSize: @js($fontSize),
        logoWidth: @js($logoWidth),
        showBorder: @js($showBorder),
        identityName: @js($identity_name),
        identityJob: @js($identity_job),
        identityTagline: @js($identity_tagline),
        contactEmail: @js($contact_email),
        contactPhone: @js($contact_phone),
        contactAddress: @js($contact_address),
        contactCompany: @js($contact_company),
        contactWebsite: @js($contact_website),
        googleReviewUrl: @js($google_review_url),
        socialLinks: @js($social_links),
        logoDataUrl: '',
        existingLogoUrl: @js($existingLogoUrl ?? ''),

        ICONS: {
            linkedin: "https://img.icons8.com/ios-filled/50/ffffff/linkedin.png",
            instagram: "https://img.icons8.com/ios-filled/50/ffffff/instagram-new.png",
            facebook: "https://img.icons8.com/ios-filled/50/ffffff/facebook-f.png",
            web: "https://img.icons8.com/ios-filled/50/ffffff/internet.png",
            calendar: "https://img.icons8.com/ios-filled/50/ffffff/calendar.png",
            email: "https://cdn-icons-png.flaticon.com/512/542/542689.png",
            phone: "https://cdn-icons-png.flaticon.com/512/455/455705.png",
            address: "https://cdn-icons-png.flaticon.com/512/535/535239.png",
            web_black: "https://cdn-icons-png.flaticon.com/512/1006/1006771.png"
        },

        init() {
            this.renderSignature();
        },

        updateSocialLinks() {
            // Read social links from DOM inputs
            const selects = this.$el.querySelectorAll('[wire\\:model\\.live^="social_links."][wire\\:model\\.live$=".type"]');
            const inputs = this.$el.querySelectorAll('[wire\\:model\\.live^="social_links."][wire\\:model\\.live$=".url"]');
            this.socialLinks = [];
            selects.forEach((sel, i) => {
                this.socialLinks.push({ type: sel.value, url: inputs[i]?.value || '' });
            });
        },

        esc(str) {
            if (!str) return '';
            return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        },

        getLogoUrl() {
            return this.logoDataUrl || this.existingLogoUrl || '';
        },

        handleLogoUpload(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (e) => { this.logoDataUrl = e.target.result; this.renderSignature(); };
            reader.readAsDataURL(file);
        },

        contactRow(iconUrl, href, text) {
            return `<tr><td width="22" valign="middle" style="padding:0 5px 4px 0;"><img src="${iconUrl}" width="14" height="14" style="vertical-align:middle; width:14px; height:14px; border:0;"></td><td valign="middle" style="padding:0 0 4px 0; font-size:${this.fontSize}px; font-family:Arial,sans-serif;"><a href="${href}" style="color:#333; text-decoration:none;" target="_blank">${text}</a></td></tr>`;
        },

        contactTable() {
            let rows = '';
            if (this.contactEmail) rows += this.contactRow(this.ICONS.email, 'mailto:' + this.contactEmail, this.esc(this.contactEmail));
            if (this.contactPhone) rows += this.contactRow(this.ICONS.phone, 'tel:' + this.contactPhone, this.esc(this.contactPhone));
            if (this.contactAddress) rows += this.contactRow(this.ICONS.address, 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(this.contactAddress), this.esc(this.contactAddress));
            if (this.contactWebsite) {
                let href = this.contactWebsite;
                if (href && !href.match(/^https?:\/\//)) href = 'https://' + href;
                rows += this.contactRow(this.ICONS.web_black, href, this.esc(this.contactWebsite.replace(/^https?:\/\//, '')));
            }
            if (!rows) return '';
            return `<table cellpadding="0" cellspacing="0" border="0" style="font-size:${this.fontSize}px;">${rows}</table>`;
        },

        iconsHtml() {
            const links = (this.socialLinks || []).filter(l => l.url);
            if (!links.length) return '';
            let cells = '';
            links.forEach(link => {
                const iconUrl = this.ICONS[link.type] || this.ICONS.web;
                let href = link.url;
                if (href && !href.match(/^https?:\/\//)) href = 'https://' + href;
                cells += `<td width="30" align="center" valign="middle"><table cellpadding="0" cellspacing="0" border="0" width="28"><tr><td bgcolor="${this.primaryColor}" width="28" height="28" align="center" valign="middle" style="background-color:${this.primaryColor}; border-radius:4px; width:28px; height:28px;"><a href="${href}" target="_blank" style="text-decoration:none; display:block; line-height:0;"><img src="${iconUrl}" width="16" height="16" style="width:16px; height:16px; display:inline-block; border:0;"></a></td></tr></table></td>`;
            });
            return `<table cellpadding="0" cellspacing="0" border="0" style="margin-top:10px;"><tr>${cells}</tr></table>`;
        },

        reviewBtn() {
            if (!this.googleReviewUrl) return '';
            let href = this.googleReviewUrl;
            if (href && !href.match(/^https?:\/\//)) href = 'https://' + href;
            return `<table cellpadding="0" cellspacing="0" border="0"><tr><td height="28" bgcolor="${this.primaryColor}" style="height:28px; background-color:${this.primaryColor}; border-radius:4px; vertical-align:middle;"><a href="${href}" target="_blank" style="color:#fff; text-decoration:none; font-weight:bold; font-size:12px; font-family:Arial,sans-serif; display:inline-block; line-height:28px; padding:0 12px;">&#11088; Laissez un avis</a></td></tr></table>`;
        },

        footerRow() {
            const icons = this.iconsHtml();
            const review = this.reviewBtn();
            if (!icons && !review) return '';
            return `<table cellpadding="0" cellspacing="0" border="0" style="padding-top:10px;"><tr><td valign="middle" style="padding-right:15px;">${icons}</td><td valign="middle">${review}</td></tr></table>`;
        },

        generateHTML() {
            const fs = this.fontSize || 14;
            const common = `font-family:Arial,sans-serif; font-size:${fs}px; line-height:1.4; color:#333; mso-line-height-rule:exactly;`;
            const logoUrl = this.getLogoUrl();
            const lw = this.logoWidth || 100;
            const tagHtml = this.identityTagline ? this.esc(this.identityTagline).replace(/\n/g, '<br>') : '';
            const name = this.esc(this.identityName);
            const job = this.esc(this.identityJob);
            const company = this.esc(this.contactCompany);
            const contact = this.contactTable();
            const footer = this.footerRow();
            let inner = '';

            if (this.template === 'classic') {
                inner = `<table cellpadding="0" cellspacing="0" border="0" width="100%" style="${common}"><tr>
                    ${logoUrl ? `<td valign="top" width="${lw}" style="padding-right:15px;"><img src="${logoUrl}" alt="${company||'Logo'}" width="${lw}" style="width:${lw}px; border-radius:4px; display:block; border:0;"></td>` : ''}
                    <td valign="top" width="2" style="padding-right:15px;"><table cellpadding="0" cellspacing="0" border="0" width="2"><tr><td bgcolor="${this.primaryColor}" width="2" height="100" style="width:2px; height:100px; background-color:${this.primaryColor}; font-size:1px; line-height:1px;">&nbsp;</td></tr></table></td>
                    <td valign="top"><table cellpadding="0" cellspacing="0" border="0" style="font-family:Arial,sans-serif;">
                        <tr><td style="font-weight:bold; font-size:${fs+4}px; color:#000; padding-bottom:2px; line-height:1.3;">${name}</td></tr>
                        <tr><td style="color:${this.primaryColor}; font-weight:bold; font-size:${fs}px; padding-bottom:6px;">${job}${company ? ' | ' + company : ''}</td></tr>
                        ${tagHtml ? `<tr><td style="font-size:${fs-1}px; color:#666; padding-bottom:8px; font-style:italic;">${tagHtml}</td></tr>` : `<tr><td style="padding-bottom:8px;">&nbsp;</td></tr>`}
                        <tr><td>${contact}</td></tr>
                        <tr><td>${footer}</td></tr>
                    </table></td></tr></table>`;
            }

            if (this.template === 'horizontal') {
                inner = `<table cellpadding="0" cellspacing="0" border="0" width="100%" style="${common}"><tr>
                    ${logoUrl ? `<td valign="top" width="${lw}" style="padding-right:20px;"><img src="${logoUrl}" alt="${company||'Logo'}" width="${lw}" style="width:${lw}px; border-radius:50%; display:block; border:0;"></td>` : ''}
                    <td valign="top"><table cellpadding="0" cellspacing="0" border="0" style="font-family:Arial,sans-serif;">
                        <tr><td style="font-weight:bold; font-size:${fs+4}px; color:#000; line-height:1.3;">${name}</td></tr>
                        <tr><td style="font-size:${fs}px; color:#555; padding-bottom:2px;">${job}${company ? ' @ ' + company : ''}</td></tr>
                        ${tagHtml ? `<tr><td style="font-size:${fs-2}px; color:#888;">${tagHtml}</td></tr>` : ''}
                        <tr><td style="padding-top:8px; padding-bottom:8px;"><table cellpadding="0" cellspacing="0" border="0" width="100%"><tr><td bgcolor="${this.primaryColor}" height="1" style="height:1px; font-size:1px; line-height:1px; background-color:${this.primaryColor};">&nbsp;</td></tr></table></td></tr>
                        <tr><td>${contact}</td></tr>
                        <tr><td><table cellpadding="0" cellspacing="0" border="0" width="100%" style="padding-top:5px;"><tr><td align="left" valign="middle">${this.iconsHtml()}</td><td align="right" valign="middle">${this.reviewBtn()}</td></tr></table></td></tr>
                    </table></td></tr></table>`;
            }

            if (this.template === 'header') {
                inner = `<table cellpadding="0" cellspacing="0" border="0" width="100%" style="${common}">
                    ${logoUrl ? `<tr><td style="padding-bottom:15px;"><img src="${logoUrl}" alt="${company||'Logo'}" width="${lw}" style="width:${lw}px; display:block; border:0;"></td></tr>` : ''}
                    <tr><td style="border-left:4px solid ${this.primaryColor}; padding-left:15px;">
                        <table cellpadding="0" cellspacing="0" border="0" style="font-family:Arial,sans-serif;">
                            <tr><td style="font-weight:bold; font-size:${fs+6}px; color:#000; line-height:1.3;">${name}</td></tr>
                            <tr><td style="color:${this.primaryColor}; font-weight:bold; font-size:${fs}px; text-transform:uppercase;">${job}</td></tr>
                            ${tagHtml ? `<tr><td style="font-size:${fs-2}px; color:#666; padding-bottom:12px; padding-top:2px;">${tagHtml}</td></tr>` : `<tr><td style="padding-bottom:12px;">&nbsp;</td></tr>`}
                            <tr><td>${contact}</td></tr>
                            <tr><td>${footer}</td></tr>
                        </table>
                    </td></tr></table>`;
            }

            const border = this.showBorder ? 'border:1px solid #eee; border-radius:12px;' : '';
            return `<!--[if mso]><table width="650" cellpadding="0" cellspacing="0" border="0" align="left"><tr><td><![endif]--><table cellpadding="0" cellspacing="0" border="0" align="left" style="width:100%; max-width:650px; background-color:#fff; ${border}"><tr><td style="padding:20px;">${inner}</td></tr></table><!--[if mso]></td></tr></table><![endif]-->`;
        },

        renderSignature() {
            if (this.$refs.signaturePreview) {
                this.$refs.signaturePreview.innerHTML = this.generateHTML();
            }
        },

        async copySignature() {
            const html = this.generateHTML();
            try {
                await navigator.clipboard.write([
                    new ClipboardItem({
                        'text/html': new Blob([html], { type: 'text/html' }),
                        'text/plain': new Blob([html], { type: 'text/plain' })
                    })
                ]);
            } catch (err) {
                await navigator.clipboard.writeText(html);
            }
            this.$refs.copyBtnText.textContent = 'Copié !';
            setTimeout(() => { this.$refs.copyBtnText.textContent = 'Copier la signature'; }, 2000);
        }
    }));
</script>
@endscript

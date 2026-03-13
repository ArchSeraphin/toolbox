<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\Vcard;

class VcardPublicController extends Controller
{
    public function __invoke(string $orgSlug, string $vcardSlug)
    {
        $organization = Organization::where('slug', $orgSlug)->firstOrFail();

        $vcard = Vcard::where('organization_id', $organization->id)
            ->where('slug', $vcardSlug)
            ->where('is_published', true)
            ->firstOrFail();

        return view('vcards.public', compact('vcard', 'organization'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\QrCode;

class QrRedirectController extends Controller
{
    public function __invoke(string $code)
    {
        $qr = QrCode::where('short_code', $code)
            ->where('is_published', true)
            ->firstOrFail();

        $qr->increment('click_count');

        return redirect()->away($qr->target_url);
    }
}

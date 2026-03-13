<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $user->load('organizations');

        // If user has only one organization, redirect directly to it
        if ($user->organizations->count() === 1) {
            $org = $user->organizations->first();
            return redirect()->route('org.qr.index', $org);
        }

        return view('dashboard', [
            'organizations' => $user->organizations,
        ]);
    }
}

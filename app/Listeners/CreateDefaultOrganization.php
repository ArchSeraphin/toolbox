<?php

namespace App\Listeners;

use App\Models\Organization;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Str;

class CreateDefaultOrganization
{
    public function handle(Registered $event): void
    {
        $user = $event->user;

        // Generate a unique slug from the user's name
        $baseSlug = Str::slug($user->name) ?: 'mon-organisation';
        $slug = $baseSlug;
        $counter = 1;
        while (Organization::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $organization = Organization::create([
            'name' => $user->name,
            'slug' => $slug,
            'owner_id' => $user->id,
        ]);

        $organization->members()->attach($user->id, [
            'role' => 'owner',
            'accepted_at' => now(),
        ]);
    }
}

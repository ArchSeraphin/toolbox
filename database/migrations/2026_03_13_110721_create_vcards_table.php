<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vcards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->json('identity')->nullable();      // {first_name, last_name, full_name, show_name, show_photo}
            $table->json('contact')->nullable();        // {phone, email, address, maps_url, reservation_url, reservation_text}
            $table->json('design')->nullable();         // {color_bg, color_card, color_text, color_btn, font_style}
            $table->json('social_links')->nullable();   // [{type, url}]
            $table->json('extra_buttons')->nullable();  // [{text, url}]
            $table->json('media_paths')->nullable();    // {logo, background, photo}
            $table->string('vcard_file_path')->nullable();
            $table->boolean('show_vcard_button')->default(true);
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->unique(['organization_id', 'slug']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vcards');
    }
};

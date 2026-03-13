<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('signatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->enum('template', ['classic', 'horizontal', 'header'])->default('classic');
            $table->json('identity')->nullable();     // {name, job, tagline}
            $table->json('contact')->nullable();       // {email, phone, address, company, website}
            $table->json('style')->nullable();         // {primaryColor, fontSize, logoWidth, showBorder}
            $table->json('social_links')->nullable();  // [{type, url, label}]
            $table->string('logo_path')->nullable();
            $table->string('google_review_url')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('signatures');
    }
};

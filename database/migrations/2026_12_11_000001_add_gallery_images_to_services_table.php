<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table): void {
            $table->json('gallery_images')->nullable()->after('image_alt');
        });

        // Seed initial gallery images for existing services so the carousel is populated right away.
        $defaults = [
            'email-marketing' => ['images/hero-agency.jpg', 'images/about-collaboration.jpg'],
            'marketing-automation' => ['images/services-strategy.jpg', 'images/hero-agency.jpg'],
            'social-media-management' => ['images/about-collaboration.jpg', 'images/hero-agency.jpg'],
            'seo-content-marketing' => ['images/services-strategy.jpg', 'images/about-collaboration.jpg'],
            'paid-advertising' => ['images/hero-agency.jpg', 'images/services-strategy.jpg'],
            'email-deliverability' => ['images/services-strategy.jpg', 'images/about-collaboration.jpg'],
        ];

        foreach ($defaults as $slug => $images) {
            DB::table('services')
                ->where('slug', $slug)
                ->whereNull('gallery_images')
                ->update(['gallery_images' => json_encode($images)]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table): void {
            $table->dropColumn('gallery_images');
        });
    }
};

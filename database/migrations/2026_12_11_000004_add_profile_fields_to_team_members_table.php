<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('team_members', function (Blueprint $table): void {
            $table->string('profile_title', 200)->nullable()->after('designation');
            $table->text('profile_description')->nullable()->after('profile_title');
            $table->string('intro_video_url', 500)->nullable()->after('profile_description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('team_members', function (Blueprint $table): void {
            $table->dropColumn(['profile_title', 'profile_description', 'intro_video_url']);
        });
    }
};

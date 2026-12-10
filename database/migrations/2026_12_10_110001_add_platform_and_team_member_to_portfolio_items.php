<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('portfolio_items', function (Blueprint $table) {
            $table->string('platform', 60)->default('Direct')->after('category')->index();
            $table->foreignId('team_member_id')->nullable()->after('client_name')->constrained('team_members')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('portfolio_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('team_member_id');
            $table->dropIndex(['platform']);
            $table->dropColumn('platform');
        });
    }
};

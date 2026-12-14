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
        if (Schema::hasColumn('portfolio_items', 'client_name')) {
            Schema::table('portfolio_items', function (Blueprint $table): void {
                $table->dropColumn('client_name');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('portfolio_items', 'client_name')) {
            Schema::table('portfolio_items', function (Blueprint $table): void {
                $table->string('client_name', 150)->nullable()->after('platform');
            });
        }
    }
};

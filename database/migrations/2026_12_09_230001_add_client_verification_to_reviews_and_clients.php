<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->string('review_token', 64)->nullable()->unique()->after('notes');
        });

        Schema::table('client_reviews', function (Blueprint $table) {
            $table->foreignId('client_id')->nullable()->after('id')->constrained('clients')->nullOnDelete();
            $table->string('client_email')->nullable()->after('client_name');
            $table->string('submission_source', 20)->default('admin')->after('is_published');
        });
    }

    public function down(): void
    {
        Schema::table('client_reviews', function (Blueprint $table) {
            $table->dropConstrainedForeignId('client_id');
            $table->dropColumn(['client_email', 'submission_source']);
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->dropUnique(['review_token']);
            $table->dropColumn('review_token');
        });
    }
};
